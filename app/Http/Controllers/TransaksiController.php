<?php
// app/Http/Controllers/TransaksiController.php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class TransaksiController extends Controller
{
    // Kasir: halaman POS
    public function pos()
    {
        $categories = Category::with(['menus' => fn($q) => $q->where('is_available', true)->where('stok', '>', 0)])->get();
        return view('kasir.pos', compact('categories'));
    }

    // Kasir: simpan transaksi baru
    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.menu_id'=> 'required|exists:menus,id',
            'items.*.qty'    => 'required|integer|min:1',
            'bayar'          => 'required|numeric|min:0',
            'metode_bayar'   => 'required|in:tunai,transfer,qris',
            'nama_pelanggan' => 'nullable|string|max:100',
            'nomor_meja'     => 'nullable|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $totalHarga = 0;
            $itemsData  = [];

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                if ($menu->stok < $item['qty']) {
                    throw new \Exception("Stok {$menu->nama_menu} tidak mencukupi.");
                }

                $subtotal     = $menu->harga * $item['qty'];
                $totalHarga  += $subtotal;

                $itemsData[] = [
                    'menu_id'      => $menu->id,
                    'qty'          => $item['qty'],
                    'harga_satuan' => $menu->harga,
                    'subtotal'     => $subtotal,
                    'catatan'      => $item['catatan'] ?? null,
                ];

                // Kurangi stok
                $menu->decrement('stok', $item['qty']);
            }

            $pajak     = $totalHarga * 0.10; // 10% PPN
            $totalAkhir = $totalHarga + $pajak;

            $transaksi = Transaksi::create([
                'kode_transaksi'    => Transaksi::generateKode(),
                'user_id'           => auth()->id(),
                'nama_pelanggan'    => $request->nama_pelanggan,
                'nomor_meja'        => $request->nomor_meja,
                'total_harga'       => $totalAkhir,
                'bayar'             => $request->bayar,
                'kembalian'         => $request->bayar - $totalAkhir,
                'pajak'             => $pajak,
                'diskon'            => 0,
                'status'            => 'selesai',
                'metode_bayar'      => $request->metode_bayar,
                'catatan'           => $request->catatan,
                'tanggal_transaksi' => Carbon::now(),
            ]);

            foreach ($itemsData as $item) {
                $item['transaksi_id'] = $transaksi->id;
                TransaksiItem::create($item);
            }

            session()->flash('transaksi_id', $transaksi->id);
        });

        return response()->json(['success' => true, 'transaksi_id' => session('transaksi_id')]);
    }

    // Struk transaksi
    public function struk(Transaksi $transaksi)
    {
        $transaksi->load('items.menu', 'user');
        return view('kasir.struk', compact('transaksi'));
    }

    // Admin / Kasir: list transaksi dengan filter
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'items'])->latest('tanggal_transaksi');

        // Kasir hanya lihat transaksi miliknya sendiri
        if (auth()->user()->isKasir()) {
            $query->where('user_id', auth()->id());
        }

        // Filter tanggal
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_sampai);
        }

        // Filter cepat: hari ini / minggu ini / bulan ini
        // Ketiganya saling eksklusif — diproses berurutan, yang terakhir berlaku
        if ($request->filled('hari_ini')) {
            $query->whereDate('tanggal_transaksi', Carbon::today());
        }
        if ($request->filled('minggu_ini')) {
            $query->whereBetween('tanggal_transaksi', [
                Carbon::now()->startOfWeek(Carbon::MONDAY),
                Carbon::now()->endOfWeek(Carbon::SUNDAY),
            ]);
        }
        if ($request->filled('bulan_ini')) {
            $query->whereYear('tanggal_transaksi',  Carbon::now()->year)
                  ->whereMonth('tanggal_transaksi', Carbon::now()->month);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kasir
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter metode bayar
        if ($request->filled('metode_bayar')) {
            $query->where('metode_bayar', $request->metode_bayar);
        }

        // Search kode transaksi
        if ($request->filled('search')) {
            $query->where('kode_transaksi', 'like', "%{$request->search}%");
        }

        $transaksis = $query->paginate(15)->withQueryString();

        // Ringkasan
        $ringkasan = [
            'total_pendapatan' => $query->clone()->where('status', 'selesai')->sum('total_harga'),
            'total_transaksi'  => $query->clone()->count(),
            'rata_rata'        => $query->clone()->where('status', 'selesai')->avg('total_harga') ?? 0,
        ];

        $kasirs = \App\Models\User::where('role', 'kasir')->get();
        $activeFilter = $request->filled('hari_ini') ? 'hari_ini'
                      : ($request->filled('minggu_ini') ? 'minggu_ini'
                      : ($request->filled('bulan_ini')  ? 'bulan_ini' : null));

        // Kasir: view riwayat sendiri; Admin: view lengkap dengan filter kasir
        if (auth()->user()->isKasir()) {
            return view('kasir.transaksi', compact('transaksis', 'ringkasan', 'activeFilter'));
        }
        return view('admin.transaksi.index', compact('transaksis', 'ringkasan', 'kasirs', 'activeFilter'));
    }

    // Menu paling laris
    public function laporan(Request $request)
    {
        $tanggalDari   = $request->tanggal_dari   ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $tanggalSampai = $request->tanggal_sampai ?? Carbon::now()->format('Y-m-d');

        $menuLaris = TransaksiItem::with('menu.category')
            ->whereHas('transaksi', fn($q) =>
                $q->where('status', 'selesai')
                  ->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai . ' 23:59:59'])
            )
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_pendapatan'))
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        // Pendapatan per hari
        $pendapatanHarian = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal_transaksi', [$tanggalDari, $tanggalSampai . ' 23:59:59'])
            ->select(DB::raw('DATE(tanggal_transaksi) as tanggal'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('admin.laporan.index', compact('menuLaris', 'pendapatanHarian', 'tanggalDari', 'tanggalSampai'));
    }

    public function batalkan(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'selesai') {
            return back()->with('error', 'Transaksi tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($transaksi) {
            // Kembalikan stok
            foreach ($transaksi->items as $item) {
                $item->menu->increment('stok', $item->qty);
            }
            $transaksi->update(['status' => 'batal']);
        });

        return back()->with('success', 'Transaksi berhasil dibatalkan.');
    }
}
