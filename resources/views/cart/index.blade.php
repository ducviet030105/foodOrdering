@extends('layouts.app')

@section('title', 'Giỏ hàng – Tami')

@section('content')
    <h2 class="section-title">🛒 Giỏ hàng của bạn</h2>

    @if ($items->isEmpty())
        <div class="panel text-center py-5">
            <div style="font-size:4rem">🛒</div>
            <p class="text-muted">Giỏ hàng đang trống.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-cafe">Xem thực đơn</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="panel">
                    @foreach ($items as $line)
                        @php($p = $line['product'])
                        <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            @if ($p->image_url)
                                <img src="{{ $p->image_url }}" class="thumb" alt="">
                            @else
                                <div class="thumb">{{ $p->category->icon ?? '🍽️' }}</div>
                            @endif
                            <div class="flex-grow-1">
                                <a href="{{ route('shop.show', $p) }}" class="fw-medium">{{ $p->name }}</a>
                                <div class="small text-muted">{{ \App\Support\Money::vnd($p->price) }} / phần</div>
                                @unless ($p->is_available)
                                    <div class="small text-danger">Món này đã hết hàng, hãy xóa khỏi giỏ.</div>
                                @endunless
                                @if ($p->is_available && $line['quantity'] > $p->stock)
                                    <div class="small text-danger">Chỉ còn {{ $p->stock }} phần.</div>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('cart.update', $p) }}"
                                class="d-flex align-items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $line['quantity'] }}" min="0"
                                    max="{{ min(99, max(1, $p->stock)) }}" class="form-control form-control-sm"
                                    style="width:72px">
                                <button class="btn btn-sm btn-outline-cafe">Cập nhật</button>
                            </form>

                            <div class="fw-bold text-orange text-end" style="min-width:90px">
                                {{ \App\Support\Money::vnd($line['subtotal']) }}</div>

                            <form method="POST" action="{{ route('cart.remove', $p) }}"
                                data-confirm="Xóa &quot;{{ $p->name }}&quot; khỏi giỏ hàng?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light" title="Xóa">🗑️</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel">
                    <h5 class="fw-bold mb-3">Tóm tắt đơn hàng</h5>

                    @if ($coupon)
                        <form method="POST" action="{{ route('cart.coupon.remove') }}"
                            class="d-flex justify-content-between align-items-center mb-3">
                            @csrf @method('DELETE')
                            <span class="badge text-bg-success">Mã {{ $coupon->code }}
                                (-{{ $coupon->discount_percent }}%)</span>
                            <button class="btn btn-sm btn-link text-danger">Bỏ mã</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('cart.coupon') }}" class="input-group mb-3">
                            @csrf
                            <input type="text" name="code" class="form-control" placeholder="Mã giảm giá"
                                maxlength="30" required>
                            <button class="btn btn-outline-cafe">Áp dụng</button>
                        </form>
                    @endif

                    <div class="d-flex justify-content-between mb-2"><span>Tạm
                            tính</span><span>{{ \App\Support\Money::vnd($subtotal) }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span>Phí giao
                            hàng</span><span>{{ $shipping === 0 ? 'Miễn phí' : \App\Support\Money::vnd($shipping) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success"><span>Giảm
                                giá</span><span>-{{ \App\Support\Money::vnd($discount) }}</span></div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3"><span>Tổng cộng</span><span
                            class="text-orange">{{ \App\Support\Money::vnd($total) }}</span></div>

                    @auth
                        <a href="{{ route('checkout.show') }}" class="btn btn-cafe w-100 py-2">Tiến hành đặt hàng</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-cafe w-100 py-2">Đăng nhập để đặt hàng</a>
                    @endauth
                </div>
            </div>
        </div>
    @endif
@endsection
