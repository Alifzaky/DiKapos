<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
     public function index(Request $request)
    {
        $query = Menu::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_menu',  'like', "%{$request->search}%")
                  ->orWhere('kode_menu','like', "%{$request->search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('type')) {
            $query->whereHas('category', fn($q) => $q->where('type', $request->type));
        }

        $menus      = $query->orderBy('nama_menu')->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.menus.index', compact('menus', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.menus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_menu'    => 'required|unique:menus|max:20',
            'nama_menu'    => 'required|max:100',
            'category_id'  => 'required|exists:categories,id',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|max:500',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available', true);

        Menu::create($validated);

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $categories = Category::all();
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'kode_menu'    => "required|max:20|unique:menus,kode_menu,{$menu->id}",
            'nama_menu'    => 'required|max:100',
            'category_id'  => 'required|exists:categories,id',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|max:500',
            'gambar'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) Storage::disk('public')->delete($menu->gambar);
            $validated['gambar'] = $request->file('gambar')->store('menus', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available', true);

        $menu->update($validated);

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar) Storage::disk('public')->delete($menu->gambar);
        $menu->delete();

        return redirect()->route('admin.menus.index')
                         ->with('success', 'Menu berhasil dihapus.');
    }
}
