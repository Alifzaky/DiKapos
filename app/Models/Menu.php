<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
     protected $fillable = [
        'kode_menu', 'nama_menu', 'category_id',
        'harga', 'stok', 'deskripsi', 'gambar', 'is_available'
    ];

    protected $casts = [
        'harga'        => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transaksiItems()
    {
        return $this->hasMany(TransaksiItem::class);
    }

    // Total qty terjual (untuk ranking menu paling laris)
    public function getTotalTerjualAttribute(): int
    {
        return $this->transaksiItems()
            ->whereHas('transaksi', fn($q) => $q->where('status', 'selesai'))
            ->sum('qty');
    }

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
