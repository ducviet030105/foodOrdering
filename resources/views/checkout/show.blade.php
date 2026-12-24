@extends('layouts.app')

@section('title', 'Đặt hàng – Tami')

@section('content')
    <h2 class="section-title">📦 Thông tin giao hàng</h2>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}" class="panel" data-loading>
                @csrf
                <input type="hidden" name="checkout_token" value="{{ session('checkout_token') }}">

                <div class="mb-3">
                    <label class="form-label">Tên người nhận *</label>
                    <input type="text" name="receiver_name"
                        class="form-control @error('receiver_name') is-invalid @enderror"
                        value="{{ old('receiver_name', $user->name) }}" maxlength="100" required>
                    @error('receiver_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Số điện thoại *</label>
                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $user->phone) }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Địa chỉ giao hàng *</label>
                    <input type="text" name="address" class="form-control @error('address') is-invalid @enderror"
                        value="{{ old('address', $user->address) }}" maxlength="255" required>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="note" rows="3" maxlength="500" class="form-control @error('note') is-invalid @enderror"
                        placeholder="VD: ít cay, giao giờ hành chính...">{{ old('note') }}</textarea>
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-warning rounded-4 py-2 small">💵 Phương thức thanh toán: <strong>Thanh toán khi nhận
                        hàng (COD)</strong></div>

                <button type="submit" class="btn btn-cafe w-100 py-2 fs-5">Xác nhận đặt hàng</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="panel">
                <h5 class="fw-bold mb-3">Đơn hàng của bạn</h5>
                @foreach ($items as $line)
                    <div class="d-flex justify-content-between small mb-2">
                        <span>{{ $line['product']->name }} × {{ $line['quantity'] }}</span>
                        <span>{{ \App\Support\Money::vnd($line['subtotal']) }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between small mb-1"><span>Tạm
                        tính</span><span>{{ \App\Support\Money::vnd($subtotal) }}</span></div>
                <div class="d-flex justify-content-between small mb-1"><span>Phí giao
                        hàng</span><span>{{ $shipping === 0 ? 'Miễn phí' : \App\Support\Money::vnd($shipping) }}</span>
                </div>
                @if ($discount > 0)
                    <div class="d-flex justify-content-between small mb-1 text-success"><span>Giảm giá
                            ({{ $coupon->code }})</span><span>-{{ \App\Support\Money::vnd($discount) }}</span></div>
                @endif
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5"><span>Tổng</span><span
                        class="text-orange">{{ \App\Support\Money::vnd($total) }}</span></div>
            </div>
        </div>
    </div>
@endsection
