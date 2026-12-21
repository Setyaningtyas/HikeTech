<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function products(Request $request): View|RedirectResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'min_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'max_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'sort' => ['nullable', Rule::in(['newest', 'name', 'price_asc', 'price_desc'])],
        ]);

        if (
            isset($filters['min_price'], $filters['max_price'])
            && (float) $filters['max_price'] < (float) $filters['min_price']
        ) {
            return back()->withInput()->withErrors([
                'max_price' => 'Harga maksimum harus lebih besar atau sama dengan harga minimum.',
            ]);
        }

        $products = Product::query()
            ->where('stock', '>', 0)
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($search) use ($term): void {
                    $search->where('name', 'like', '%'.$term.'%')
                        ->orWhere('sku', 'like', '%'.$term.'%');
                });
            })
            ->when(isset($filters['min_price']), fn ($query) => $query->where('price', '>=', $filters['min_price']))
            ->when(isset($filters['max_price']), fn ($query) => $query->where('price', '<=', $filters['max_price']));

        match ($filters['sort'] ?? 'newest') {
            'name' => $products->orderBy('name'),
            'price_asc' => $products->orderBy('price')->orderBy('name'),
            'price_desc' => $products->orderByDesc('price')->orderBy('name'),
            default => $products->latest(),
        };

        return view('shop.products', [
            'products' => $products->paginate(12)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function cart(Request $request): View
    {
        return view('shop.cart', [
            'cartItems' => $this->cartItems($request),
        ]);
    }

    public function addToCart(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($product->stock < 1) {
            return back()->withErrors(['cart' => 'Produk sedang kehabisan stok.']);
        }

        $cart = $request->session()->get('cart', []);
        $currentQuantity = (int) ($cart[$product->id] ?? 0);
        $newQuantity = $currentQuantity + (int) $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors(['cart' => 'Jumlah keranjang melebihi stok tersedia.']);
        }

        $cart[$product->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return redirect()->route('cart')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if ($data['quantity'] > $product->stock) {
            return back()->withErrors(['cart' => 'Jumlah keranjang melebihi stok tersedia.']);
        }

        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$product->id]), 404);
        $cart[$product->id] = (int) $data['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Jumlah produk di keranjang diperbarui.');
    }

    public function removeFromCart(Request $request, Product $product): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$product->id]);
        $request->session()->put('cart', $cart);

        return back()->with('status', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $cartItems = $this->cartItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('products')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        return view('shop.checkout', [
            'cartItems' => $cartItems,
            'total' => $this->cartTotal($cartItems, $request->session()->get('cart', [])),
        ]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:1500'],
        ]);
        $cart = $request->session()->get('cart', []);

        if (! \is_array($cart) || $cart === []) {
            return redirect()->route('cart')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $order = DB::transaction(function () use ($request, $data, $cart): Order {
            $productIds = array_map('intval', array_keys($cart));
            sort($productIds);
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== \count($productIds)) {
                abort(409, 'Salah satu produk di keranjang sudah tidak tersedia. Perbarui keranjang.');
            }

            $total = 0.0;
            foreach ($cart as $productId => $quantity) {
                $product = $products->get((int) $productId);
                $quantity = filter_var($quantity, FILTER_VALIDATE_INT);

                if (! $product || $quantity === false || $quantity < 1 || $quantity > 100) {
                    abort(422, 'Jumlah produk dalam keranjang tidak valid.');
                }
                if ($product->stock < $quantity) {
                    abort(409, "Stok {$product->name} tidak mencukupi. Silakan perbarui keranjang.");
                }

                $total += round((float) $product->price * $quantity, 2);
            }

            $order = Order::create([
                'order_number' => 'HT-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
                'user_id' => $request->user()->id,
                'total' => number_format($total, 2, '.', ''),
                'payment_status' => Order::PAYMENT_UNPAID,
                'status' => Order::STATUS_UNPAID,
                'shipping_address' => $data['shipping_address'],
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get((int) $productId);
                $lineTotal = round((float) $product->price * (int) $quantity, 2);

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'unit_price' => $product->price,
                    'quantity' => (int) $quantity,
                    'line_total' => number_format($lineTotal, 2, '.', ''),
                ]);
                $product->decrement('stock', (int) $quantity);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Checkout berhasil. Pesanan menunggu pembayaran.');
    }

    public function history(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:40'],
            'status' => ['nullable', Rule::in([
                Order::STATUS_UNPAID,
                Order::STATUS_PROCESSING,
                Order::STATUS_SHIPPED,
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ])],
        ]);

        $orders = $request->user()->orders()
            ->when($filters['q'] ?? null, fn ($query, string $term) => $query->where('order_number', 'like', '%'.$term.'%'))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status));

        return view('shop.orders.index', [
            'orders' => $orders->latest()->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        return view('shop.orders.show', [
            'order' => $order->load('items'),
        ]);
    }

    public function simulatePayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $message = DB::transaction(function () use ($order): ?string {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status === Order::STATUS_CANCELLED) {
                return 'Pesanan yang dibatalkan tidak dapat dibayar.';
            }
            if ($lockedOrder->payment_status === Order::PAYMENT_PAID) {
                return 'Pesanan ini sudah dibayar.';
            }

            $lockedOrder->payment_status = Order::PAYMENT_PAID;
            $lockedOrder->status = Order::STATUS_PROCESSING;
            $lockedOrder->paid_at = now();
            $lockedOrder->save();

            return null;
        });

        if ($message !== null) {
            return back()->withErrors(['payment' => $message]);
        }

        return back()->with('status', 'Pembayaran simulasi berhasil. Pesanan sedang diproses.');
    }

    /**
     * @return Collection<int, Product>
     */
    private function cartItems(Request $request): Collection
    {
        $cart = $request->session()->get('cart', []);

        if (! \is_array($cart) || $cart === []) {
            return new Collection;
        }

        $ids = array_map('intval', array_keys($cart));

        return Product::whereIn('id', $ids)->orderBy('name')->get();
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  array<int|string, int|string>  $cart
     */
    private function cartTotal(Collection $products, array $cart): float
    {
        return $products->sum(
            fn (Product $product): float => round((float) $product->price * (int) ($cart[$product->id] ?? 0), 2),
        );
    }
}
