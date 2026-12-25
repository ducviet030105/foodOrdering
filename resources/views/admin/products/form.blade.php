@extends('layouts.admin')

@php($editing = $product->exists)
@section('title', $editing ? 'Sửa món ăn' : 'Thêm món ăn')

@section('content')
    <h3 class="fw-bold mb-3">{{ $editing ? 'Sửa món ăn' : 'Thêm món ăn' }}</h3>

    <form method="POST" enctype="multipart/form-data" class="panel" data-loading
          action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if($editing) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Tên món *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="150" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Danh mục *</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Chọn --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Giá bán (₫) *</label>
                <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Giá gốc (nếu giảm giá)</label>
                <input type="number" name="old_price" min="0" value="{{ old('old_price', $product->old_price) }}" class="form-control @error('old_price') is-invalid @enderror">
                @error('old_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Tồn kho *</label>
                <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="form-control @error('stock') is-invalid @enderror" required>
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Đánh giá (0–5)</label>
                <input type="number" step="0.1" min="0" max="5" name="rating" value="{{ old('rating', $product->rating) }}" class="form-control @error('rating') is-invalid @enderror">
                @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" rows="3" maxlength="2000" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Thành phần (ngăn cách bằng dấu phẩy)</label>
                <input type="text" name="ingredients" value="{{ old('ingredients', $product->ingredients) }}" class="form-control" maxlength="255" placeholder="Cà chua, Xà lách, Phô mai">
            </div>

            <div class="col-md-6">
                <label class="form-label">Hình ảnh (jpg, png, webp – tối đa 2MB)</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($editing && $product->image_url)<img src="{{ $product->image_url }}" class="thumb mt-2" style="width:96px;height:96px" alt="">@endif
            </div>
            <div class="col-md-6 d-flex align-items-center gap-4">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" @checked(old('is_active', $product->is_active ?? true))>
                    <label for="is_active" class="form-check-label">Đang bán</label>
                </div>
                <div class="form-check">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input" @checked(old('is_featured', $product->is_featured))>
                    <label for="is_featured" class="form-check-label">Món nổi bật</label>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-cafe">Lưu món</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-light">Hủy</a>
        </div>
    </form>
@endsection
