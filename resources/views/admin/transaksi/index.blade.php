{{-- resources/views/admin/transaksi/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Data Transaksi')
@section('page-title', 'Data Transaksi')

@section('content')
{{-- Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card p-3 stat-card">
            <div class="small text-muted">Total Pendapatan (Filter)</div>
            <div class="fw-bold fs-5">Rp {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #3b82f6">
            <div class="small text-muted">Jumlah Transaksi</div>
            <div class="fw-bold fs-5">{{ $ringkasan['total_transaksi'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #10b981">
            <div class="small text-muted">Rata-rata per Transaksi</div>
            <div class="fw-bold fs-5">Rp {{ number_format($ringkasan['rata_rata'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-2">
                <label class="form-label form-label-sm mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" class="form-control form-control-sm" value="{{ request('tanggal_dari') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label form-label-sm mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" class="form-control form-control-sm" value="{{ request('tanggal_sampai') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label form-label-sm mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="selesai"  {{ request('status') == 'selesai'  ? 'selected' : '' }}>Selesai</option>
                    <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="batal"    {{ request('status') == 'batal'    ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label form-label-sm mb-1">Metode Bayar</label>
                <select name="metode_bayar" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="tunai"    {{ request('metode_bayar') == 'tunai'    ? 'selected' : '' }}>Tunai</option>
                    <option value="transfer" {{ request('metode_bayar') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="qris"     {{ request('metode_bayar') == 'qris'     ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label form-label-sm mb-1">Kasir</label>
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Semua Kasir</option>
                    @foreach($kasirs as $kasir)
                    <option value="{{ $kasir->id }}" {{ request('user_id') == $kasir->id ? 'selected' : '' }}>
                        {{ $kasir->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode..." value="{{ request('search') }}">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
                <button class="btn btn-sm btn-primary">
                    <i class="bi bi-funnel me-1"></i>Terapkan Filter
                </button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x me-1"></i>Reset
                </a>
                <div class="vr d-none d-md-block mx-1"></div>
                <span class="text-muted small d-none d-md-inline">Cepat:</span>
                @php
                    $baseParams = collect(request()->except(['hari_ini','minggu_ini','bulan_ini','tanggal_dari','tanggal_sampai','page']))->toArray();
                @endphp
                <a href="{{ route('admin.transaksi.index', array_merge($baseParams, ['hari_ini' => 1])) }}"
                   class="btn btn-sm {{ ($activeFilter ?? null) === 'hari_ini' ? 'btn-info text-white' : 'btn-outline-info' }}">
                    <i class="bi bi-calendar-day me-1"></i>Hari Ini
                </a>
                <a href="{{ route('admin.transaksi.index', array_merge($baseParams, ['minggu_ini' => 1])) }}"
                   class="btn btn-sm {{ ($activeFilter ?? null) === 'minggu_ini' ? 'btn-info text-white' : 'btn-outline-info' }}">
                    <i class="bi bi-calendar-week me-1"></i>Minggu Ini
                </a>
                <a href="{{ route('admin.transaksi.index', array_merge($baseParams, ['bulan_ini' => 1])) }}"
                   class="btn btn-sm {{ ($activeFilter ?? null) === 'bulan_ini' ? 'btn-info text-white' : 'btn-outline-info' }}">
                    <i class="bi bi-calendar-month me-1"></i>Bulan Ini
                </a>
            </div>
        </form>
    </div>
</div>

@if($activeFilter ?? null)
<div class="alert alert-info py-2 px-3 d-flex align-items-center gap-2 mb-3">
    <i class="bi bi-funnel-fill"></i>
    <span class="small">
        Menampilkan transaksi
        <strong>{{ $activeFilter === 'hari_ini' ? 'hari ini' : ($activeFilter === 'minggu_ini' ? 'minggu ini' : 'bulan ini') }}</strong>.
    </span>
    <a href="{{ route('admin.transaksi.index') }}" class="ms-auto text-decoration-none small">Tampilkan semua</a>
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Kasir</th><th>Pelanggan</th><th>Meja</th>
                    <th>Items</th><th>Total</th><th>Metode</th><th>Status</th>
                    <th>Waktu</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                <tr>
                    <td><code class="small">{{ $trx->kode_transaksi }}</code></td>
                    <td class="small">{{ $trx->user->name }}</td>
                    <td class="small">{{ $trx->nama_pelanggan ?? '-' }}</td>
                    <td class="small">{{ $trx->nomor_meja ?? '-' }}</td>
                    <td><span class="badge bg-secondary">{{ $trx->items->count() }} item</span></td>
                    <td class="fw-medium">{{ $trx->total_format }}</td>
                    <td><span class="badge bg-light text-dark border">{{ strtoupper($trx->metode_bayar) }}</span></td>
                    <td><span class="badge bg-{{ $trx->status_badge }}">{{ ucfirst($trx->status) }}</span></td>
                    <td class="small text-muted">{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.transaksi.struk', $trx) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-receipt"></i>
                        </a>
                        @if($trx->status === 'selesai')
                        <form action="{{ route('admin.transaksi.batalkan', $trx) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Batalkan transaksi {{ $trx->kode_transaksi }}?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada transaksi ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksis->hasPages())
    <div class="card-footer">{{ $transaksis->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
