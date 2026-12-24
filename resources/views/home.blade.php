@extends('layouts.app')

@section('title', 'Café – Trang chủ')

@section('content')
    {{-- Banner --}}
    <div class="hero mb-4">
        <div class="row">
            <div class="col-md-8">
                <span class="badge bg-white text-dark mb-2">🔥 Ưu đãi hôm nay</span>
                <h1 class="display-6">Món ngon nóng hổi,<br>giao đến tận cửa nhà bạn</h1>
                <p class="mb-3 opacity-90">Dùng mã <strong>CAFE10</strong> giảm 10% cho đơn từ 100.000₫ • Miễn phí giao hàng từ {{ \App\Support\Money::vnd(\App\Services\CartService::FREE_SHIPPING_FROM) }}</p>
                <a href="{{ route('shop.index') }}" class="btn btn-light fw-semibold rounded-3 me-2">Đặt món ngay</a>
                <a href="#spin" class="btn btn-outline-light fw-semibold rounded-3">🎡 Không biết ăn gì?</a>
            </div>
        </div>
        <span class="big-emoji">🍔</span>
    </div>

    {{-- Danh mục --}}
    <h2 class="section-title">Danh mục món ăn</h2>
    <div class="row g-3 mb-4">
        @forelse($categories as $cat)
            <div class="col-4 col-md-3 col-xl-2">
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cat-tile">
                    <div class="ico">{{ $cat->icon ?: '🍴' }}</div>
                    <div class="fw-medium small mt-1">{{ $cat->name }}</div>
                    <div class="text-muted" style="font-size:.7rem">{{ $cat->products_count }} món</div>
                </a>
            </div>
        @empty
            <div class="col-12 text-muted">Chưa có danh mục nào.</div>
        @endforelse
    </div>

    {{-- Vòng quay --}}
    <section id="spin" class="spin-card mb-5" data-url="{{ route('spin.items') }}">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <div class="wheel-wrap">
                    <div class="wheel-pointer"></div>
                    <canvas aria-label="Vòng quay món ăn"></canvas>
                    <div class="wheel-center">🍴</div>
                </div>
            </div>
            <div class="col-lg-7">
                <h2 class="fw-bold">🎡 Vòng quay chọn món</h2>
                <p class="text-muted">Phân vân không biết ăn gì? Nhấn quay để Café chọn giúp bạn một món ngẫu nhiên (chỉ gồm các món còn hàng).</p>
                <div class="row g-2 align-items-end mb-3">
                    <div class="col-sm-7">
                        <label class="form-label small text-muted mb-1">Giới hạn theo danh mục (tùy chọn)</label>
                        <select id="spinCategory" class="form-select">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->icon }} {{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-5">
                        <button id="spinBtn" class="btn btn-cafe w-100 py-2 fs-5" disabled>🎲 QUAY!</button>
                    </div>
                </div>
                <div id="spinResult"></div>
            </div>
        </div>
    </section>

    @foreach([
        ['⭐ Món nổi bật', $featured],
        ['🔥 Món bán chạy', $bestSellers],
        ['🆕 Món mới', $newest],
        ['🏷️ Khuyến mãi', $deals],
    ] as [$title, $list])
        @if($list->isNotEmpty())
            <h2 class="section-title">{{ $title }}</h2>
            <div class="row g-4 mb-4">
                @foreach($list as $product)
                    <div class="col-6 col-lg-4 col-xl-3">@include('partials.product-card', ['product' => $product])</div>
                @endforeach
            </div>
        @endif
    @endforeach
@endsection
