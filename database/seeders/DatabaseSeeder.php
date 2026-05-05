<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
   public function run(): void
    {
        // Users
        User::create([
            'name'     => 'Admin Dikapos',
            'email'    => 'admin@dikapos.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir 1',
            'email'    => 'kasir@dikapos.com',
            'password' => Hash::make('password'),
            'role'     => 'kasir',
        ]);

        // Categories
        $makanan  = Category::create(['name' => 'Makanan Utama', 'type' => 'makanan']);
        $cemilan  = Category::create(['name' => 'Cemilan',       'type' => 'makanan']);
        $minuman  = Category::create(['name' => 'Minuman',       'type' => 'minuman']);
        $kopi     = Category::create(['name' => 'Kopi',          'type' => 'minuman']);

        // Menus
        $menus = [
            ['kode_menu' => 'MK001', 'nama_menu' => 'Nasi Goreng Spesial',    'category_id' => $makanan->id,  'harga' => 25000,  'stok' => 50],
            ['kode_menu' => 'MK002', 'nama_menu' => 'Mie Ayam Bakso',         'category_id' => $makanan->id,  'harga' => 22000,  'stok' => 40],
            ['kode_menu' => 'MK003', 'nama_menu' => 'Ayam Bakar Madu',        'category_id' => $makanan->id,  'harga' => 35000,  'stok' => 30],
            ['kode_menu' => 'MK004', 'nama_menu' => 'Soto Ayam',              'category_id' => $makanan->id,  'harga' => 20000,  'stok' => 45],
            ['kode_menu' => 'CM001', 'nama_menu' => 'Kentang Goreng',         'category_id' => $cemilan->id,  'harga' => 15000,  'stok' => 60],
            ['kode_menu' => 'CM002', 'nama_menu' => 'Pisang Goreng Keju',     'category_id' => $cemilan->id,  'harga' => 12000,  'stok' => 40],
            ['kode_menu' => 'MN001', 'nama_menu' => 'Es Teh Manis',           'category_id' => $minuman->id,  'harga' => 7000,   'stok' => 100],
            ['kode_menu' => 'MN002', 'nama_menu' => 'Jus Alpukat',            'category_id' => $minuman->id,  'harga' => 18000,  'stok' => 30],
            ['kode_menu' => 'MN003', 'nama_menu' => 'Es Jeruk',               'category_id' => $minuman->id,  'harga' => 8000,   'stok' => 80],
            ['kode_menu' => 'KP001', 'nama_menu' => 'Kopi Hitam',             'category_id' => $kopi->id,     'harga' => 10000,  'stok' => 50],
            ['kode_menu' => 'KP002', 'nama_menu' => 'Cappuccino',             'category_id' => $kopi->id,     'harga' => 22000,  'stok' => 40],
            ['kode_menu' => 'KP003', 'nama_menu' => 'Kopi Susu Gula Aren',   'category_id' => $kopi->id,     'harga' => 20000,  'stok' => 45],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
