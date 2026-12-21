<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Services\ProductSkuGenerator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', [
            'productCount' => Product::count(),
            'lowStockCount' => Product::whereBetween('stock', [1, 5])->count(),
            'outOfStockCount' => Product::where('stock', 0)->count(),
            'customerCount' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'blockedCount' => User::where('role', User::ROLE_CUSTOMER)->where('is_blocked', true)->count(),
        ]);
    }

    public function products(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'stock' => ['nullable', 'in:available,low,out'],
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

        return view('staff.products', [
            'products' => $products->orderBy('name')->paginate(20)->withQueryString(),
            'filters' => $filters,
        ]);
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

        return redirect()->route('staff.products')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function restock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);

        $product->increment('stock', $data['quantity']);

        return back()->with('status', "Stok {$product->name} ditambahkan.");
    }

    public function customers(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'account_status' => ['nullable', 'in:active,blocked'],
        ]);
        $customers = User::where('role', User::ROLE_CUSTOMER)
            ->when($filters['q'] ?? null, function (Builder $query, string $term): void {
                $query->where(function (Builder $search) use ($term): void {
                    $search->where('name', 'like', '%'.$term.'%')
                        ->orWhere('email', 'like', '%'.$term.'%');
                });
            })
            ->when(($filters['account_status'] ?? null) === 'active', fn (Builder $query) => $query->where('is_blocked', false))
            ->when(($filters['account_status'] ?? null) === 'blocked', fn (Builder $query) => $query->where('is_blocked', true));

        return view('staff.customers.index', [
            'customers' => $customers->orderByDesc('created_at')->paginate(20)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function showCustomer(User $customer): View
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        return view('staff.customers.show', ['customer' => $customer]);
    }

    public function blockCustomer(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $data = $request->validate([
            'block_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        $customer->is_blocked = true;
        $customer->blocked_at = now();
        $customer->block_reason = $data['block_reason'];
        $customer->save();

        return redirect()->route('staff.customers.show', $customer);
    }

    public function unblockCustomer(User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $customer->is_blocked = false;
        $customer->blocked_at = null;
        $customer->block_reason = null;
        $customer->save();

        return redirect()->route('staff.customers.show', $customer);
    }

    public function editProfile(): View
    {
        return view('staff.profile', ['employee' => request()->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $employee = $request->user();
        abort_unless($employee instanceof User && $employee->hasStaffAccess(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.-]*$/u"],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email,'.$employee->id],
            'password' => ['nullable', 'string', 'min:8', 'max:64', 'confirmed'],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $employee->name = $data['name'];
        $employee->email = strtolower(trim($data['email']));

        if (! empty($data['password'])) {
            $employee->password = $data['password'];
        }

        $employee->save();

        return redirect()->route('staff.profile.edit')->with('status', 'Profil berhasil diperbarui.');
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
}
