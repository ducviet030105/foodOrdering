@extends('layouts.app')

@section('title', $product->name . ' – Café')

@section('content')
    <nav class="small mb-3 text-muted">
        <a href="{{ route('home') }}">Trang chủ</a> /
        <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a> /
        {{ $product->name }}
    </nav>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="detail-img">
            @else
                <div class="detail-emoji">{{ $product->category->icon ?? '🍽️' }}</div>
            @endif
        </div>

        <div class="col-lg-6">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="h3 fw-bold mb-1">{{ $product->name }}</h1>
                    <div class="stars">@include('partials.stars', ['rating' => $product->rating])</div>
                </div>
                <div class="text-end">
                    <div class="price fs-3">{{ \App\Support\Money::vnd($product->price) }}</div>
                    @if($product->discount_percent > 0)
                        <div class="price-old">{{ \App\Support\Money::vnd($product->old_price) }}</div>
                    @endif
                </div>
            </div>

            <h6 class="text-muted mt-4">Mô tả:</h6>
            <p>{{ $product->description ?: 'Đang cập nhật mô tả.' }}</p>

            @if($product->ingredient_list)
                <h6 class="text-muted">Thành phần:</h6>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach($product->ingredient_list as $ing)<span class="ing-chip">{{ $ing }}</span>@endforeach
                </div>
            @endif

            <div class="mb-3">
                @if($product->is_available)
                    <span class="badge text-bg-success">Còn hàng ({{ $product->stock }})</span>
                @else
                    <span class="badge text-bg-secondary">Hết hàng</span>
                @endif
            </div>

            @if($product->is_available)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex align-items-center gap-3" data-loading>
                    @csrf
                    <div class="qty-pill">
                        <button type="button" data-step="-1">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ min(99, $product->stock) }}" readonly>
                        <button type="button" class="plus" data-step="1">+</button>
                    </div>
                    <button type="submit" class="btn btn-cafe flex-grow-1 py-2">Thêm vào giỏ hàng</button>
                </form>
            @endif
        </div>
    </div>

    @if($related->isNotEmpty())
        <h2 class="section-title">Món cùng danh mục</h2>
        <div class="row g-4">
            @foreach($related as $r)
                <div class="col-6 col-xl-3">@include('partials.product-card', ['product' => $r])</div>
            @endforeach
        </div>
    @endif
@endsection
