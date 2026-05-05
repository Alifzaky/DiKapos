{{-- resources/views/kasir/struk.blade.php --}}
@extends('layouts.app')
@section('title', 'Struk Transaksi')
@section('page-title', 'Struk Pembayaran')

@push('styles')
<style>
@media print {
    .no-print { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .navbar-top { display: none !important; }
    body { background: white !important; }
    .struk-card { box-shadow: none !important; border: none !important; max-width: 100% !important; }
}
.struk-card { max-width: 400px; margin: auto; font-family: 'Courier New', monospace; }
.dashed-line { border-top: 1px dashed #ccc; margin: .5rem 0; }
</style>
@endpush

@section('content')
<div class="text-center mb-3 no-print">
    <a href="{{ route('kasir.pos') }}" class="btn btn-primary me-2">
        <i class="bi bi-plus-lg me-1"></i>Transaksi Baru
    </a>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="bi bi-printer me-1"></i>Cetak Struk
    </button>
</div>

<div class="card struk-card p-4">
    <div class="text-center mb-3">
        <h5 class="fw-bold mb-0" style="color:#e85d04">🍽️ DIKAPOS</h5>
        <div class="small text-muted">Sistem Point of Sale</div>
        <div class="dashed-line"></div>
        <div class="small">{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</div>
        <div class="fw-bold">{{ $transaksi->kode_transaksi }}</div>
    </div>

    <div class="dashed-line"></div>

    @if($transaksi->nama_pelanggan)
    <div class="small mb-1">Pelanggan: <strong>{{ $transaksi->nama_pelanggan }}</strong></div>
    @endif
    @if($transaksi->nomor_meja)
    <div class="small mb-1">Meja: <strong>{{ $transaksi->nomor_meja }}</strong></div>
    @endif
    <div class="small mb-2">Kasir: {{ $transaksi->user->name }}</div>

    <div class="dashed-line"></div>

    @foreach($transaksi->items as $item)
    <div class="d-flex justify-content-between small mb-1">
        <div>
            <div>{{ $item->menu->nama_menu }}</div>
            <div class="text-muted">{{ $item->qty }}x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
        </div>
        <div class="text-end fw-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
    </div>
    @endforeach

    <div class="dashed-line"></div>

    @php $subtotal = $transaksi->total_harga - $transaksi->pajak @endphp
    <div class="d-flex justify-content-between small mb-1">
        <span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex justify-content-between small mb-1">
        <span>PPN 10%</span><span>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</span>
    </div>
    <div class="dashed-line"></div>
    <div class="d-flex justify-content-between fw-bold mb-1">
        <span>TOTAL</span><span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex justify-content-between small mb-1">
        <span>Bayar ({{ strtoupper($transaksi->metode_bayar) }})</span>
        <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex justify-content-between small fw-bold text-success">
        <span>Kembalian</span><span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
    </div>
    <div class="dashed-line"></div>
    <div class="text-center small text-muted mt-2">
        <div>Terima kasih atas kunjungan Anda!</div>
        <div>Selamat menikmati 😊</div>
    </div>
</div>
@endsection
