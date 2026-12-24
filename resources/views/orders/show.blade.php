@extends('layouts.app')

@section('title', 'Đơn ' . $order->code . ' – Tami')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="section-title mb-0">Đơn hàng {{ $order->code }}</h2>
        <span class="badge text-bg-{{ $order->status_badge }} fs-6">{{ $order->status_label }}</span>
    </div>

    {{-- Thanh theo dõi trạng thái --}}
    @if ($order->status !== \App\Models\Order::CANCELLED)
        @php($steps = ['pending', 'confirmed', 'preparing', 'delivering', 'completed'])
        @php($idx = array_search($order->status, $steps))
        <div class="panel mb-4">
            <div class="d-flex justify-content-between text-center small">
                @foreach ($steps as $i => $s)
                    <div class="flex-fill {{ $i <= $idx ? 'text-orange fw-semibold' : 'text-muted' }}">
                        <div style="font-size:1.4rem">{{ $i <= $idx ? '🟠' : '⚪' }}</div>
                        {{ \App\Models\Order::STATUSES[$s] }}
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="panel">
                <h5 class="fw-bold mb-3">Món đã đặt</h5>
                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>{{ $item->product_name }} <span class="text-muted">× {{ $item->quantity }}</span>
                            <div class="small text-muted">{{ \App\Support\Money::vnd($item->price) }} / phần</div>
                        </div>
                        <div class="fw-semibold">{{ \App\Support\Money::vnd($item->subtotal) }}</div>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between small mb-1"><span>Tạm
                        tính</span><span>{{ \App\Support\Money::vnd($order->subtotal) }}</span></div>
                <div class="d-flex justify-content-between small mb-1"><span>Phí giao
                        hàng</span><span>{{ \App\Support\Money::vnd($order->shipping_fee) }}</span></div>
                @if ($order->discount > 0)
                    <div class="d-flex justify-content-between small mb-1 text-success"><span>Giảm giá
                            {{ $order->coupon_code }}</span><span>-{{ \App\Support\Money::vnd($order->discount) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between fw-bold fs-5 mt-2"><span>Tổng cộng</span><span
                        class="text-orange">{{ \App\Support\Money::vnd($order->total) }}</span></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="panel">
                <h5 class="fw-bold mb-3">Thông tin nhận hàng</h5>
                <p class="mb-1"><strong>{{ $order->receiver_name }}</strong> – {{ $order->phone }}</p>
                <p class="mb-1">{{ $order->address }}</p>
                @if ($order->note)
                    <p class="text-muted small mb-1">Ghi chú: {{ $order->note }}</p>
                @endif
                <p class="small text-muted mb-3">Thanh toán: Khi nhận hàng (COD) • Đặt lúc
                    {{ $order->created_at->format('d/m/Y H:i') }}</p>

                @if ($order->canBeCancelledByCustomer())
                    <form method="POST" action="{{ route('orders.cancel', $order) }}"
                        data-confirm="Bạn chắc chắn muốn hủy đơn {{ $order->code }}?">
                        @csrf
                        <button class="btn btn-outline-danger w-100">Hủy đơn hàng</button>
                    </form>
                @endif
            </div>
            <a href="{{ route('orders.index') }}" class="btn btn-link mt-2">← Quay lại danh sách</a>
        </div>
    </div>
@endsection
