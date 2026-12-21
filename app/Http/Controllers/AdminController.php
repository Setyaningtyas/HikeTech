<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductSkuGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);
        $from = $filters['from'] ?? now()->startOfMonth()->toDateString();
        $to = $filters['to'] ?? now()->toDateString();

        $orders = $this->filteredOrders($from, $to);
        $paidOrders = (clone $orders)->where('payment_status', Order::PAYMENT_PAID);

        return view('admin.dashboard', [
            'from' => $from,
            'to' => $to,
            'orderCount' => (clone $orders)->count(),
            'paidCount' => (clone $orders)->where('payment_status', Order::PAYMENT_PAID)->count(),
            'unpaidCount' => (clone $orders)->where('payment_status', Order::PAYMENT_UNPAID)->count(),
            'revenue' => (clone $paidOrders)->sum('total'),
            'customerCount' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'employeeCount' => User::where('role', User::ROLE_EMPLOYEE)->count(),
            'productCount' => Product::count(),
            'lowStockCount' => Product::whereBetween('stock', [1, 5])->count(),
            'outOfStockCount' => Product::where('stock', 0)->count(),
            'orders' => (clone $orders)->with('user')->latest()->limit(10)->get(),
        ]);
    }

    public function products(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'stock' => ['nullable', Rule::in(['available', 'low', 'out'])],
        ]);

        $products = Product::query()
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('name', 'like', '%'.$term.'%')
                        ->orWhere('sku', 'like', '%'.$term.'%');
                });
            })
            ->when(($filters['stock'] ?? null) === 'available', fn (Builder $query) => $query->where('stock', '>', 0))
            ->when(($filters['stock'] ?? null) === 'low', fn (Builder $query) => $query->whereBetween('stock', [1, 5]))
            ->when(($filters['stock'] ?? null) === 'out', fn (Builder $query) => $query->where('stock', 0));

        return view('admin.products.index', [
            'products' => $products->orderBy('name')->paginate(20)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function createProduct(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    public function storeProduct(Request $request, ProductSkuGenerator $skuGenerator): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['sku'] = $skuGenerator->generate($data['name']);

        if ($image) {
            $imagePath = $image->store('products', 'public');

            if (! $imagePath) {
                return back()->withErrors(['image' => 'Gambar gagal disimpan. Coba pilih file lain.'])->withInput();
            }

            $data['image_path'] = $imagePath;
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('status', 'Produk berhasil dibuat.');
    }

    public function editProduct(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $image = $data['image'] ?? null;
        unset($data['image']);
        $oldImagePath = null;

        if ($image) {
            $imagePath = $image->store('products', 'public');

            if (! $imagePath) {
                return back()->withErrors(['image' => 'Gambar gagal disimpan. Coba pilih file lain.'])->withInput();
            }

            $oldImagePath = $product->image_path;
            $data['image_path'] = $imagePath;
        }

        $product->update($data);

        if ($oldImagePath) {
            $this->deleteProductImage($oldImagePath);
        }

        return redirect()->route('admin.products')->with('status', 'Produk berhasil diperbarui.');
    }

    public function deleteProduct(Product $product): RedirectResponse
    {
        $imagePath = $product->image_path;
        $product->delete();

        if ($imagePath) {
            $this->deleteProductImage($imagePath);
        }

        return redirect()->route('admin.products')->with('status', 'Produk berhasil dihapus.');
    }

    public function customers(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $users = User::where('role', User::ROLE_CUSTOMER)
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            });

        return view('admin.users.index', [
            'users' => $users->orderByDesc('created_at')->paginate(20)->withQueryString(),
            'accountType' => 'pelanggan',
            'filters' => $filters,
        ]);
    }

    public function employees(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $users = User::where('role', User::ROLE_EMPLOYEE)
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            });

        return view('admin.users.index', [
            'users' => $users->orderByDesc('created_at')->paginate(20)->withQueryString(),
            'accountType' => 'karyawan',
            'filters' => $filters,
        ]);
    }

    public function createEmployee(): View
    {
        return view('admin.users.employee-form', ['employee' => new User]);
    }

    public function storeEmployee(Request $request): RedirectResponse
    {
        $data = $this->validateEmployee($request);

        $employee = new User;
        $employee->name = $data['name'];
        $employee->email = strtolower(trim($data['email']));
        $employee->password = Hash::make($data['password']);
        $employee->role = User::ROLE_EMPLOYEE;
        $employee->save();

        return redirect()->route('admin.employees')->with('status', 'Akun karyawan berhasil dibuat.');
    }

    public function editEmployee(User $employee): View
    {
        abort_unless($employee->role === User::ROLE_EMPLOYEE, 404);

        return view('admin.users.employee-form', compact('employee'));
    }

    public function updateEmployee(Request $request, User $employee): RedirectResponse
    {
        abort_unless($employee->role === User::ROLE_EMPLOYEE, 404);

        $emailInput = $request->input('email');
        if (\is_string($emailInput)) {
            $request->merge(['email' => strtolower(trim($emailInput))]);
        }

        $data = $this->validateEmployee($request, $employee->id);

        $employee->name = $data['name'];
        $employee->email = strtolower(trim($data['email']));
        if (! empty($data['password'])) {
            $employee->password = Hash::make($data['password']);
        }
        $employee->save();

        return redirect()->route('admin.employees')->with('status', 'Akun karyawan berhasil diperbarui.');
    }

    public function deleteEmployee(User $employee): RedirectResponse
    {
        abort_unless($employee->role === User::ROLE_EMPLOYEE, 404);

        if ($employee->orders()->exists()) {
            return back()->withErrors(['account' => 'Akun memiliki riwayat pesanan dan tidak dapat dihapus.']);
        }

        $employee->delete();

        return redirect()->route('admin.employees')->with('status', 'Akun karyawan berhasil dihapus.');
    }

    public function updateCustomer(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);
        $emailInput = $request->input('email');
        if (\is_string($emailInput)) {
            $request->merge(['email' => strtolower(trim($emailInput))]);
        }

        $data = $this->validateCustomer($request, $customer->id);

        $customer->name = $data['name'];
        $customer->email = strtolower(trim($data['email']));
        $customer->save();

        return back()->with('status', 'Akun pelanggan berhasil diperbarui.');
    }

    public function deleteCustomer(User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        if ($customer->orders()->exists()) {
            return back()->withErrors(['account' => 'Akun memiliki riwayat pesanan dan tidak dapat dihapus.']);
        }

        $customer->delete();

        return redirect()->route('admin.customers')->with('status', 'Akun pelanggan berhasil dihapus.');
    }

    public function orders(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'payment_status' => ['nullable', Rule::in([Order::PAYMENT_PAID, Order::PAYMENT_UNPAID])],
            'status' => ['nullable', Rule::in($this->orderStatuses())],
        ]);

        $orders = Order::with(['user', 'items'])->latest();
        if (isset($filters['q'])) {
            $orders->where(function (Builder $query) use ($filters): void {
                $query->where('order_number', 'like', '%'.$filters['q'].'%')
                    ->orWhereHas('user', function (Builder $userQuery) use ($filters): void {
                        $userQuery->where('name', 'like', '%'.$filters['q'].'%')
                            ->orWhere('email', 'like', '%'.$filters['q'].'%');
                    });
            });
        }
        if (isset($filters['from'])) {
            $orders->whereDate('created_at', '>=', $filters['from']);
        }
        if (isset($filters['to'])) {
            $orders->whereDate('created_at', '<=', $filters['to']);
        }
        if (isset($filters['payment_status'])) {
            $orders->where('payment_status', $filters['payment_status']);
        }
        if (isset($filters['status'])) {
            $orders->where('status', $filters['status']);
        }

        return view('admin.orders.index', [
            'orders' => $orders->paginate(20)->withQueryString(),
            'filters' => $filters,
            'statuses' => $this->orderStatuses(),
        ]);
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in([Order::PAYMENT_PAID, Order::PAYMENT_UNPAID])],
            'status' => ['required', Rule::in($this->orderStatuses())],
        ]);

        if (
            $data['payment_status'] === Order::PAYMENT_UNPAID
            && ! \in_array($data['status'], [Order::STATUS_UNPAID, Order::STATUS_CANCELLED], true)
        ) {
            return back()->withErrors([
                'order' => 'Pesanan harus dibayar sebelum diproses, dikirim, atau diselesaikan.',
            ]);
        }

        if (
            $data['payment_status'] === Order::PAYMENT_PAID
            && $data['status'] === Order::STATUS_CANCELLED
        ) {
            return back()->withErrors([
                'order' => 'Pesanan yang sudah dibayar tidak dapat dibatalkan melalui panel ini.',
            ]);
        }

        $result = DB::transaction(function () use ($data, $order): ?string {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $wasCancelled = $lockedOrder->status === Order::STATUS_CANCELLED;
            $willCancel = $data['status'] === Order::STATUS_CANCELLED;

            if ($wasCancelled && ! $willCancel) {
                return 'Pesanan dibatalkan tidak dapat diaktifkan kembali.';
            }
            if ($willCancel && $lockedOrder->payment_status === Order::PAYMENT_PAID) {
                return 'Pesanan yang sudah dibayar tidak dapat dibatalkan melalui panel ini.';
            }
            if ($willCancel && ! $wasCancelled) {
                foreach ($lockedOrder->items()->with('product')->get() as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }
            }

            $lockedOrder->payment_status = $data['payment_status'];
            $lockedOrder->status = $willCancel
                ? Order::STATUS_CANCELLED
                : ($data['status'] === Order::STATUS_UNPAID && $data['payment_status'] === Order::PAYMENT_PAID
                    ? Order::STATUS_PROCESSING
                    : $data['status']);
            $lockedOrder->paid_at = $data['payment_status'] === Order::PAYMENT_PAID
                ? ($lockedOrder->paid_at ?? now())
                : null;
            $lockedOrder->save();

            return null;
        });

        if ($result !== null) {
            return back()->withErrors(['order' => $result]);
        }

        return back()->with('status', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEmployee(Request $request, ?int $ignoreId = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.-]*$/u"],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8', 'max:64', 'confirmed'],
        ];

        if ($ignoreId !== null) {
            $rules['email'] = array_merge($rules['email'], [Rule::unique('users', 'email')->ignore($ignoreId)]);
        }

        return $request->validate($rules, [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCustomer(Request $request, ?int $ignoreId = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.-]*$/u"],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
        ];

        if ($ignoreId !== null) {
            $rules['email'] = array_merge($rules['email'], [Rule::unique('users', 'email')->ignore($ignoreId)]);
        }

        return $request->validate($rules, [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.unique' => 'Email ini sudah digunakan.',
        ]);
    }

    private function filteredOrders(string $from, string $to): Builder
    {
        return Order::query()
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);
    }

    /**
     * @return list<string>
     */
    private function orderStatuses(): array
    {
        return [
            Order::STATUS_UNPAID,
            Order::STATUS_PROCESSING,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
        ];
    }

    private function deleteProductImage(string $imagePath): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($imagePath) && ! $disk->delete($imagePath)) {
            throw new RuntimeException('Gambar produk tidak dapat dihapus dari penyimpanan.');
        }
    }
}
