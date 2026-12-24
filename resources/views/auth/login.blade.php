@extends('layouts.app')

@section('title', 'Đăng nhập – Café')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="panel p-4">
                <h3 class="fw-bold mb-1">Đăng nhập</h3>
                <p class="text-muted">Chào mừng bạn quay lại Café 👋</p>

                <form method="POST" action="{{ route('login') }}" data-loading>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ghi nhớ đăng nhập</label>
                    </div>
                    <button type="submit" class="btn btn-cafe w-100 py-2">Đăng nhập</button>
                </form>

                <p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="{{ route('register') }}" class="text-orange fw-semibold">Đăng ký</a></p>
            </div>
        </div>
    </div>
@endsection
