@extends('layouts.app')

@section('title', 'Đăng ký – Café')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="panel p-4">
                <h3 class="fw-bold mb-1">Tạo tài khoản</h3>
                <p class="text-muted">Đăng ký để đặt món và theo dõi đơn hàng.</p>

                <form method="POST" action="{{ route('register') }}" data-loading>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Họ và tên *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="100">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Mật khẩu *</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nhập lại mật khẩu *</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-cafe w-100 py-2">Đăng ký</button>
                </form>

                <p class="text-center mt-3 mb-0">Đã có tài khoản? <a href="{{ route('login') }}" class="text-orange fw-semibold">Đăng nhập</a></p>
            </div>
        </div>
    </div>
@endsection
