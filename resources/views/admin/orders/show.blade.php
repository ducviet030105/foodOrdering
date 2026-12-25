@extends('layouts.admin')

@section('title', 'Đơn ' . $order->code)

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h3 class="fw-bold mb-0">Đơn {{ $order->code }} <span class="badge text-bg-{{ $order->status_badge }} fs-6">{{ $order->status_label }}</span></h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light">← Danh sách</a>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="panel mb-3">
                <h5 class="fw-bold mb-3">Chi tiết món</h5>
                <table class="table mb-0">
                    <thead><tr><th>Món</th><th>Đơn giá</th><th>SL</th><th class="text-end">Thành tiền</th></tr></thead>
                    <tbody>
                    @foreach($order->items as $i)
                        <tr><td>{{ $i->product_name }}</td><td>{{ \App\Support\Money::vnd($i->price) }}</td><td>{{ $i->quantity }}</td><td class="text-end">{{ \App\Support\Money::vnd($i->subtotal) }}</td></tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end">Tạm tính</td><td class="text-end">{{ \App\Support\Money::vnd($order->subtotal) }}</td></tr>
                        <tr><td colspan="3" class="text-end">Phí giao hàng</td><td class="text-end">{{ \App\Support\Money::vnd($order->shipping_fee) }}</td></tr>
                        @if($order->discount > 0)<tr><td colspan="3" class="text-end">Giảm giá ({{ $order->coupon_code }})</td><td class="text-end">-{{ \App\Support\Money::vnd($order->discount) }}</td></tr>@endif
                        <tr class="fw-bold"><td colspan="3" class="text-end">Tổng</td><td class="text-end text-orange">{{ \App\Support\Money::vnd($order->total) }}</td></tr>
                    </tfoot>
                </table>
            </div>

            <div class="panel">
                <h5 class="fw-bold mb-3">Lịch sử đơn hàng của khách</h5>
                @forelse($history as $h)
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <a href="{{ route('admin.orders.show', $h) }}">{{ $h->code }}</a>
                        <span>{{ \App\Support\Money::vnd($h->total) }}</span>
                        <span class="badge text-bg-{{ $h->status_badge }}">{{ $h->status_label }}</span>
                    </div>
                @empty
                    <div class="text-muted">Đây là đơn đầu tiên của khách.</div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel mb-3">
                <h5 class="fw-bold mb-3">Khách hàng</h5>
                <p class="mb-1"><strong>{{ $order->receiver_name }}</strong></p>
                <p class="mb-1">📞 {{ $order->phone }}</p>
                <p class="mb-1">📍 {{ $order->address }}</p>
                @if($order->note)<p class="small text-muted">📝 {{ $order->note }}</p>@endif
                <hr>
                <p class="small mb-0">Tài khoản: {{ $order->user->name }} ({{ $order->user->email }})</p>
            </div>

            <div class="panel">
                <h5 class="fw-bold mb-3">Cập nhật trạng thái</h5>
                @forelse($order->nextStatuses() as $next)
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mb-2"
                          @if($next === \App\Models\Order::CANCELLED) data-confirm="Hủy đơn {{ $order->code }}? Tồn kho sẽ được hoàn lại." @endif>
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button class="btn w-100 {{ $next === \App\Models\Order::CANCELLED ? 'btn-outline-danger' : 'btn-cafe' }}">
                            → {{ \App\Models\Order::STATUSES[$next] }}
                        </button>
                    </form>
                @empty
                    <div class="text-muted">Đơn đã kết thúc, không thể đổi trạng thái.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
