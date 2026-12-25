@extends('layouts.admin')

@section('title', 'Món ăn')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h3 class="fw-bold mb-0">🍔 Món ăn</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-cafe">+ Thêm món</a>
    </div>

    <form method="GET" class="panel mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm tên món..."></div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">Mọi danh mục</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><input type="number" min="0" name="min_price" value="{{ request('min_price') }}" class="form-control" placeholder="Giá từ"></div>
            <div class="col-md-2"><input type="number" min="0" name="max_price" value="{{ request('max_price') }}" class="form-control" placeholder="Giá đến"></div>
            <div class="col-md-2">
                <select name="sort" class="form-select">
                    <option value="">Mới nhất</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá ↑</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá ↓</option>
                    <option value="name" @selected(request('sort') === 'name')>Tên A-Z</option>
                </select>
            </div>
            <div class="col-md-1"><button class="btn btn-cafe w-100">Lọc</button></div>
        </div>
    </form>

    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Món</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                @forelse($products as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($p->image_url)<img src="{{ $p->image_url }}" class="thumb" alt="">@else<div class="thumb">{{ $p->category->icon ?? '🍽️' }}</div>@endif
                                <div><div class="fw-medium">{{ $p->name }}</div>@if($p->is_featured)<span class="badge text-bg-warning">Nổi bật</span>@endif</div>
                            </div>
                        </td>
                        <td>{{ $p->category->name }}</td>
                        <td>{{ \App\Support\Money::vnd($p->price) }}</td>
                        <td>{{ $p->stock }}</td>
                        <td>
                            @if(!$p->is_active)<span class="badge text-bg-secondary">Ẩn</span>
                            @elseif($p->stock > 0)<span class="badge text-bg-success">Còn hàng</span>
                            @else<span class="badge text-bg-danger">Hết hàng</span>@endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.show', $p) }}" class="btn btn-sm btn-light">Xem</a>
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-cafe">Sửa</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" data-confirm="Xóa món &quot;{{ $p->name }}&quot;? Lịch sử đơn hàng vẫn được giữ.">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có món ăn nào.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
