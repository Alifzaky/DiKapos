{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Pendapatan Hari Ini</div>
                    <div class="fw-bold fs-5 mt-1">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</div>
                </div>
                <div class="rounded-circle bg-warning bg-opacity-15 p-2">
                    <i class="bi bi-currency-dollar text-warning fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3" style="border-left:4px solid #3b82f6">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Transaksi Hari Ini</div>
                    <div class="fw-bold fs-5 mt-1">{{ $stats['transaksi_hari_ini'] }}</div>
                </div>
                <div class="rounded-circle bg-primary bg-opacity-15 p-2">
                    <i class="bi bi-receipt text-primary fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3" style="border-left:4px solid #10b981">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Total Menu Aktif</div>
                    <div class="fw-bold fs-5 mt-1">{{ $stats['total_menu'] }}</div>
                </div>
                <div class="rounded-circle bg-success bg-opacity-15 p-2">
                    <i class="bi bi-journal-richtext text-success fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3" style="border-left:4px solid #ef4444">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">Stok Menipis</div>
                    <div class="fw-bold fs-5 mt-1">{{ $stats['stok_menipis'] }} item</div>
                </div>
                <div class="rounded-circle bg-danger bg-opacity-15 p-2">
                    <i class="bi bi-exclamation-triangle text-danger fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-3">
            <h6 class="fw-semibold mb-3"><i class="bi bi-bar-chart me-2 text-primary"></i>Pendapatan 7 Hari Terakhir</h6>
            <canvas id="revenueChart" height="80"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3">
            <h6 class="fw-semibold mb-3"><i class="bi bi-fire me-2 text-danger"></i>Menu Paling Laris (7 Hari)</h6>
            @foreach($menuLaris as $i => $item)
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-{{ $i === 0 ? 'warning text-dark' : ($i === 1 ? 'secondary' : 'light text-dark') }}" style="width:24px">{{ $i+1 }}</span>
                <div class="flex-grow-1">
                    <div class="small fw-medium">{{ $item->menu->nama_menu }}</div>
                    <div style="background:#eee;height:4px;border-radius:2px">
                        <div style="background:#e85d04;height:4px;border-radius:2px;width:{{ min(100, ($item->total_qty / ($menuLaris->first()->total_qty ?? 1)) * 100) }}%"></div>
                    </div>
                </div>
                <span class="small text-muted">{{ $item->total_qty }}x</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0"><i class="bi bi-clock me-2 text-primary"></i>Transaksi Terbaru</h6>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th><th>Kasir</th><th>Total</th><th>Metode</th><th>Status</th><th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                    <tr>
                        <td><code>{{ $trx->kode_transaksi }}</code></td>
                        <td>{{ $trx->user->name }}</td>
                        <td>{{ $trx->total_format }}</td>
                        <td><span class="badge bg-secondary">{{ strtoupper($trx->metode_bayar) }}</span></td>
                        <td><span class="badge bg-{{ $trx->status_badge }}">{{ ucfirst($trx->status) }}</span></td>
                        <td class="text-muted small">{{ $trx->tanggal_transaksi->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi hari ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($values) !!},
            backgroundColor: 'rgba(232,93,4,.7)',
            borderColor: '#e85d04',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'k' }
            }
        }
    }
});
</script>
@endpush
