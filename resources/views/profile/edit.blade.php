@extends('layouts.app')

@section('title', 'Thông tin cá nhân – Café')

@section('content')
    <h2 class="section-title">⚙️ Thông tin cá nhân</h2>

    <div class="row g-4">
        <div class="col-lg-6">
            <form method="POST" action="{{ route('profile.update') }}" class="panel" data-loading>
                @csrf @method('PUT')
                <h5 class="fw-bold mb-3">Hồ sơ</h5>
                <div class="mb-3">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại</label>
                    <input type="tel" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', auth()->user()->address) }}" maxlength="255">
                </div>
                <button class="btn btn-cafe">Lưu thay đổi</button>
            </form>
        </div>

        <div class="col-lg-6">
            <form method="POST" action="{{ route('profile.password') }}" class="panel" data-loading>
                @csrf @method('PUT')
                <h5 class="fw-bold mb-3">Đổi mật khẩu</h5>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu hiện tại</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mật khẩu mới</label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nhập lại mật khẩu mới</label>
                    <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                </div>
                <button class="btn btn-cafe">Đổi mật khẩu</button>
            </form>
        </div>
    </div>
@endsection
