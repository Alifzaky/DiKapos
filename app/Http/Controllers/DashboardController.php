<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Menu;
use App\Models\TransaksiItem;
use Carbon\Carbon;
use DB;
class DashboardController extends Controller
{
     public function admin()
    {
        $today = Carbon::today();

        $stats = [
            'pendapatan_hari_ini'  => Transaksi::where('status', 'selesai')->whereDate('tanggal_transaksi', $today)->sum('total_harga'),
            'transaksi_hari_ini'   => Transaksi::whereDate('tanggal_transaksi', $today)->where('status', 'selesai')->count(),
            'total_menu'           => Menu::where('is_available', true)->count(),
            'stok_menipis'         => Menu::where('stok', '<', 10)->count(),
            'pendapatan_bulan_ini' => Transaksi::where('status', 'selesai')->whereMonth('tanggal_transaksi', $today->month)->sum('total_harga'),
        ];

        $transaksiTerbaru = Transaksi::with('user')->latest()->limit(5)->get();

        $menuLaris = TransaksiItem::with('menu')
            ->whereHas('transaksi', fn($q) =>
                $q->where('status', 'selesai')->whereDate('tanggal_transaksi', '>=', Carbon::now()->subDays(7))
            )
            ->select('menu_id', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('menu_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Chart: pendapatan 7 hari terakhir
        $chartData = Transaksi::where('status', 'selesai')
            ->where('tanggal_transaksi', '>=', Carbon::now()->subDays(6))
            ->select(DB::raw('DATE(tanggal_transaksi) as tanggal'), DB::raw('SUM(total_harga) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $labels  = [];
        $values  = [];
        for ($i = 6; $i >= 0; $i--) {
            $date     = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->locale('id')->isoFormat('ddd, D MMM');
            $values[] = $chartData[$date]->total ?? 0;
        }

        return view('admin.dashboard', compact('stats', 'transaksiTerbaru', 'menuLaris', 'labels', 'values'));
    }

    public function kasir()
    {
        $today = Carbon::today();

        $stats = [
            'transaksi_saya'       => Transaksi::where('user_id', auth()->id())->whereDate('tanggal_transaksi', $today)->where('status', 'selesai')->count(),
            'pendapatan_saya'      => Transaksi::where('user_id', auth()->id())->whereDate('tanggal_transaksi', $today)->where('status', 'selesai')->sum('total_harga'),
            'transaksi_hari_ini'   => Transaksi::whereDate('tanggal_transaksi', $today)->where('status', 'selesai')->count(),
        ];

        return view('kasir.dashboard', compact('stats'));
    }
}
