<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\RoleAccountsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_routes_require_an_employee_or_admin_role(): void
    {
        $this->get(route('staff.home'))->assertRedirect(route('login'));

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->actingAs($customer)->get(route('staff.home'))->assertForbidden();

        $employee = User::factory()->create(['role' => User::ROLE_EMPLOYEE]);
        $this->actingAs($employee)->get(route('staff.home'))
            ->assertOk()
            ->assertSee('Panel karyawan');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)->get(route('staff.home'))->assertOk();
    }

    public function test_staff_and_admin_accounts_are_seeded_from_environment_configuration(): void
    {
        config()->set('role_accounts.employee', [
            'name' => 'Petugas HikeTech',
            'email' => 'staff@example.com',
            'password' => 'staff-secret-123',
        ]);
        config()->set('role_accounts.admin', [
            'name' => 'Admin HikeTech',
            'email' => 'admin@example.com',
            'password' => 'admin-secret-123',
        ]);

        app(RoleAccountsSeeder::class)->run();

        $staff = User::where('email', 'staff@example.com')->firstOrFail();
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_EMPLOYEE, $staff->role);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check('staff-secret-123', $staff->password));
        $this->assertTrue(Hash::check('admin-secret-123', $admin->password));
    }

    public function test_employee_account_can_be_seeded_without_admin_credentials(): void
    {
        config()->set('role_accounts.employee', [
            'name' => 'Petugas HikeTech',
            'email' => 'staff@example.com',
            'password' => 'staff-secret-123',
        ]);
        config()->set('role_accounts.admin', [
            'name' => '',
            'email' => '',
            'password' => '',
        ]);

        app(RoleAccountsSeeder::class)->run();

        $staff = User::where('email', 'staff@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_EMPLOYEE, $staff->role);
        $this->assertDatabaseMissing('users', ['role' => User::ROLE_ADMIN]);
    }

    public function test_employee_can_create_product_and_add_stock_with_valid_quantities(): void
    {
        $employee = User::factory()->create(['role' => User::ROLE_EMPLOYEE]);
        $this->actingAs($employee);

        $this->post(route('staff.products.store'), [
            'name' => 'Sepatu Jelajah',
            'price' => '125000',
            'stock' => '7',
        ])->assertRedirect(route('staff.products'));

        $product = Product::where('name', 'Sepatu Jelajah')->firstOrFail();
        $this->assertMatchesRegularExpression('/^SEPATU-JELAJAH-[A-Z0-9]{8}$/', $product->sku);
        $this->assertSame(7, $product->stock);
        $this->get(route('staff.products'))
            ->assertOk()
            ->assertSee('Sepatu Jelajah');

        $this->patch(route('staff.products.restock', $product), [
            'quantity' => '8',
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 15,
        ]);

        $this->from(route('staff.products'))->patch(route('staff.products.restock', $product), [
            'quantity' => '0',
        ])->assertRedirect(route('staff.products'))
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock' => 15,
        ]);
    }

    public function test_employee_can_upload_an_image_when_creating_a_product(): void
    {
        Storage::fake('public');
        $employee = User::factory()->create(['role' => User::ROLE_EMPLOYEE]);

        $this->actingAs($employee)->post(route('staff.products.store'), [
            'name' => 'Sepatu Gunung',
            'price' => '400000',
            'stock' => '3',
            'image' => $this->fakePng('boot.png'),
        ])->assertRedirect(route('staff.products'));

        $product = Product::where('name', 'Sepatu Gunung')->firstOrFail();
        $this->assertMatchesRegularExpression('/^SEPATU-GUNUNG-[A-Z0-9]{8}$/', $product->sku);
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }

    public function test_employee_can_edit_their_private_profile_without_changing_role(): void
    {
        $employee = User::factory()->create([
            'email' => 'employee@example.com',
            'role' => User::ROLE_EMPLOYEE,
        ]);

        $this->actingAs($employee)
            ->get(route('staff.profile.edit'))
            ->assertOk()
            ->assertSee('Profil saya')
            ->assertSee('data-password-toggle');

        $this->put(route('staff.profile.update'), [
            'name' => 'Karyawan Baru',
            'email' => 'staff@example.com',
            'password' => 'new-staff-password',
            'password_confirmation' => 'new-staff-password',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect()
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $employee->refresh();
        $this->assertSame('Karyawan Baru', $employee->name);
        $this->assertSame('staff@example.com', $employee->email);
        $this->assertSame(User::ROLE_EMPLOYEE, $employee->role);
        $this->assertTrue(Hash::check('new-staff-password', $employee->password));
    }

    public function test_employee_can_view_customer_profile_and_manage_blacklist(): void
    {
        $employee = User::factory()->create(['role' => User::ROLE_EMPLOYEE]);
        $customer = User::factory()->create([
            'name' => 'Pelanggan HikeTech',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->actingAs($employee)
            ->get(route('staff.customers.index'))
            ->assertOk()
            ->assertSee($customer->email);

        $this->get(route('staff.customers.show', $customer))
            ->assertOk()
            ->assertSee($customer->name);

        $this->post(route('staff.customers.block', $customer), [
            'block_reason' => 'Pelanggaran aturan toko',
        ])->assertRedirect(route('staff.customers.show', $customer));

        $customer->refresh();
        $this->assertTrue($customer->is_blocked);
        $this->assertSame('Pelanggaran aturan toko', $customer->block_reason);
        $this->assertNotNull($customer->blocked_at);

        $this->actingAs($customer->fresh())
            ->get(route('home'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($employee);
        $this->delete(route('staff.customers.unblock', $customer))
            ->assertRedirect(route('staff.customers.show', $customer));

        $customer->refresh();
        $this->assertFalse($customer->is_blocked);
        $this->assertNull($customer->block_reason);
        $this->assertNull($customer->blocked_at);
    }

    public function test_customers_cannot_open_staff_profile_or_escalate_account_role(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)->get(route('staff.profile.edit'))->assertForbidden();

        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'new@example.com',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
            'role' => User::ROLE_EMPLOYEE,
        ])->assertRedirect('/');

        $newUser = User::where('email', 'new@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $newUser->role);
    }

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
