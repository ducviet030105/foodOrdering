@extends('layouts.admin')

@php($editing = $category->exists)
@section('title', $editing ? 'Sửa danh mục' : 'Thêm danh mục')

@section('content')
    <h3 class="fw-bold mb-3">{{ $editing ? 'Sửa danh mục' : 'Thêm danh mục' }}</h3>

    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="panel" style="max-width:560px" data-loading>
        @csrf
        @if($editing) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Tên danh mục *</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" maxlength="100" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Icon (emoji)</label>
            <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" class="form-control @error('icon') is-invalid @enderror" maxlength="16" placeholder="🍔">
            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-cafe">Lưu</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">Hủy</a>
    </form>
@endsection
