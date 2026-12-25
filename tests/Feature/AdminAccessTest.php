<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        $u = User::factory()->create();
        $u->forceFill(['role' => $role])->save();
        return $u;
    }

    public function test_customer_gets_403_on_admin_routes(): void
    {
        $customer = $this->userWithRole('customer');

        foreach (['/admin', '/admin/orders', '/admin/products', '/admin/categories', '/admin/users'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
    }

    public function test_staff_can_manage_orders_but_not_catalog_or_users(): void
    {
        $staff = $this->userWithRole('staff');

        $this->actingAs($staff)->get('/admin')->assertOk();
        $this->actingAs($staff)->get('/admin/orders')->assertOk();
        $this->actingAs($staff)->get('/admin/products')->assertForbidden();
        $this->actingAs($staff)->get('/admin/categories')->assertForbidden();
        $this->actingAs($staff)->get('/admin/users')->assertForbidden();
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $admin = $this->userWithRole('admin');

        foreach (['/admin', '/admin/orders', '/admin/products', '/admin/products/create', '/admin/categories', '/admin/categories/create', '/admin/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_category_crud_and_delete_blocked_when_has_products(): void
    {
        $admin = $this->userWithRole('admin');

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Bánh ngọt', 'icon' => '🍰'])
            ->assertRedirect(route('admin.categories.index'));
        $cat = Category::where('name', 'Bánh ngọt')->firstOrFail();

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Bánh ngọt'])->assertSessionHasErrors('name');

        Product::create(['category_id' => $cat->id, 'name' => 'Tiramisu', 'slug' => 'tiramisu', 'price' => 50000, 'stock' => 5]);
        $this->actingAs($admin)->delete("/admin/categories/{$cat->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }

    public function test_admin_product_validation_rejects_bad_input(): void
    {
        $admin = $this->userWithRole('admin');
        $cat = Category::create(['name' => 'C', 'slug' => 'c']);

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => 999, 'name' => '', 'price' => -5, 'stock' => -1,
        ])->assertSessionHasErrors(['category_id', 'name', 'price', 'stock']);

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $cat->id, 'name' => 'Món OK', 'price' => 10000, 'stock' => 3,
        ])->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Món OK', 'slug' => 'mon-ok']);
    }

    public function test_admin_cannot_demote_or_lock_self_but_can_change_others(): void
    {
        $admin = $this->userWithRole('admin');
        $other = $this->userWithRole('customer');

        $this->actingAs($admin)->put("/admin/users/{$admin->id}", [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'customer', 'is_active' => 1,
        ])->assertSessionHas('error');
        $this->assertSame('admin', $admin->fresh()->role);

        $this->actingAs($admin)->put("/admin/users/{$other->id}", [
            'name' => $other->name, 'email' => $other->email, 'role' => 'staff', 'is_active' => 0,
        ])->assertRedirect(route('admin.users.index'));
        $this->assertSame('staff', $other->fresh()->role);
        $this->assertFalse($other->fresh()->is_active);
    }
}
