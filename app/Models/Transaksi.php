<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi', 'user_id', 'nama_pelanggan', 'nomor_meja',
        'total_harga', 'bayar', 'kembalian', 'pajak', 'diskon',
        'status', 'metode_bayar', 'catatan', 'tanggal_transaksi',
    ];

    protected $casts = [
        'total_harga'       => 'decimal:2',
        'bayar'             => 'decimal:2',
        'kembalian'         => 'decimal:2',
        'pajak'             => 'decimal:2',
        'diskon'            => 'decimal:2',
        'tanggal_transaksi' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TransaksiItem::class);
    }

    // Generate kode transaksi otomatis
    public static function generateKode(): string
    {
        $today  = Carbon::today()->format('Ymd');
        $last   = self::whereDate('created_at', Carbon::today())
                      ->orderBy('id', 'desc')
                      ->first();
        $number = $last ? (intval(substr($last->kode_transaksi, -4)) + 1) : 1;
        return 'TRX' . $today . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    public function getTotalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'selesai' => 'success',
            'batal'   => 'danger',
            default   => 'warning',
        };
    }
}
