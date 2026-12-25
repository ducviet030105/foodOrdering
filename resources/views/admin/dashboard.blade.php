@extends('layouts.admin')

@section('title', 'Tổng quan')

@section('content')
    <h3 class="fw-bold mb-4">📊 Tổng quan</h3>

    <div class="row g-3 mb-4">
        @foreach([
            ['👥', 'Người dùng', $stats['users']],
            ['🍔', 'Món ăn', $stats['products']],
            ['📦', 'Tổng đơn hàng', $stats['orders']],
            ['⏳', 'Đơn đang chờ', $stats['pending']],
            ['✅', 'Đơn hoàn thành', $stats['completed']],
            ['💰', 'Doanh thu', \App\Support\Money::vnd($stats['revenue'])],
        ] as [$ico, $label, $value])
            <div class="col-6 col-md-4 col-xl-2">
                <div class="stat-card">
                    <div class="ico mb-2">{{ $ico }}</div>
                    <div class="num">{{ $value }}</div>
                    <div class="text-muted small">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <div class="panel h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold mb-0">Doanh thu (đơn hoàn thành)</h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-cafe" id="btnDaily">14 ngày</button>
                        <button type="button" class="btn btn-outline-cafe" id="btnMonthly">6 tháng</button>
                    </div>
                </div>
                <canvas id="revenueChart" height="110"></canvas>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel h-100">
                <h5 class="fw-bold mb-3">🔥 Món bán chạy</h5>
                @forelse($topProducts as $t)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>{{ $t->product_name }}</span><span class="badge text-bg-warning">{{ $t->sold }} phần</span>
                    </div>
                @empty
                    <div class="text-muted">Chưa có dữ liệu bán hàng.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="d-flex justify-content-between mb-2">
            <h5 class="fw-bold mb-0">Đơn hàng mới nhất</h5>
            <a href="{{ route('admin.orders.index') }}" class="text-orange">Xem tất cả →</a>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Mã</th><th>Khách hàng</th><th>Tổng</th><th>Trạng thái</th><th>Ngày</th><th></th></tr></thead>
                <tbody>
                @forelse($latestOrders as $o)
                    <tr>
                        <td class="fw-medium">{{ $o->code }}</td>
                        <td>{{ $o->receiver_name }}</td>
                        <td>{{ \App\Support\Money::vnd($o->total) }}</td>
                        <td><span class="badge text-bg-{{ $o->status_badge }}">{{ $o->status_label }}</span></td>
                        <td>{{ $o->created_at->format('d/m H:i') }}</td>
                        <td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-cafe">Xem</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Chưa có đơn hàng.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const daily = @json($daily);
        const monthly = @json($monthly);
        const ctx = document.getElementById('revenueChart');
        const fmt = (v) => new Intl.NumberFormat('vi-VN').format(v) + '₫';
        const chart = new Chart(ctx, {
            type: 'bar',
            data: { labels: daily.map(d => d.label), datasets: [{ label: 'Doanh thu', data: daily.map(d => d.value), backgroundColor: '#ff9800', borderRadius: 8 }] },
            options: { plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => fmt(c.parsed.y) } } },
                       scales: { y: { beginAtZero: true, ticks: { callback: (v) => new Intl.NumberFormat('vi-VN').format(v) } } } }
        });
        function show(data, on, off) {
            chart.data.labels = data.map(d => d.label);
            chart.data.datasets[0].data = data.map(d => d.value);
            chart.update();
            on.className = 'btn btn-cafe'; off.className = 'btn btn-outline-cafe';
        }
        const bd = document.getElementById('btnDaily'), bm = document.getElementById('btnMonthly');
        bd.onclick = () => show(daily, bd, bm);
        bm.onclick = () => show(monthly, bm, bd);
    </script>
@endpush
