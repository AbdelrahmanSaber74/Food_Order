<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_place_order()
    {
        $user = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($user)->post('/order', [
            'food'       => 'Burger',
            'price'      => 50,
            'qty'        => 2,
            'full_name'  => 'John Doe',
            'contact'    => '01234567890',
            'email'      => $user->email,
            'address'    => '123 Test St',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['customer_email' => $user->email]);
    }

    public function test_guest_cannot_place_order()
    {
        $response = $this->post('/order', [
            'food'  => 'Pizza',
            'price' => 80,
            'qty'   => 1,
        ]);

        $response->assertRedirect('/login');
    }

    public function test_admin_can_update_order_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create(['status' => OrderStatus::Pending->value]);

        $response = $this->actingAs($admin)->put("/admin/orders/{$order->id}", [
            'status' => OrderStatus::Accepted->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => OrderStatus::Accepted->value]);
    }

    public function test_guest_cannot_access_cart()
    {
        $this->get('/cart')->assertRedirect('/login');
        $this->get('/cart/add/1')->assertRedirect('/login');
    }
}
