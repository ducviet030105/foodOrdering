@extends('layouts.admin')

@section('title', $product->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">{{ $product->name }}</h3>
        <div>
            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-cafe">Sửa</a>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light">← Danh sách</a>
        </div>
    </div>

    <div class="panel">
        <div class="row g-4">
            <div class="col-md-4">
                @if($product->image_url)<img src="{{ $product->image_url }}" class="img-fluid rounded-4" alt="">@else<div class="detail-emoji" style="font-size:5rem">{{ $product->category->icon ?? '🍽️' }}</div>@endif
            </div>
            <div class="col-md-8">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Danh mục</dt><dd class="col-sm-8">{{ $product->category->name }}</dd>
                    <dt class="col-sm-4">Giá bán</dt><dd class="col-sm-8">{{ \App\Support\Money::vnd($product->price) }} @if($product->old_price)<span class="price-old">{{ \App\Support\Money::vnd($product->old_price) }}</span>@endif</dd>
                    <dt class="col-sm-4">Tồn kho</dt><dd class="col-sm-8">{{ $product->stock }}</dd>
                    <dt class="col-sm-4">Đã bán (mọi đơn)</dt><dd class="col-sm-8">{{ $product->sold ?? 0 }}</dd>
                    <dt class="col-sm-4">Trạng thái</dt><dd class="col-sm-8">{{ $product->is_active ? ($product->stock > 0 ? 'Còn hàng' : 'Hết hàng') : 'Đang ẩn' }}</dd>
                    <dt class="col-sm-4">Thành phần</dt><dd class="col-sm-8">{{ $product->ingredients ?: '—' }}</dd>
                    <dt class="col-sm-4">Mô tả</dt><dd class="col-sm-8">{{ $product->description ?: '—' }}</dd>
                </dl>
            </div>
        </div>
    </div>
@endsection
