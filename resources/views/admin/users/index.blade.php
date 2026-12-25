@extends('layouts.admin')

@section('title', 'Người dùng')

@section('content')
    <h3 class="fw-bold mb-3">👥 Người dùng</h3>

    <form method="GET" class="panel mb-3">
        <div class="row g-2">
            <div class="col-md-6"><input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên hoặc email..."></div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">Mọi vai trò</option>
                    @foreach(\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected(request('role') === $r)>{{ $r }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-cafe w-100">Lọc</button></div>
        </div>
    </form>

    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Tên</th><th>Email</th><th>Vai trò</th><th>Đơn</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                @foreach($users as $u)
                    <tr>
                        <td class="fw-medium">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge text-bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'staff' ? 'info' : 'secondary') }}">{{ $u->role }}</span></td>
                        <td>{{ $u->orders_count }}</td>
                        <td>{!! $u->is_active ? '<span class="badge text-bg-success">Hoạt động</span>' : '<span class="badge text-bg-dark">Đã khóa</span>' !!}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.show', $u) }}" class="btn btn-sm btn-light">Xem</a>
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-cafe">Sửa</a>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline"
                                      data-confirm="{{ $u->is_active ? 'Khóa' : 'Mở khóa' }} tài khoản {{ $u->email }}?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">{{ $u->is_active ? 'Khóa' : 'Mở khóa' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
