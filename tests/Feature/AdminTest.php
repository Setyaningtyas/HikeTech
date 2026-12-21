<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_are_forbidden_to_non_admin_roles(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => User::ROLE_EMPLOYEE]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_CUSTOMER]))
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_products(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard owner');

        $this->post(route('admin.products.store'), [
            'name' => 'Tenda Ringan',
            'price' => '550000',
            'stock' => '5',
        ])->assertRedirect(route('admin.products'));

        $product = Product::where('name', 'Tenda Ringan')->firstOrFail();
        $originalSku = $product->sku;
        $this->assertMatchesRegularExpression('/^TENDA-RINGAN-[A-Z0-9]{8}$/', $originalSku);
        $this->get(route('admin.products'))->assertOk()->assertSee('Tenda Ringan');
        $this->get(route('admin.products.edit', $product))->assertOk()->assertSee('Edit produk');

        $this->put(route('admin.products.update', $product), [
            'name' => 'Tenda Jelajah',
            'sku' => 'CUSTOM-SKU-IS-IGNORED',
            'price' => '600000',
            'stock' => '8',
        ])->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Tenda Jelajah',
            'sku' => $originalSku,
            'stock' => 8,
        ]);

        $product->refresh();
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $order = Order::create([
            'order_number' => 'HT-PRODUCT-SNAPSHOT',
            'user_id' => $customer->id,
            'total' => '600000.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat pengiriman lengkap',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'unit_price' => $product->price,
            'quantity' => 1,
            'line_total' => '600000.00',
        ]);

        $this->delete(route('admin.products.delete', $product))->assertRedirect(route('admin.products'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => null,
            'product_name' => 'Tenda Jelajah',
            'product_sku' => $originalSku,
        ]);
    }

    public function test_admin_can_upload_replace_and_delete_product_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        $this->post(route('admin.products.store'), [
            'name' => 'Sepatu Trail',
            'price' => '325000',
            'stock' => '4',
            'image' => $this->fakePng('trail.png'),
        ])->assertRedirect(route('admin.products'));

        $product = Product::where('name', 'Sepatu Trail')->firstOrFail();
        $this->assertMatchesRegularExpression('/^SEPATU-TRAIL-[A-Z0-9]{8}$/', $product->sku);
        $oldImage = $product->image_path;
        $this->assertNotNull($oldImage);
        Storage::disk('public')->assertExists($oldImage);

        $this->get(route('admin.products'))
            ->assertOk()
            ->assertSee('storage/'.$oldImage);

        $this->put(route('admin.products.update', $product), [
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => $product->price,
            'stock' => $product->stock,
            'image' => $this->fakePng('replacement.png'),
        ])->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertNotSame($oldImage, $product->image_path);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image_path);

        $this->delete(route('admin.products.delete', $product))->assertRedirect(route('admin.products'));
        Storage::disk('public')->assertMissing($product->image_path);
    }

    public function test_admin_product_image_validation_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Sepatu Trail',
                'price' => '325000',
                'stock' => '4',
                'image' => UploadedFile::fake()->create('payload.svg', 2, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseMissing('products', ['name' => 'Sepatu Trail']);
    }

    public function test_product_skus_are_generated_uniquely_and_ignore_client_input(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        foreach (['sku-one', 'sku-two'] as $sku) {
            $this->post(route('admin.products.store'), [
                'name' => 'Carrier Gunung',
                'sku' => $sku,
                'price' => '250000',
                'stock' => '2',
            ])->assertRedirect(route('admin.products'));
        }

        $skus = Product::where('name', 'Carrier Gunung')->orderBy('id')->pluck('sku');
        $this->assertCount(2, $skus);
        $this->assertNotSame($skus[0], $skus[1]);
        $this->assertMatchesRegularExpression('/^CARRIER-GUNUNG-[A-Z0-9]{8}$/', $skus[0]);
        $this->assertMatchesRegularExpression('/^CARRIER-GUNUNG-[A-Z0-9]{8}$/', $skus[1]);
    }

    public function test_admin_can_manage_customers_and_create_edit_delete_employees(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create([
            'name' => 'Pelanggan Lama',
            'email' => 'customer@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.customers'))
            ->assertOk()
            ->assertSee($customer->email);

        $this->put(route('admin.customers.update', $customer), [
            'name' => 'Pelanggan Baru',
            'email' => 'customer-new@example.com',
        ])->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $customer->id, 'name' => 'Pelanggan Baru']);
        $this->delete(route('admin.customers.delete', $customer))->assertRedirect(route('admin.customers'));

        $this->get(route('admin.employees.create'))->assertOk()->assertSee('Tambah karyawan');
        $this->post(route('admin.employees.store'), [
            'name' => 'Karyawan Baru',
            'email' => 'employee@example.com',
            'password' => 'employee-secret',
            'password_confirmation' => 'employee-secret',
        ])->assertRedirect(route('admin.employees'));

        $employee = User::where('email', 'employee@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_EMPLOYEE, $employee->role);

        $this->put(route('admin.employees.update', $employee), [
            'name' => 'Karyawan Diperbarui',
            'email' => 'employee-new@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.employees'));

        $employee->refresh();
        $this->assertSame(User::ROLE_EMPLOYEE, $employee->role);
        $this->assertSame('Karyawan Diperbarui', $employee->name);

        $this->delete(route('admin.employees.delete', $employee))->assertRedirect(route('admin.employees'));
        $this->assertDatabaseMissing('users', ['id' => $employee->id]);
    }

    public function test_admin_cannot_delete_a_customer_with_transaction_history(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        Order::create([
            'order_number' => 'HT-RETAIN-CUSTOMER',
            'user_id' => $customer->id,
            'total' => '100.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat lengkap pelanggan',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.customers.delete', $customer))
            ->assertSessionHasErrors('account');

        $this->assertDatabaseHas('users', ['id' => $customer->id]);
    }

    public function test_dashboard_date_filters_count_paid_revenue_and_orders(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $today = now()->startOfDay();

        $paidOrder = Order::create([
            'order_number' => 'HT-REPORT-PAID',
            'user_id' => $customer->id,
            'total' => '125000.00',
            'payment_status' => Order::PAYMENT_PAID,
            'status' => Order::STATUS_PROCESSING,
            'shipping_address' => 'Alamat rumah pelanggan',
            'paid_at' => $today,
        ]);
        $paidOrder->created_at = $today;
        $paidOrder->save();
        $unpaidOrder = Order::create([
            'order_number' => 'HT-REPORT-UNPAID',
            'user_id' => $customer->id,
            'total' => '50000.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat rumah pelanggan',
        ]);
        $unpaidOrder->created_at = $today->copy()->subDays(10);
        $unpaidOrder->save();

        $this->actingAs($admin)
            ->get(route('admin.dashboard', [
                'from' => $today->toDateString(),
                'to' => $today->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Rp125.000')
            ->assertSee('HT-REPORT-PAID')
            ->assertDontSee('HT-REPORT-UNPAID');
    }

    public function test_admin_can_mark_order_paid_and_cancel_unpaid_order_restoring_stock(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = Product::create([
            'name' => 'Carrier',
            'sku' => 'CARRY-1',
            'price' => '200000.00',
            'stock' => 4,
        ]);
        $order = Order::create([
            'order_number' => 'HT-ADMIN-ORDER',
            'user_id' => $customer->id,
            'total' => '200000.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat lengkap pelanggan',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'unit_price' => $product->price,
            'quantity' => 2,
            'line_total' => '400000.00',
        ]);
        $product->decrement('stock', 2);

        $this->actingAs($admin)
            ->get(route('admin.orders'))
            ->assertOk()
            ->assertSee('HT-ADMIN-ORDER');

        $this->put(route('admin.orders.update', $order), [
            'payment_status' => Order::PAYMENT_PAID,
            'status' => Order::STATUS_UNPAID,
        ])->assertSessionHas('status');

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertNotNull($order->paid_at);

        $anotherOrder = Order::create([
            'order_number' => 'HT-ADMIN-CANCEL',
            'user_id' => $customer->id,
            'total' => '200000.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat lengkap pelanggan',
        ]);
        $anotherOrder->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'unit_price' => $product->price,
            'quantity' => 1,
            'line_total' => '200000.00',
        ]);
        $product->decrement('stock');

        $this->put(route('admin.orders.update', $anotherOrder), [
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_CANCELLED,
        ])->assertSessionHas('status');

        $anotherOrder->refresh();
        $this->assertSame(Order::STATUS_CANCELLED, $anotherOrder->status);
        $this->assertSame(2, $product->fresh()->stock);

        $this->put(route('admin.orders.update', $order), [
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_PROCESSING,
        ])->assertSessionHasErrors('order');
    }

    private function fakePng(string $name): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l1sAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }
}
