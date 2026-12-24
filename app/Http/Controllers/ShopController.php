<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:120'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'in:newest,price_asc,price_desc,name'],
        ]);

        $query = Product::with('category')->where('is_active', true);

        if ($q = $request->query('q')) {
            $query->where('name', 'like', '%' . $q . '%');
        }
        if ($slug = $request->query('category')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $slug));
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->query('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->query('max_price'));
        }
        if ($request->boolean('sale')) {
            $query->onSale();
        }

        match ($request->query('sort', 'newest')) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        return view('shop.index', [
            'products' => $query->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'activeCategory' => $request->query('category'),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('shop.show', [
            'product' => $product->load('category'),
            'related' => Product::with('category')->available()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(4)->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
