@extends('layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
    <h3 class="fw-bold mb-3">Sửa người dùng</h3>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="panel" style="max-width:640px" data-loading>
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Họ tên *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required maxlength="100">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label class="form-label">Điện thoại</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-7">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}" class="form-control" maxlength="255">
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Vai trò *</label>
                <select name="role" class="form-select @error('role') is-invalid @enderror">
                    @foreach(\App\Models\User::ROLES as $r)<option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $r }}</option>@endforeach
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" @checked(old('is_active', $user->is_active))>
                    <label for="is_active" class="form-check-label">Tài khoản hoạt động</label>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-cafe">Lưu</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Hủy</a>
    </form>
@endsection
