@extends('layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
    <h3 class="fw-bold mb-3">📦 Quản lý đơn hàng</h3>

    <form method="GET" class="panel mb-3">
        <div class="row g-2">
            <div class="col-md-6"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo mã đơn, tên người nhận, SĐT..."></div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Mọi trạng thái</option>
                    @foreach(\App\Models\Order::STATUSES as $k => $label)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-cafe w-100">Lọc</button></div>
        </div>
    </form>

    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Mã</th><th>Người nhận</th><th>SĐT</th><th>Tổng</th><th>Trạng thái</th><th>Ngày</th><th></th></tr></thead>
                <tbody>
                @forelse($orders as $o)
                    <tr>
                        <td class="fw-medium">{{ $o->code }}</td>
                        <td>{{ $o->receiver_name }}</td>
                        <td>{{ $o->phone }}</td>
                        <td>{{ \App\Support\Money::vnd($o->total) }}</td>
                        <td><span class="badge text-bg-{{ $o->status_badge }}">{{ $o->status_label }}</span></td>
                        <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-cafe">Chi tiết</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không có đơn hàng.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
