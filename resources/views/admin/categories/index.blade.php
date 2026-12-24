@extends('layouts.admin')

@section('title', 'Danh mục')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h3 class="fw-bold mb-0">🗂️ Danh mục món ăn</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-cafe">+ Thêm danh mục</a>
    </div>

    <form method="GET" class="panel mb-3">
        <div class="input-group">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên danh mục...">
            <button class="btn btn-cafe">Tìm</button>
        </div>
    </form>

    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Icon</th><th>Tên</th><th>Slug</th><th>Số món</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        <td class="fs-4">{{ $c->icon }}</td>
                        <td class="fw-medium">{{ $c->name }}</td>
                        <td class="text-muted">{{ $c->slug }}</td>
                        <td>{{ $c->products_count }}</td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-cafe">Sửa</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm="Xóa danh mục &quot;{{ $c->name }}&quot;?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Không có danh mục.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
