{{-- resources/views/kasir/pos.blade.php --}}
@extends('layouts.app')
@section('title', 'Buat Transaksi')
@section('page-title', 'Point of Sale')

@push('styles')
<style>
    .pos-wrapper { display: grid; grid-template-columns: 1fr 360px; gap: 1rem; }
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: .75rem; }
    .menu-card {
        border: 2px solid #eee; border-radius: 12px; padding: .75rem;
        cursor: pointer; transition: all .2s; background: #fff; text-align: center;
    }
    .menu-card:hover { border-color: #e85d04; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(232,93,4,.2); }
    .menu-card.out-of-stock { opacity: .4; cursor: not-allowed; }
    .menu-icon { font-size: 2rem; }
    .cart-panel { background: #fff; border-radius: 12px; height: calc(100vh - 120px); position: sticky; top: 1rem; display: flex; flex-direction: column; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
    .cart-items { flex: 1; overflow-y: auto; padding: 0 1rem; }
    .cart-item { padding: .5rem 0; border-bottom: 1px solid #f0f0f0; }
    .qty-btn { width: 26px; height: 26px; border-radius: 50%; border: 1px solid #ddd; background: #f8f8f8; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; }
    .qty-btn:hover { background: #e85d04; color: #fff; border-color: #e85d04; }
    .tab-menu .nav-link { color: #666; border-radius: 8px; font-size: 13px; }
    .tab-menu .nav-link.active { background: #e85d04; color: #fff; }
    /* Transfer & QRIS panels */
    .payment-info-box { border-radius: 10px; padding: .75rem 1rem; font-size: 13px; }
    .bank-row { display: flex; justify-content: space-between; align-items: center; padding: .35rem 0; border-bottom: 1px solid rgba(0,0,0,.06); }
    .bank-row:last-child { border-bottom: none; }
    .copy-btn { background: none; border: 1px solid #ccc; border-radius: 6px; padding: 1px 8px; font-size: 11px; cursor: pointer; transition: all .15s; }
    .copy-btn:hover { background: #e85d04; border-color: #e85d04; color: #fff; }
    .copy-btn.copied { background: #10b981; border-color: #10b981; color: #fff; }
    .qris-placeholder { width: 160px; height: 160px; margin: 0 auto; border: 3px dashed #ccc; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f9f9f9; color: #aaa; }
    /* Confirm overlay modal */
    .confirm-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.55); z-index: 2000; display: flex; align-items: center; justify-content: center; }
    .confirm-card { background: #fff; border-radius: 16px; padding: 1.75rem; max-width: 380px; width: 92%; box-shadow: 0 20px 60px rgba(0,0,0,.3); animation: slideUp .2s ease; }
    @keyframes slideUp { from { transform: translateY(16px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @media(max-width:991px) {
        /* =============================================
           MOBILE LAYOUT: menu area scroll penuh,
           cart jadi sticky bar 56px di bawah layar.
           Saat di-tap → modal overlay dari bawah.
           ============================================= */

        /* Grid jadi 1 kolom, cart panel disembunyikan dari flow */
        .pos-wrapper { grid-template-columns: 1fr; }

        /* Cart panel disembunyikan dari flow normal */
        .cart-panel { display: none !important; }

        /* Menu area pakai seluruh layar minus sticky bar 56px */
        #menuArea {
            min-height: calc(100vh - 120px);
            padding-bottom: 72px; /* biar menu paling bawah tidak ketutup sticky bar */
        }

        /* ---- STICKY BAR ---- */
        #cartStickyBar {
            display: flex !important;
            position: fixed; bottom: 0; left: 0; right: 0; z-index: 600;
            height: 56px;
            background: #fff;
            border-top: 1px solid #e0e0e0;
            box-shadow: 0 -2px 12px rgba(0,0,0,.1);
            align-items: center;
            padding: 0 1rem;
            cursor: pointer;
            gap: .75rem;
        }
        #cartStickyBar .sticky-badge {
            background: #e85d04; color: #fff;
            border-radius: 50%; width: 22px; height: 22px;
            font-size: 11px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        /* ---- CART MODAL OVERLAY ---- */
        #cartModal {
            display: none;
            position: fixed; inset: 0; z-index: 700;
            flex-direction: column;
            justify-content: flex-end;
        }
        #cartModal.open { display: flex; }
        #cartModalBackdrop {
            position: absolute; inset: 0;
            background: rgba(0,0,0,.45);
        }
        #cartModalSheet {
            position: relative; z-index: 1;
            background: #fff;
            border-radius: 20px 20px 0 0;
            max-height: 88vh;
            display: flex; flex-direction: column;
            animation: sheetUp .28s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
        }
        @keyframes sheetUp { from { transform: translateY(100%); } to { transform: translateY(0); } }
        #cartModalSheet .cart-items { max-height: 35vh; overflow-y: auto; }

        /* FAB tidak perlu lagi karena summary bar sudah jadi trigger */
        .cart-fab { display: none !important; }
    }
    @media(min-width:992px) {
        /* Desktop: sembunyikan semua elemen mobile */
        #cartStickyBar  { display: none !important; }
        #cartModal      { display: none !important; }
        #cartSummaryBar { display: none !important; }
        .cart-fab       { display: none !important; }
        /* Desktop: cart panel normal kembali */
        .cart-panel { display: flex !important; }
        .cart-panel-header { display: block !important; }
        #cartCollapse { display: flex !important; flex-direction: column; flex: 1; overflow: hidden; }
    }
</style>
@endpush

@section('content')
<div class="pos-wrapper">
    {{-- PANEL KIRI: Daftar Menu --}}
    <div id="menuArea">
        <div class="mb-3 d-flex gap-2">
            <input type="text" id="search-menu" class="form-control" placeholder="Cari menu...">
        </div>
        <ul class="nav tab-menu flex-wrap gap-1 mb-3" id="categoryTabs">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-cat="all">Semua</a>
            </li>
            @foreach($categories as $cat)
            <li class="nav-item">
                <a class="nav-link" href="#" data-cat="{{ $cat->id }}">
                    {{ $cat->type === 'makanan' ? '🍽️' : '🥤' }} {{ $cat->name }}
                </a>
            </li>
            @endforeach
        </ul>

        <div class="menu-grid" id="menuGrid">
            @foreach($categories as $cat)
                @foreach($cat->menus as $menu)
                <div class="menu-card {{ $menu->stok <= 0 ? 'out-of-stock' : '' }}"
                     data-id="{{ $menu->id }}"
                     data-name="{{ $menu->nama_menu }}"
                     data-price="{{ $menu->harga }}"
                     data-stok="{{ $menu->stok }}"
                     data-cat="{{ $cat->id }}"
                     onclick="{{ $menu->stok > 0 ? 'addToCart(this)' : '' }}">
                    <div class="menu-icon">{{ $cat->type === 'makanan' ? '🍽️' : '🥤' }}</div>
                    <div class="fw-medium small mt-1" style="font-size:12px">{{ $menu->nama_menu }}</div>
                    <div class="text-danger fw-bold small">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                    <div class="text-muted" style="font-size:11px">Stok: {{ $menu->stok }}</div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- PANEL KANAN: Keranjang --}}
    <div class="cart-panel">
        <div class="cart-panel-header p-3 border-bottom">
            <h6 class="fw-bold mb-1"><i class="bi bi-cart3 me-2"></i>Keranjang Pesanan</h6>
            <div class="row g-2">
                <div class="col-6">
                    <input type="text" id="nama-pelanggan" class="form-control form-control-sm" placeholder="Nama pelanggan">
                </div>
                <div class="col-6">
                    <input type="number" id="nomor-meja" class="form-control form-control-sm" placeholder="No. meja" min="1">
                </div>
            </div>
        </div>

        {{-- Summary bar: TAP untuk expand/collapse cart (mobile only) --}}
        <div id="cartSummaryBar" onclick="toggleCartSheet()">
            <div style="width:32px;height:3px;background:#ddd;border-radius:2px;margin:0 auto 8px"></div>
            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-cart3 text-danger"></i>
                    <span class="fw-semibold small" id="summaryItemCount">Keranjang kosong</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold text-danger" id="summaryTotal">Rp 0</span>
                    <span id="summaryChevron" style="font-size:13px;line-height:1;transition:transform .3s;display:inline-block;font-style:normal">▲</span>
                </div>
            </div>
        </div>

        <div id="cartCollapse">
        <div id="emptyCart" class="text-center text-muted py-4">
            <i class="bi bi-cart3" style="font-size:2rem;opacity:.3"></i>
            <div class="small mt-2">Keranjang kosong</div>
        </div>
        <div class="cart-items" id="cartItems" style="display:none"></div>

        <div class="p-3 border-top" style="background:#fafafa;border-radius:0 0 12px 12px">
            <div class="d-flex justify-content-between small text-muted mb-1">
                <span>Subtotal</span><span id="subtotal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between small text-muted mb-1">
                <span>PPN 10%</span><span id="pajak">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total</span><span id="total" class="text-danger">Rp 0</span>
            </div>

            {{-- Metode Bayar --}}
            <div class="mb-2">
                <label class="form-label form-label-sm mb-1">Metode Bayar</label>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="metode" id="m-tunai" value="tunai" checked>
                    <label class="btn btn-outline-secondary btn-sm" for="m-tunai">💵 Tunai</label>
                    <input type="radio" class="btn-check" name="metode" id="m-transfer" value="transfer">
                    <label class="btn btn-outline-secondary btn-sm" for="m-transfer">🏦 Transfer</label>
                    <input type="radio" class="btn-check" name="metode" id="m-qris" value="qris">
                    <label class="btn btn-outline-secondary btn-sm" for="m-qris">📱 QRIS</label>
                </div>
            </div>

            {{-- TUNAI --}}
            <div id="tunai-section" class="mb-2">
                <input type="number" id="bayar-input" class="form-control form-control-sm"
                       placeholder="Jumlah bayar" min="0">
                <div class="d-flex justify-content-between small mt-1">
                    <span class="text-muted">Kembalian:</span>
                    <span id="kembalian" class="fw-bold text-success">Rp 0</span>
                </div>
            </div>

            {{-- TRANSFER --}}
            <div id="transfer-section" class="mb-2" style="display:none">
                <div class="payment-info-box bg-light border">
                    <div class="fw-semibold mb-2" style="font-size:12px;color:#555">
                        <i class="bi bi-bank me-1"></i>Info Rekening Tujuan
                    </div>
                    <div class="bank-row">
                        <div>
                            <div class="fw-bold" style="font-size:12px">BCA</div>
                            <div class="text-muted" style="font-size:10px">a.n. Dikapos Restoran</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold" id="rek-bca" style="font-size:12px">1234567890</span>
                            <button class="copy-btn" onclick="copyRek('rek-bca', this)">Salin</button>
                        </div>
                    </div>
                    <div class="bank-row">
                        <div>
                            <div class="fw-bold" style="font-size:12px">Mandiri</div>
                            <div class="text-muted" style="font-size:10px">a.n. Dikapos Restoran</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold" id="rek-mandiri" style="font-size:12px">0987654321</span>
                            <button class="copy-btn" onclick="copyRek('rek-mandiri', this)">Salin</button>
                        </div>
                    </div>
                    <div class="bank-row">
                        <div>
                            <div class="fw-bold" style="font-size:12px">GoPay / OVO</div>
                            <div class="text-muted" style="font-size:10px">a.n. Dikapos</div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold" id="rek-ewallet" style="font-size:12px">08123456789</span>
                            <button class="copy-btn" onclick="copyRek('rek-ewallet', this)">Salin</button>
                        </div>
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#fff8e1;font-size:11px;color:#856404">
                        <i class="bi bi-info-circle me-1"></i>
                        Transfer tepat: <strong id="transfer-nominal">Rp 0</strong>
                    </div>
                </div>
            </div>

            {{-- QRIS --}}
            <div id="qris-section" class="mb-2" style="display:none">
                <div class="payment-info-box bg-light border text-center">
                    <div class="fw-semibold mb-2" style="font-size:12px;color:#555">
                        <i class="bi bi-qr-code me-1"></i>Scan QR Code
                    </div>
                    {{--
                        Cara pasang QR code QRIS:
                        1. Simpan file gambar QR: storage/app/public/qris.png
                        2. Jalankan: php artisan storage:link
                        QR akan tampil otomatis.
                    --}}
                    @if(file_exists(public_path('storage/qris.png')))
                        <img src="{{ asset('storage/qris.png') }}" alt="QR Code QRIS"
                             style="width:160px;height:160px;object-fit:contain;border:3px solid #eee;border-radius:12px">
                    @else
                        <div class="qris-placeholder">
                            <i class="bi bi-qr-code" style="font-size:2.5rem;opacity:.25"></i>
                            <div class="fw-semibold mt-1" style="font-size:11px">Belum ada QR</div>
                            <div style="font-size:10px;padding:0 8px;text-align:center">
                                Upload <code>qris.png</code><br>ke <code>storage/app/public/</code>
                            </div>
                        </div>
                    @endif
                    <div class="mt-2" style="font-size:11px;color:#555">
                        <div class="fw-semibold">Dikapos Restoran</div>
                        <div class="text-muted">NMID: ID1234567890</div>
                    </div>
                    <div class="mt-2 p-2 rounded" style="background:#e8f5e9;font-size:11px;color:#2e7d32">
                        <i class="bi bi-phone me-1"></i>
                        Minta pelanggan bayar <strong id="qris-nominal">Rp 0</strong>
                    </div>
                </div>
            </div>

            <button id="btn-bayar" class="btn btn-primary w-100 fw-bold" onclick="klikBayar()" disabled>
                <i class="bi bi-check-circle me-2"></i>Proses Pembayaran
            </button>
            <button class="btn btn-outline-secondary w-100 mt-1 btn-sm" onclick="clearCart()">
                <i class="bi bi-trash me-1"></i>Kosongkan
            </button>
        </div>
        </div>{{-- end cartCollapse --}}
    </div>
</div>

{{-- ===== STICKY BAR MOBILE (selalu di bawah layar) ===== --}}
<div id="cartStickyBar" style="display:none" onclick="bukaCartModal()">
    <div class="sticky-badge" id="stickyBadge">0</div>
    <div class="flex-grow-1">
        <div class="fw-semibold small" id="stickyLabel">Lihat Keranjang</div>
        <div class="text-muted" style="font-size:11px" id="stickyItemCount">Belum ada item</div>
    </div>
    <div class="fw-bold text-danger" id="stickyTotal">Rp 0</div>
    <i class="bi bi-chevron-up ms-2" style="font-size:13px;color:#aaa"></i>
</div>

{{-- ===== CART MODAL MOBILE ===== --}}
<div id="cartModal">
    <div id="cartModalBackdrop" onclick="tutupCartModal()"></div>
    <div id="cartModalSheet">
        {{-- Handle bar --}}
        <div class="text-center pt-2 pb-1" onclick="tutupCartModal()" style="cursor:pointer">
            <div style="width:36px;height:4px;background:#ddd;border-radius:2px;margin:0 auto"></div>
        </div>
        {{-- Header --}}
        <div class="d-flex align-items-center justify-content-between px-3 pb-2 pt-1 border-bottom">
            <h6 class="fw-bold mb-0"><i class="bi bi-cart3 me-2 text-danger"></i>Keranjang Pesanan</h6>
            <button class="btn btn-sm btn-light" onclick="tutupCartModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        {{-- Nama & Meja --}}
        <div class="px-3 pt-2 pb-1">
            <div class="row g-2">
                <div class="col-6">
                    <input type="text" id="nama-pelanggan-modal" class="form-control form-control-sm" placeholder="Nama pelanggan"
                           oninput="document.getElementById('nama-pelanggan').value=this.value">
                </div>
                <div class="col-6">
                    <input type="number" id="nomor-meja-modal" class="form-control form-control-sm" placeholder="No. meja" min="1"
                           oninput="document.getElementById('nomor-meja').value=this.value">
                </div>
            </div>
        </div>
        {{-- Cart items di modal --}}
        <div class="px-3" style="flex:1;overflow-y:auto;max-height:35vh" id="cartItemsModal"></div>
        {{-- Totals + payment --}}
        <div class="p-3 border-top" style="background:#fafafa">
            <div class="d-flex justify-content-between small text-muted mb-1">
                <span>Subtotal</span><span id="subtotal-modal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between small text-muted mb-1">
                <span>PPN 10%</span><span id="pajak-modal">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total</span><span id="total-modal" class="text-danger">Rp 0</span>
            </div>
            {{-- Metode bayar modal --}}
            <div class="mb-2">
                <label class="form-label form-label-sm mb-1">Metode Bayar</label>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="metode-modal" id="mm-tunai" value="tunai" checked
                           onchange="syncMetode('tunai')">
                    <label class="btn btn-outline-secondary btn-sm" for="mm-tunai">💵 Tunai</label>
                    <input type="radio" class="btn-check" name="metode-modal" id="mm-transfer" value="transfer"
                           onchange="syncMetode('transfer')">
                    <label class="btn btn-outline-secondary btn-sm" for="mm-transfer">🏦 Transfer</label>
                    <input type="radio" class="btn-check" name="metode-modal" id="mm-qris" value="qris"
                           onchange="syncMetode('qris')">
                    <label class="btn btn-outline-secondary btn-sm" for="mm-qris">📱 QRIS</label>
                </div>
            </div>
            {{-- Tunai --}}
            <div id="tunai-modal" class="mb-2">
                <input type="number" id="bayar-input-modal" class="form-control form-control-sm"
                       placeholder="Jumlah bayar" min="0"
                       oninput="document.getElementById('bayar-input').value=this.value; hitungKembalian();">
                <div class="d-flex justify-content-between small mt-1">
                    <span class="text-muted">Kembalian:</span>
                    <span id="kembalian-modal" class="fw-bold text-success">Rp 0</span>
                </div>
            </div>
            {{-- Transfer info --}}
            <div id="transfer-modal" style="display:none" class="mb-2">
                <div class="p-2 rounded border" style="font-size:12px;background:#fff8e1">
                    <div class="fw-semibold mb-1">Rekening Tujuan:</div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>BCA — <strong>1234567890</strong></span>
                        <button class="copy-btn" onclick="navigator.clipboard.writeText('1234567890')">Salin</button>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Mandiri — <strong>0987654321</strong></span>
                        <button class="copy-btn" onclick="navigator.clipboard.writeText('0987654321')">Salin</button>
                    </div>
                    <div class="mt-1" style="color:#856404">Transfer tepat: <strong id="transfer-nominal-modal">Rp 0</strong></div>
                </div>
            </div>
            {{-- QRIS --}}
            <div id="qris-modal" style="display:none" class="mb-2 text-center">
                <div class="p-2 rounded border" style="font-size:12px;background:#f0fdf4">
                    @if(file_exists(public_path('storage/qris.png')))
                        <img src="{{ asset('storage/qris.png') }}" style="width:130px;height:130px;border-radius:8px;border:2px solid #eee">
                    @else
                        <div style="width:130px;height:130px;margin:0 auto;border:2px dashed #ccc;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#aaa;font-size:11px">Upload qris.png</div>
                    @endif
                    <div class="mt-1" style="color:#2e7d32">Bayar: <strong id="qris-nominal-modal">Rp 0</strong></div>
                </div>
            </div>

            <button id="btn-bayar-modal" class="btn btn-primary w-100 fw-bold" onclick="klikBayarModal()" disabled>
                <i class="bi bi-check-circle me-2"></i>Proses Pembayaran
            </button>
            <button class="btn btn-outline-secondary w-100 mt-1 btn-sm" onclick="clearCart(); tutupCartModal()">
                <i class="bi bi-trash me-1"></i>Kosongkan
            </button>
        </div>
    </div>
</div>

{{-- ===== MODAL KONFIRMASI TRANSFER / QRIS ===== --}}
<div id="confirmOverlay" class="confirm-overlay" style="display:none">
    <div class="confirm-card">
        <div class="text-center mb-3">
            <div id="confirm-icon" style="font-size:2.5rem">🏦</div>
            <h6 class="fw-bold mt-1 mb-0" id="confirm-title">Konfirmasi Pembayaran</h6>
            <div class="text-muted small mt-1" id="confirm-subtitle"></div>
        </div>

        {{-- Ringkasan order --}}
        <div class="rounded p-2 mb-3" style="background:#f8f9fa;font-size:12px;max-height:120px;overflow-y:auto" id="confirm-summary"></div>

        {{-- Nominal --}}
        <div class="rounded p-3 mb-3 text-center" id="confirm-payment-box" style="border:1px solid #ffc107;background:#fff3cd">
            <div class="text-muted small">Jumlah yang harus dibayar</div>
            <div class="fw-bold fs-4 text-danger mt-1" id="confirm-total-display">Rp 0</div>
            <div class="text-muted" style="font-size:11px" id="confirm-method-note"></div>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary flex-fill" onclick="tutupKonfirmasi()">
                <i class="bi bi-x me-1"></i>Batal
            </button>
            <button class="btn btn-success flex-fill fw-bold" id="btn-konfirmasi" onclick="prosesTransaksi()">
                <i class="bi bi-check2-circle me-1"></i>Sudah Dibayar
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = {};
const TAX = 0.10;

function fmt(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}

function addToCart(el) {
    const id    = el.dataset.id;
    const name  = el.dataset.name;
    const price = parseFloat(el.dataset.price);
    const stok  = parseInt(el.dataset.stok);

    if (cart[id] && cart[id].qty >= stok) {
        alert('Stok tidak mencukupi!'); return;
    }
    if (cart[id]) { cart[id].qty++; }
    else { cart[id] = { id, name, price, qty: 1 }; }

    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const empty     = document.getElementById('emptyCart');
    const keys      = Object.keys(cart);

    if (!keys.length) {
        empty.style.display    = '';
        container.style.display = 'none';
        container.innerHTML    = '';
        updateTotals(0);
        validateBayar();
        return;
    }

    empty.style.display    = 'none';
    container.style.display = '';

    let html = '';
    keys.forEach(id => {
        const item = cart[id];
        html += `<div class="cart-item">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small fw-medium" style="max-width:160px">${item.name}</div>
                <button onclick="removeFromCart('${id}')" class="btn btn-link btn-sm text-danger p-0"><i class="bi bi-x"></i></button>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-1">
                <div class="d-flex align-items-center gap-2">
                    <button class="qty-btn" onclick="changeQty('${id}', -1)">−</button>
                    <span class="fw-bold small">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty('${id}', 1)">+</button>
                </div>
                <span class="text-danger small fw-medium">${fmt(item.price * item.qty)}</span>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    const subtotal = keys.reduce((s, id) => s + cart[id].price * cart[id].qty, 0);
    updateTotals(subtotal);
}

function updateTotals(subtotal) {
    const pajak = subtotal * TAX;
    const total = subtotal + pajak;
    document.getElementById('subtotal').textContent          = fmt(subtotal);
    document.getElementById('pajak').textContent             = fmt(pajak);
    document.getElementById('total').textContent             = fmt(total);
    document.getElementById('transfer-nominal').textContent  = fmt(total);
    document.getElementById('qris-nominal').textContent      = fmt(total);
    hitungKembalian();
    // Update mobile UI (sticky bar + modal totals)
    if (typeof updateMobileUI === 'function') updateMobileUI();
}

function hitungKembalian() {
    const total = parseFloat(document.getElementById('total').textContent.replace(/[^0-9]/g, ''));
    const bayar = parseFloat(document.getElementById('bayar-input').value) || 0;
    const kemb  = bayar - total;
    const el    = document.getElementById('kembalian');
    el.textContent = fmt(Math.max(0, kemb));
    el.className   = kemb < 0 ? 'fw-bold text-danger small' : 'fw-bold text-success small';
    validateBayar();
}

function validateBayar() {
    const hasItems = Object.keys(cart).length > 0;
    const metode   = document.querySelector('input[name="metode"]:checked')?.value;
    const total    = parseFloat(document.getElementById('total').textContent.replace(/[^0-9]/g, '')) || 0;
    const bayar    = parseFloat(document.getElementById('bayar-input').value) || 0;

    // Transfer & QRIS: tombol selalu aktif asal ada item (konfirmasi via modal)
    // Tunai: harus bayar >= total
    const bayarOk = metode !== 'tunai' || bayar >= total;
    document.getElementById('btn-bayar').disabled = !(hasItems && bayarOk);

    const input = document.getElementById('bayar-input');
    if (metode === 'tunai' && hasItems && bayar > 0 && bayar < total) {
        input.classList.add('is-invalid');
    } else {
        input.classList.remove('is-invalid');
    }
}

function changeQty(id, delta) {
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
}

function removeFromCart(id) {
    delete cart[id];
    renderCart();
}

function clearCart() {
    cart = {};
    renderCart();
}

// ---- Copy nomor rekening ----
function copyRek(elId, btn) {
    const text = document.getElementById(elId).textContent.trim();
    navigator.clipboard.writeText(text).then(() => {
        btn.textContent = '✓ Disalin';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Salin'; btn.classList.remove('copied'); }, 2000);
    });
}

// ---- Switch tampilan section metode bayar ----
function switchMetode(metode) {
    document.getElementById('tunai-section').style.display    = metode === 'tunai'    ? '' : 'none';
    document.getElementById('transfer-section').style.display = metode === 'transfer' ? '' : 'none';
    document.getElementById('qris-section').style.display     = metode === 'qris'     ? '' : 'none';
    validateBayar();
}

document.querySelectorAll('input[name="metode"]').forEach(r => {
    r.addEventListener('change', function() { switchMetode(this.value); });
});

document.getElementById('bayar-input').addEventListener('input', hitungKembalian);

// ---- Filter kategori ----
document.getElementById('categoryTabs').addEventListener('click', e => {
    e.preventDefault();
    const a = e.target.closest('a[data-cat]');
    if (!a) return;
    document.querySelectorAll('#categoryTabs .nav-link').forEach(l => l.classList.remove('active'));
    a.classList.add('active');
    const cat = a.dataset.cat;
    document.querySelectorAll('.menu-card').forEach(c => {
        c.style.display = (cat === 'all' || c.dataset.cat === cat) ? '' : 'none';
    });
});

// ---- Search menu ----
document.getElementById('search-menu').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.menu-card').forEach(c => {
        c.style.display = c.dataset.name.toLowerCase().includes(q) ? '' : 'none';
    });
});

// ---- Klik tombol "Proses Pembayaran" ----
function klikBayar() {
    const metode = document.querySelector('input[name="metode"]:checked').value;
    if (metode === 'tunai') {
        prosesTransaksi(); // Tunai: langsung tanpa modal
        return;
    }
    bukaModal(metode);
}

// ---- Buka modal konfirmasi Transfer / QRIS ----
function bukaModal(metode) {
    const totalText = document.getElementById('total').textContent;
    const keys = Object.keys(cart);

    // Isi ringkasan pesanan
    let html = '';
    keys.forEach(id => {
        const item = cart[id];
        html += `<div class="d-flex justify-content-between mb-1">
                    <span>${item.name} <span class="text-muted">×${item.qty}</span></span>
                    <span class="fw-medium">${fmt(item.price * item.qty)}</span>
                 </div>`;
    });
    document.getElementById('confirm-summary').innerHTML = html;
    document.getElementById('confirm-total-display').textContent = totalText;

    if (metode === 'transfer') {
        document.getElementById('confirm-icon').textContent      = '🏦';
        document.getElementById('confirm-title').textContent     = 'Konfirmasi Transfer';
        document.getElementById('confirm-subtitle').textContent  = 'Pastikan transfer sudah masuk sebelum klik "Sudah Dibayar".';
        document.getElementById('confirm-method-note').textContent = 'via Transfer Bank / e-Wallet';
        document.getElementById('confirm-payment-box').style.background   = '#fff3cd';
        document.getElementById('confirm-payment-box').style.borderColor  = '#ffc107';
    } else {
        document.getElementById('confirm-icon').textContent      = '📱';
        document.getElementById('confirm-title').textContent     = 'Konfirmasi QRIS';
        document.getElementById('confirm-subtitle').textContent  = 'Pastikan notifikasi pembayaran sudah masuk sebelum konfirmasi.';
        document.getElementById('confirm-method-note').textContent = 'via QRIS';
        document.getElementById('confirm-payment-box').style.background   = '#e8f5e9';
        document.getElementById('confirm-payment-box').style.borderColor  = '#4caf50';
    }

    document.getElementById('confirmOverlay').style.display = 'flex';
}

function tutupKonfirmasi() {
    document.getElementById('confirmOverlay').style.display = 'none';
}

// Tutup modal jika klik area gelap di luar card
document.getElementById('confirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) tutupKonfirmasi();
});

// ---- Kirim transaksi ke server ----
function prosesTransaksi() {
    const items  = Object.values(cart);
    if (!items.length) return;

    const total  = parseFloat(document.getElementById('total').textContent.replace(/[^0-9]/g, ''));
    const metode = document.querySelector('input[name="metode"]:checked').value;
    const bayar  = metode === 'tunai'
        ? (parseFloat(document.getElementById('bayar-input').value) || 0)
        : total;

    // Disable tombol agar tidak double submit
    const btnBayar      = document.getElementById('btn-bayar');
    const btnKonfirmasi = document.getElementById('btn-konfirmasi');
    btnBayar.disabled = true;
    btnBayar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    if (btnKonfirmasi) {
        btnKonfirmasi.disabled = true;
        btnKonfirmasi.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
    }

    fetch('{{ route("kasir.pos.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            items: items.map(i => ({ menu_id: i.id, qty: i.qty })),
            bayar,
            metode_bayar: metode,
            nama_pelanggan: document.getElementById('nama-pelanggan').value,
            nomor_meja:     document.getElementById('nomor-meja').value,
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.href = '{{ url("kasir/struk") }}/' + data.transaksi_id;
        } else {
            alert(data.message || 'Gagal memproses transaksi');
            resetButtons();
        }
    })
    .catch(() => {
        alert('Terjadi kesalahan jaringan, coba lagi.');
        resetButtons();
    });
}

function resetButtons() {
    tutupKonfirmasi();
    const btnBayar = document.getElementById('btn-bayar');
    btnBayar.disabled = false;
    btnBayar.innerHTML = '<i class="bi bi-check-circle me-2"></i>Proses Pembayaran';
    const btnKonfirmasi = document.getElementById('btn-konfirmasi');
    if (btnKonfirmasi) {
        btnKonfirmasi.disabled = false;
        btnKonfirmasi.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Sudah Dibayar';
    }
}

// =========================================
// MOBILE: sticky bar + cart modal
// =========================================
function isMobile() { return window.innerWidth < 992; }

// Render ulang cart items di modal mobile
function renderCartModal() {
    const keys = Object.keys(cart);
    const container = document.getElementById('cartItemsModal');
    if (!container) return;

    if (!keys.length) {
        container.innerHTML = '<div class="text-center text-muted py-4 small">Keranjang kosong</div>';
        return;
    }
    let html = '';
    keys.forEach(id => {
        const item = cart[id];
        html += `<div class="cart-item">
            <div class="d-flex justify-content-between align-items-start">
                <div class="small fw-medium">${item.name}</div>
                <button onclick="removeFromCart('${id}')" class="btn btn-link btn-sm text-danger p-0"><i class="bi bi-x"></i></button>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-1">
                <div class="d-flex align-items-center gap-2">
                    <button class="qty-btn" onclick="changeQty('${id}',-1)">−</button>
                    <span class="fw-bold small">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty('${id}',1)">+</button>
                </div>
                <span class="text-danger small fw-medium">${fmt(item.price * item.qty)}</span>
            </div>
        </div>`;
    });
    container.innerHTML = html;
}

// Update sticky bar & modal totals
function updateMobileUI() {
    if (!isMobile()) return;
    const totalQty  = Object.values(cart).reduce((s,i) => s + i.qty, 0);
    const totalText = document.getElementById('total').textContent;
    const bar       = document.getElementById('cartStickyBar');

    if (bar) {
        bar.style.display = totalQty > 0 ? 'flex' : 'none';
        const badge = document.getElementById('stickyBadge');
        const label = document.getElementById('stickyLabel');
        const count = document.getElementById('stickyItemCount');
        const tot   = document.getElementById('stickyTotal');
        if (badge) badge.textContent = totalQty > 9 ? '9+' : totalQty;
        if (label) label.textContent = 'Lihat Keranjang';
        if (count) count.textContent = totalQty + ' item';
        if (tot)   tot.textContent   = totalText;
    }

    // Sync modal totals
    const sub  = parseFloat(document.getElementById('subtotal').textContent.replace(/[^0-9]/g,''));
    const pjk  = parseFloat(document.getElementById('pajak').textContent.replace(/[^0-9]/g,''));
    const tot  = sub + pjk;
    const sm   = document.getElementById('subtotal-modal');
    const pm   = document.getElementById('pajak-modal');
    const tm   = document.getElementById('total-modal');
    const tnm  = document.getElementById('transfer-nominal-modal');
    const qnm  = document.getElementById('qris-nominal-modal');
    if (sm)  sm.textContent  = fmt(sub);
    if (pm)  pm.textContent  = fmt(pjk);
    if (tm)  tm.textContent  = fmt(tot);
    if (tnm) tnm.textContent = fmt(tot);
    if (qnm) qnm.textContent = fmt(tot);

    // Sync kembalian di modal
    const bayarModal = parseFloat(document.getElementById('bayar-input-modal')?.value) || 0;
    const kembModal  = bayarModal - tot;
    const kembEl     = document.getElementById('kembalian-modal');
    if (kembEl) {
        kembEl.textContent = fmt(Math.max(0, kembModal));
        kembEl.className   = kembModal < 0 ? 'fw-bold text-danger small' : 'fw-bold text-success small';
    }

    validateBayarModal();
    renderCartModal();
}

function validateBayarModal() {
    const btn    = document.getElementById('btn-bayar-modal');
    if (!btn) return;
    const hasItems = Object.keys(cart).length > 0;
    const metode   = document.querySelector('input[name="metode-modal"]:checked')?.value || 'tunai';
    const total    = parseFloat(document.getElementById('total-modal')?.textContent.replace(/[^0-9]/g,'')) || 0;
    const bayar    = parseFloat(document.getElementById('bayar-input-modal')?.value) || 0;
    const bayarOk  = metode !== 'tunai' || bayar >= total;
    btn.disabled   = !(hasItems && bayarOk);

    const input = document.getElementById('bayar-input-modal');
    if (input) {
        if (metode === 'tunai' && hasItems && bayar > 0 && bayar < total) {
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    }
}

// Sync metode bayar antara desktop dan modal
function syncMetode(val) {
    // Sync ke hidden desktop inputs
    const desktopRadio = document.querySelector(`input[name="metode"][value="${val}"]`);
    if (desktopRadio) desktopRadio.checked = true;
    switchMetode(val);
    // Toggle panel di modal
    document.getElementById('tunai-modal').style.display    = val === 'tunai'    ? '' : 'none';
    document.getElementById('transfer-modal').style.display = val === 'transfer' ? '' : 'none';
    document.getElementById('qris-modal').style.display     = val === 'qris'     ? '' : 'none';
    validateBayarModal();
}

function bukaCartModal() {
    if (!isMobile()) return;
    renderCartModal();
    updateMobileUI();
    document.getElementById('cartModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function tutupCartModal() {
    document.getElementById('cartModal').classList.remove('open');
    document.body.style.overflow = '';
}

// klikBayar di mobile: sync metode & bayar dari modal ke hidden desktop inputs dulu
function klikBayarModal() {
    const metodeModal = document.querySelector('input[name="metode-modal"]:checked')?.value || 'tunai';
    // Sync metode ke desktop radio (yang dibaca prosesTransaksi)
    const desktopRadio = document.querySelector(`input[name="metode"][value="${metodeModal}"]`);
    if (desktopRadio) desktopRadio.checked = true;
    switchMetode(metodeModal);
    // Sync input bayar
    const bayarModal = document.getElementById('bayar-input-modal')?.value || '';
    if (bayarModal) document.getElementById('bayar-input').value = bayarModal;
    // Panggil klikBayar normal
    klikBayar();
}

// updateTotals sudah memanggil updateMobileUI() secara langsung

window.addEventListener('resize', function() {
    if (!isMobile()) {
        tutupCartModal();
        document.body.style.overflow = '';
    }
});
</script>
@endpush
