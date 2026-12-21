<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_to_cart_checkout_and_simulate_payment(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = Product::create([
            'name' => 'Sepatu Hiking',
            'sku' => 'BOOT-01',
            'price' => '325000.00',
            'stock' => 5,
        ]);

        $this->get(route('products'))->assertOk()->assertSee($product->name);
        $this->actingAs($customer);
        $this->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect(route('cart'));
        $this->get(route('cart'))->assertOk()->assertSee($product->name);
        $this->get(route('checkout'))->assertOk()->assertSee('Rp650.000');

        $this->post(route('checkout.store'), [
            'shipping_address' => 'Jalan Merdeka nomor 123, Jakarta',
        ])->assertRedirect();

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(Order::PAYMENT_UNPAID, $order->payment_status);
        $this->assertSame(Order::STATUS_UNPAID, $order->status);
        $this->assertSame('650000.00', $order->total);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame([], session('cart', []));

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee($order->order_number);
        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Belum dibayar');

        $this->post(route('orders.pay', $order))
            ->assertRedirect()
            ->assertSessionHas('status');

        $order->refresh();
        $this->assertSame(Order::PAYMENT_PAID, $order->payment_status);
        $this->assertSame(Order::STATUS_PROCESSING, $order->status);
        $this->assertNotNull($order->paid_at);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Pembayaran simulasi telah dikonfirmasi');
    }

    public function test_customers_cannot_checkout_with_empty_cart_or_see_other_customer_orders(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $otherCustomer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $order = Order::create([
            'order_number' => 'HT-PRIVATE-ORDER',
            'user_id' => $otherCustomer->id,
            'total' => '100.00',
            'payment_status' => Order::PAYMENT_UNPAID,
            'status' => Order::STATUS_UNPAID,
            'shipping_address' => 'Alamat rahasia pelanggan lainnya',
        ]);

        $this->actingAs($customer)
            ->get(route('checkout'))
            ->assertRedirect(route('products'));
        $this->get(route('orders.show', $order))->assertNotFound();
    }

    public function test_customer_cannot_add_more_items_than_available_stock(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $product = Product::create([
            'name' => 'Kompor Portable',
            'sku' => 'STOVE-01',
            'price' => '100000.00',
            'stock' => 1,
        ]);

        $this->actingAs($customer)
            ->from(route('products'))
            ->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect(route('products'))
            ->assertSessionHasErrors('cart');

        $this->assertSame([], session('cart', []));
    }
}
