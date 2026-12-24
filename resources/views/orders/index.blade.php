@extends('layouts.app')

@section('title', 'Đơn hàng của tôi – Tami')

@section('content')
    <h2 class="section-title">📦 Đơn hàng của tôi</h2>

    <div class="panel">
        @if ($orders->isEmpty())
            <div class="text-center text-muted py-4">Bạn chưa có đơn hàng nào. <a href="{{ route('shop.index') }}"
                    class="text-orange">Đặt món ngay</a></div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Số món</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $o)
                            <tr>
                                <td class="fw-medium">{{ $o->code }}</td>
                                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $o->items_count }}</td>
                                <td class="text-orange fw-semibold">{{ \App\Support\Money::vnd($o->total) }}</td>
                                <td><span class="badge text-bg-{{ $o->status_badge }}">{{ $o->status_label }}</span></td>
                                <td class="text-end"><a href="{{ route('orders.show', $o) }}"
                                        class="btn btn-sm btn-outline-cafe">Chi tiết</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
