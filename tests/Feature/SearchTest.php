<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    private function seedMenu(): void
    {
        $burger = Category::create(['name' => 'Burger', 'slug' => 'burger', 'icon' => '🍔']);
        $drink = Category::create(['name' => 'Đồ uống', 'slug' => 'do-uong', 'icon' => '🧋']);

        Product::create(['category_id' => $burger->id, 'name' => 'Burger bò', 'slug' => 'burger-bo', 'price' => 60000, 'stock' => 5, 'is_featured' => true]);
        Product::create(['category_id' => $burger->id, 'name' => 'Burger gà', 'slug' => 'burger-ga', 'price' => 40000, 'stock' => 5]);
        Product::create(['category_id' => $drink->id, 'name' => 'Trà đào', 'slug' => 'tra-dao', 'price' => 30000, 'stock' => 5]);
        Product::create(['category_id' => $drink->id, 'name' => 'Trà hết hàng', 'slug' => 'tra-het', 'price' => 20000, 'stock' => 0]);
        Product::create(['category_id' => $drink->id, 'name' => 'Món ẩn', 'slug' => 'mon-an', 'price' => 20000, 'stock' => 5, 'is_active' => false]);
    }

    public function test_menu_listing_and_detail_pages_render(): void
    {
        $this->seedMenu();

        $this->get('/menu')->assertOk()->assertSee('Trà đào')->assertDontSee('Món ẩn');
        $this->get('/menu/burger-bo')->assertOk()->assertSee('Burger bò');
        $this->get('/menu/mon-an')->assertNotFound();
        $this->get('/menu/khong-ton-tai')->assertNotFound();
    }

    public function test_search_filter_and_sort(): void
    {
        $this->seedMenu();

        $this->get('/menu?q=Trà')->assertSee('Trà đào')->assertDontSee('Burger bò');
        $this->get('/menu?category=burger')->assertSee('Burger bò')->assertDontSee('Trà đào');
        $this->get('/menu?min_price=35000&max_price=65000')->assertSee('Burger bò')->assertSee('Burger gà')->assertDontSee('Trà đào');

        $html = $this->get('/menu?sort=price_asc')->getContent();
        $this->assertLessThan(strpos($html, 'Burger gà'), strpos($html, 'Trà đào'));
    }

    public function test_invalid_filter_input_is_rejected(): void
    {
        $this->get('/menu?sort=drop_table')->assertSessionHasErrors('sort');
    }
}
