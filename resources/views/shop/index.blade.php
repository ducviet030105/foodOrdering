@extends('layouts.app')

@section('title', 'Thực đơn – Café')

@section('content')
    <h2 class="section-title">{{ $products->total() }}+ món ngon trong thực đơn</h2>

    {{-- Bộ lọc --}}
    <form method="GET" action="{{ route('shop.index') }}" class="panel mb-4">
        <div class="row g-2 align-items-end">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Danh mục</label>
                <select name="category" class="form-select">
                    <option value="">Tất cả</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Giá từ (₫)</label>
                <input type="number" name="min_price" min="0" class="form-control" value="{{ request('min_price') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Đến (₫)</label>
                <input type="number" name="max_price" min="0" class="form-control" value="{{ request('max_price') }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted mb-1">Sắp xếp</label>
                <select name="sort" class="form-select">
                    <option value="newest" @selected(request('sort', 'newest') === 'newest')>Mới nhất</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá tăng dần</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá giảm dần</option>
                    <option value="name" @selected(request('sort') === 'name')>Tên A → Z</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button class="btn btn-cafe flex-grow-1">Lọc</button>
                <a href="{{ route('shop.index') }}" class="btn btn-light rounded-3" title="Xóa lọc">✖</a>
            </div>
        </div>
        @if(request('sale'))
            <input type="hidden" name="sale" value="1">
            <div class="mt-2"><span class="badge text-bg-danger">Đang xem: món khuyến mãi</span></div>
        @endif
    </form>

    @if(request('q'))
        <p class="text-muted">Kết quả cho "<strong>{{ request('q') }}</strong>"</p>
    @endif

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-xl-4">@include('partials.product-card', ['product' => $product])</div>
        @empty
            <div class="col-12">
                <div class="panel text-center text-muted py-5">😕 Không tìm thấy món phù hợp. Hãy thử thay đổi bộ lọc.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
