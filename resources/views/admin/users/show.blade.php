@extends('layouts.admin')

@section('title', $user->name)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">{{ $user->name }}</h3>
        <div>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-cafe">Sửa</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">← Danh sách</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="panel">
                <dl class="row mb-0">
                    <dt class="col-5">Email</dt><dd class="col-7">{{ $user->email }}</dd>
                    <dt class="col-5">Điện thoại</dt><dd class="col-7">{{ $user->phone ?: '—' }}</dd>
                    <dt class="col-5">Địa chỉ</dt><dd class="col-7">{{ $user->address ?: '—' }}</dd>
                    <dt class="col-5">Vai trò</dt><dd class="col-7">{{ $user->role }}</dd>
                    <dt class="col-5">Trạng thái</dt><dd class="col-7">{{ $user->is_active ? 'Hoạt động' : 'Đã khóa' }}</dd>
                    <dt class="col-5">Tham gia</dt><dd class="col-7">{{ $user->created_at->format('d/m/Y') }}</dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="panel">
                <h5 class="fw-bold mb-3">Đơn hàng gần đây</h5>
                @forelse($orders as $o)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <a href="{{ route('admin.orders.show', $o) }}">{{ $o->code }}</a>
                        <span>{{ \App\Support\Money::vnd($o->total) }}</span>
                        <span class="badge text-bg-{{ $o->status_badge }}">{{ $o->status_label }}</span>
                    </div>
                @empty
                    <div class="text-muted">Chưa có đơn hàng.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
