@php($p = $product)
<div class="food-card {{ $p->is_available ? '' : 'soldout' }}">
    <a href="{{ route('shop.show', $p) }}" class="food-img">
        @if($p->image_url)
            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
        @else
            <span class="emoji">{{ $p->category->icon ?? '🍽️' }}</span>
        @endif
    </a>
    @if($p->discount_percent > 0)
        <span class="sale-badge">-{{ $p->discount_percent }}%</span>
    @endif

    <div class="food-body">
        <a href="{{ route('shop.show', $p) }}" class="food-name">{{ $p->name }}</a>
        <div class="stars my-1">@include('partials.stars', ['rating' => $p->rating])</div>

        <div class="price-row">
            <span class="price">{{ \App\Support\Money::vnd($p->price) }}</span>
            @if($p->discount_percent > 0)<span class="price-old">{{ \App\Support\Money::vnd($p->old_price) }}</span>@endif
        </div>

        <div class="food-foot">
            @if($p->is_available)
                <form method="POST" action="{{ route('cart.add', $p) }}" class="d-flex justify-content-center align-items-center gap-2" data-loading>
                    @csrf
                    <div class="qty-pill">
                        <button type="button" data-step="-1">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ min(99, $p->stock) }}" readonly aria-label="Số lượng">
                        <button type="button" class="plus" data-step="1">+</button>
                    </div>
                    <button type="submit" class="btn btn-cafe btn-sm">Thêm</button>
                </form>
            @else
                <span class="badge text-bg-secondary">Hết hàng</span>
            @endif
        </div>
    </div>
</div>
