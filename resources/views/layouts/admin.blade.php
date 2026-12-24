<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') – Tami Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/cafe.css') }}" rel="stylesheet">
    @stack('head')
</head>

<body style="background:#f6f3ee">
    <div class="row g-0">
        <aside class="col-lg-2 admin-side p-3">
            <a href="{{ route('admin.dashboard') }}" class="brand mb-4">☕ Tami <small
                    class="fs-6 opacity-75">Admin</small></a>

            <a href="{{ route('admin.dashboard') }}"
                class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Tổng quan</a>
            <a href="{{ route('admin.orders.index') }}"
                class="admin-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">📦 Đơn hàng</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.categories.index') }}"
                    class="admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">🗂️ Danh mục</a>
                <a href="{{ route('admin.products.index') }}"
                    class="admin-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">🍔 Món ăn</a>
                <a href="{{ route('admin.users.index') }}"
                    class="admin-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👥 Người dùng</a>
            @endif
            <hr class="border-secondary">
            <a href="{{ route('home') }}" class="admin-link">🌐 Xem website</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf
                <button class="admin-link w-100 border-0 bg-transparent text-start">🚪 Đăng xuất</button>
            </form>
            <div class="small opacity-75 mt-3 px-2">{{ auth()->user()->name }}<br>Vai trò: {{ auth()->user()->role }}
            </div>
        </aside>

        <main class="col-lg-10 p-3 p-md-4">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    @include('partials.confirm-modal')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
