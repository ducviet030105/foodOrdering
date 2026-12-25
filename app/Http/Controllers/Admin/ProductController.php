<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->query('q'), fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->query('category'), fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->query('min_price') !== null && $request->query('min_price') !== '', fn ($q) => $q->where('price', '>=', (int) $request->query('min_price')))
            ->when($request->query('max_price') !== null && $request->query('max_price') !== '', fn ($q) => $q->where('price', '<=', (int) $request->query('max_price')))
            ->when(true, function ($q) use ($request) {
                match ($request->query('sort')) {
                    'price_asc' => $q->orderBy('price'),
                    'price_desc' => $q->orderByDesc('price'),
                    'name' => $q->orderBy('name'),
                    default => $q->latest(),
                };
            })
            ->paginate(10)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'rating' => 4.5]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $data = $this->payload($request);
        $data['slug'] = Product::uniqueSlug($data['name']);

        try {
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }
            Product::create($data);
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Không thể lưu món ăn (lỗi upload hoặc cơ sở dữ liệu).');
        }

        return redirect()->route('admin.products.index')->with('success', 'Đã thêm món ăn.');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', ['product' => $product->load('category')->loadSum('orderItems as sold', 'quantity')]);
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $this->payload($request);
        $data['slug'] = Product::uniqueSlug($data['name'], $product->id);

        try {
            if ($request->hasFile('image')) {
                $this->deleteImage($product);
                $data['image'] = $request->file('image')->store('products', 'public');
            }
            $product->update($data);
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Không thể cập nhật món ăn.');
        }

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật món ăn.');
    }

    public function destroy(Product $product)
    {
        $this->deleteImage($product);
        $product->delete(); // order_items.product_id => NULL, lịch sử đơn vẫn giữ tên/giá

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa món ăn.');
    }

    private function payload(ProductRequest $request): array
    {
        $data = $request->safe()->except('image');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['rating'] = $data['rating'] ?? 4.5;
        $data['old_price'] = $data['old_price'] ?? null;

        return $data;
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image && !Str::startsWith($product->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($product->image);
        }
    }
}
