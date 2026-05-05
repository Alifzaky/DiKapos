{{-- resources/views/kasir/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard Kasir')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3">
            <div class="text-muted small">Transaksi Saya Hari Ini</div>
            <div class="fw-bold fs-4 mt-1">{{ $stats['transaksi_saya'] }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #3b82f6">
            <div class="text-muted small">Pendapatan dari Saya</div>
            <div class="fw-bold fs-4 mt-1">Rp {{ number_format($stats['pendapatan_saya'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #10b981">
            <div class="text-muted small">Total Transaksi Toko</div>
            <div class="fw-bold fs-4 mt-1">{{ $stats['transaksi_hari_ini'] }}</div>
        </div>
    </div>
</div>

<div class="card p-4 text-center" style="max-width:400px;margin:auto">
    <div style="font-size:4rem">🛒</div>
    <h5 class="fw-bold mt-2">Siap Melayani!</h5>
    <p class="text-muted">Klik tombol di bawah untuk membuat transaksi baru.</p>
    <a href="{{ route('kasir.pos') }}" class="btn btn-primary btn-lg px-5">
        <i class="bi bi-cart-plus me-2"></i>Buka Kasir (POS)
    </a>
    <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-outline-secondary mt-2 d-block">
        <i class="bi bi-clock-history me-2"></i>Lihat Riwayat Transaksi
    </a>
</div>
@endsection
