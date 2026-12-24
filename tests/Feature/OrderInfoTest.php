<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderInfoTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'customer'): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role, 'is_active' => true])->save();

        return $user;
    }

    private function product(int $price = 50000, int $stock = 5): Product
    {
        $cat = Category::firstOrCreate(['slug' => 'burger'], ['name' => 'Burger', 'icon' => '🍔']);

        return Product::create([
            'category_id' => $cat->id, 'name' => 'Burger ' . uniqid(), 'slug' => 'burger-' . uniqid(),
            'price' => $price, 'stock' => $stock, 'is_active' => true,
        ]);
    }

    private function checkout(User $user)
    {
        $this->actingAs($user)->get('/checkout')->assertOk();
        $token = session('checkout_token');

        return $this->actingAs($user)->post('/checkout', [
            'receiver_name' => 'Nguyen Van A', 'phone' => '0912345678',
            'address' => '1 Le Loi', 'checkout_token' => $token,
        ]);
    }

    public function test_customer_cancel_rules_and_stock_restore(): void
    {
        $user = $this->user();
        $p = $this->product(50000, 5);
        $this->post("/cart/add/{$p->id}", ['quantity' => 2]);
        $this->checkout($user);
        $order = Order::firstOrFail();

        $this->actingAs($user)->post("/orders/{$order->id}/cancel")->assertSessionHas('success');
        $this->assertSame(Order::CANCELLED, $order->fresh()->status);
        $this->assertSame(5, $p->fresh()->stock); // đã hoàn kho

        // Đơn đã xác nhận thì khách không tự hủy được.
        $confirmed = Order::create([
            'code' => 'CFTEST1', 'user_id' => $user->id, 'receiver_name' => 'A', 'phone' => '0912345678',
            'address' => 'X', 'subtotal' => 1, 'total' => 1, 'status' => Order::CONFIRMED,
        ]);
        $this->actingAs($user)->post("/orders/{$confirmed->id}/cancel")->assertSessionHas('error');
        $this->assertSame(Order::CONFIRMED, $confirmed->fresh()->status);
    }

    public function test_customer_cannot_view_someone_elses_order(): void
    {
        $owner = $this->user();
        $other = $this->user();
        $order = Order::create([
            'code' => 'CFTEST2', 'user_id' => $owner->id, 'receiver_name' => 'A', 'phone' => '0912345678',
            'address' => 'X', 'subtotal' => 1, 'total' => 1,
        ]);

        $this->actingAs($other)->get("/orders/{$order->id}")->assertForbidden();
        $this->actingAs($owner)->get("/orders/{$order->id}")->assertOk();
    }

    public function test_order_history_lists_only_own_orders(): void
    {
        $owner = $this->user();
        $other = $this->user();
        Order::create([
            'code' => 'CFOWN1', 'user_id' => $owner->id, 'receiver_name' => 'A', 'phone' => '0912345678',
            'address' => 'X', 'subtotal' => 1, 'total' => 1,
        ]);
        Order::create([
            'code' => 'CFOTHER1', 'user_id' => $other->id, 'receiver_name' => 'B', 'phone' => '0912345679',
            'address' => 'Y', 'subtotal' => 1, 'total' => 1,
        ]);

        $this->actingAs($owner)->get('/orders')->assertOk()->assertSee('CFOWN1')->assertDontSee('CFOTHER1');
    }

    public function test_staff_status_flow_and_revenue_only_counts_completed(): void
    {
        $staff = $this->user('staff');
        $customer = $this->user();
        $order = Order::create([
            'code' => 'CFTEST3', 'user_id' => $customer->id, 'receiver_name' => 'A', 'phone' => '0912345678',
            'address' => 'X', 'subtotal' => 100000, 'total' => 100000,
        ]);

        $this->actingAs($staff)->patch("/admin/orders/{$order->id}/status", ['status' => 'completed'])->assertSessionHas('error');
        $this->assertSame(0, (int) Order::completed()->sum('total'));

        foreach (['confirmed', 'preparing', 'delivering', 'completed'] as $s) {
            $this->actingAs($staff)->patch("/admin/orders/{$order->id}/status", ['status' => $s])->assertSessionHas('success');
        }
        $this->assertSame(100000, (int) Order::completed()->sum('total'));
    }
}
