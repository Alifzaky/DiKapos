{{-- resources/views/admin/laporan/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan & Analitik')

@section('content')
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label class="form-label form-label-sm">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ $tanggalDari }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label form-label-sm">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ $tanggalSampai }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-primary">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    {{-- Grafik pendapatan --}}
    <div class="col-12 col-lg-8">
        <div class="card p-3">
            <h6 class="fw-semibold mb-3"><i class="bi bi-graph-up me-2 text-success"></i>Grafik Pendapatan Harian</h6>
            @if($pendapatanHarian->count())
            <canvas id="chartPendapatan" height="80"></canvas>
            @else
            <div class="text-center text-muted py-5">Tidak ada data pada periode ini</div>
            @endif
        </div>
    </div>

    {{-- Ringkasan periode --}}
    <div class="col-12 col-lg-4">
        <div class="card p-3">
            <h6 class="fw-semibold mb-3"><i class="bi bi-clipboard-data me-2 text-primary"></i>Ringkasan</h6>
            <div class="border-bottom pb-2 mb-2">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="fw-bold fs-5 text-success">
                    Rp {{ number_format($pendapatanHarian->sum('total'), 0, ',', '.') }}
                </div>
            </div>
            <div class="border-bottom pb-2 mb-2">
                <div class="text-muted small">Rata-rata per Hari</div>
                <div class="fw-bold">
                    Rp {{ number_format($pendapatanHarian->count() ? $pendapatanHarian->avg('total') : 0, 0, ',', '.') }}
                </div>
            </div>
            <div>
                <div class="text-muted small">Hari Aktif</div>
                <div class="fw-bold">{{ $pendapatanHarian->count() }} hari</div>
            </div>
        </div>
    </div>
</div>

{{-- Menu paling laris --}}
<div class="card mt-3">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-trophy me-2 text-warning"></i>10 Menu Paling Laris</h6>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Rank</th><th>Menu</th><th>Kategori</th><th>Total Terjual</th><th>Total Pendapatan</th><th>Grafik</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menuLaris as $i => $item)
                    @php $maxQty = $menuLaris->first()->total_qty ?? 1; @endphp
                    <tr>
                        <td>
                            @if($i === 0)<span class="badge bg-warning text-dark">🥇 1</span>
                            @elseif($i === 1)<span class="badge bg-secondary">🥈 2</span>
                            @elseif($i === 2)<span class="badge bg-danger" style="background:#cd7f32!important">🥉 3</span>
                            @else<span class="text-muted">{{ $i+1 }}</span>
                            @endif
                        </td>
                        <td class="fw-medium">{{ $item->menu->nama_menu }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->menu->category->name }}</span></td>
                        <td><strong>{{ number_format($item->total_qty, 0, ',', '.') }}</strong> porsi</td>
                        <td>Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                        <td style="min-width:120px">
                            <div style="background:#eee;height:8px;border-radius:4px">
                                <div style="background:#e85d04;height:8px;border-radius:4px;width:{{ ($item->total_qty / $maxQty) * 100 }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
@if($pendapatanHarian->count())
<script>
new Chart(document.getElementById('chartPendapatan'), {
    type: 'line',
    data: {
        labels: {!! json_encode($pendapatanHarian->pluck('tanggal')->map(fn($d) => \Carbon\Carbon::parse($d)->locale('id')->isoFormat('D MMM'))) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($pendapatanHarian->pluck('total')) !!},
            fill: true,
            backgroundColor: 'rgba(232,93,4,.1)',
            borderColor: '#e85d04',
            borderWidth: 2,
            pointRadius: 4,
            pointBackgroundColor: '#e85d04',
            tension: .4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'k' } }
        }
    }
});
</script>
@endif
@endpush
