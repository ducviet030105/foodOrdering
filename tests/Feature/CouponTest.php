<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'customer', 'is_active' => true])->save();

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

    public function test_totals_shipping_and_coupon(): void
    {
        $p = $this->product(60000, 10);
        Coupon::create(['code' => 'CAFE10', 'discount_percent' => 10, 'min_order' => 100000]);

        $this->post("/cart/add/{$p->id}", ['quantity' => 2]); // 120.000 → có phí ship 15.000
        $this->post('/cart-coupon', ['code' => 'cafe10'])->assertSessionHas('success');

        $totals = app(\App\Services\CartService::class)->totals();
        $this->assertSame(120000, $totals['subtotal']);
        $this->assertSame(15000, $totals['shipping']);
        $this->assertSame(12000, $totals['discount']);
        $this->assertSame(123000, $totals['total']);

        $this->post('/cart-coupon', ['code' => 'NOPE'])->assertSessionHas('error');
    }

    public function test_coupon_must_meet_minimum_order(): void
    {
        $p = $this->product(50000, 10);
        Coupon::create(['code' => 'CAFE10', 'discount_percent' => 10, 'min_order' => 100000]);

        $this->post("/cart/add/{$p->id}", ['quantity' => 1]);
        $this->post('/cart-coupon', ['code' => 'CAFE10'])->assertSessionHas('error');
        $this->assertSame(0, app(\App\Services\CartService::class)->totals()['discount']);
    }

    public function test_place_order_persists_coupon_discount(): void
    {
        $user = $this->user();
        $p = $this->product(60000, 10);
        Coupon::create(['code' => 'CAFE10', 'discount_percent' => 10, 'min_order' => 100000]);

        $this->post("/cart/add/{$p->id}", ['quantity' => 2]);
        $this->post('/cart-coupon', ['code' => 'CAFE10'])->assertSessionHas('success');
        $this->checkout($user)->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(120000, $order->subtotal);
        $this->assertSame(12000, $order->discount);
        $this->assertSame('CAFE10', $order->coupon_code);
        $this->assertSame(123000, $order->total);
    }
}
