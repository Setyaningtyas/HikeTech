<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        return view('staff.index', [
            'productCount' => Product::count(),
            'customerCount' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'blockedCount' => User::where('role', User::ROLE_CUSTOMER)->where('is_blocked', true)->count(),
        ]);
    }

    public function products(): View
    {
        return view('staff.products', [
            'products' => Product::orderBy('name')->paginate(15),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $sku = $request->input('sku');

        if (\is_string($sku)) {
            $request->merge(['sku' => strtoupper(trim($sku))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'sku' => ['required', 'string', 'alpha_dash', 'max:64', 'unique:products,sku'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000000'],
        ], [
            'sku.unique' => 'Kode SKU sudah digunakan.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok awal tidak boleh kurang dari nol.',
        ]);

        Product::create($data);

        return redirect()->route('staff.products')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function restock(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ], [
            'quantity.required' => 'Jumlah penambahan stok wajib diisi.',
            'quantity.integer' => 'Jumlah stok harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah penambahan stok minimal 1.',
        ]);

        $quantity = (int) $data['quantity'];
        $updated = Product::query()
            ->whereKey($product->getKey())
            ->where('stock', '<=', 1_000_000_000 - $quantity)
            ->increment('stock', $quantity);

        if ($updated !== 1) {
            return back()->withErrors([
                'quantity' => 'Stok produk sudah mencapai batas maksimum.',
            ]);
        }

        return back()->with('status', "Stok {$product->name} berhasil ditambahkan.");
    }

    public function customers(): View
    {
        return view('staff.customers.index', [
            'customers' => User::where('role', User::ROLE_CUSTOMER)
                ->orderByDesc('created_at')
                ->paginate(20),
        ]);
    }

    public function showCustomer(User $customer): View
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        return view('staff.customers.show', compact('customer'));
    }

    public function blockCustomer(Request $request, User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $data = $request->validate([
            'block_reason' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'block_reason.required' => 'Alasan blacklist wajib diisi.',
            'block_reason.min' => 'Alasan minimal 3 karakter.',
            'block_reason.max' => 'Alasan maksimal 500 karakter.',
        ]);

        $customer->is_blocked = true;
        $customer->blocked_at = Carbon::now();
        $customer->block_reason = $data['block_reason'];
        $customer->save();

        return redirect()
            ->route('staff.customers.show', $customer)
            ->with('status', 'Pelanggan berhasil dimasukkan ke daftar blacklist.');
    }

    public function unblockCustomer(User $customer): RedirectResponse
    {
        abort_unless($customer->role === User::ROLE_CUSTOMER, 404);

        $customer->is_blocked = false;
        $customer->blocked_at = null;
        $customer->block_reason = null;
        $customer->save();

        return redirect()
            ->route('staff.customers.show', $customer)
            ->with('status', 'Pelanggan berhasil dikeluarkan dari daftar blacklist.');
    }

    public function editProfile(Request $request): View
    {
        return view('staff.profile', [
            'employee' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $employee = $request->user();
        $emailInput = $request->input('email');

        if (\is_string($emailInput)) {
            $request->merge(['email' => strtolower(trim($emailInput))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.-]*$/u"],
            'email' => [
                'required',
                'email:rfc',
                'max:254',
                Rule::unique('users', 'email')->ignore($employee->getAuthIdentifier()),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:64', 'confirmed'],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $oldEmail = $employee->email;
        $employee->name = $data['name'];
        $employee->email = strtolower(trim($data['email']));

        if (! empty($data['password'])) {
            $employee->password = Hash::make($data['password']);
        }

        $employee->save();

        if ($oldEmail !== $employee->email) {
            DB::table('password_reset_tokens')->where('email', $oldEmail)->delete();
        }

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}
