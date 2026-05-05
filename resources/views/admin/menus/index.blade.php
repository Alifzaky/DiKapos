{{-- resources/views/admin/menus/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('page-title', 'Kelola Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">Daftar Menu</h5>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Menu
    </a>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama / kode menu..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Tipe</option>
                    <option value="makanan" {{ request('type') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="minuman" {{ request('type') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                </select>
            </div>
            <div class="col-12 col-md-auto">
                <button class="btn btn-sm btn-primary">Filter</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="d-none d-md-table-cell">#</th>
                    <th class="d-none d-md-table-cell">Kode</th>
                    <th>Nama Menu</th>
                    <th class="d-none d-sm-table-cell">Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="d-none d-md-table-cell">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                <tr>
                    <td class="text-muted small d-none d-md-table-cell">{{ $menus->firstItem() + $loop->index }}</td>
                    <td class="d-none d-md-table-cell"><code class="small">{{ $menu->kode_menu }}</code></td>
                    <td class="fw-medium">{{ $menu->nama_menu }}</td>
                    <td class="d-none d-sm-table-cell">
                        <span class="badge bg-{{ $menu->category->type === 'makanan' ? 'warning text-dark' : 'info text-dark' }}">
                            {{ $menu->category->name }}
                        </span>
                    </td>
                    <td class="d-none d-sm-table-cell">{{ $menu->harga_format }}</td>
                    <td>
                        <span class="badge bg-{{ $menu->stok < 10 ? 'danger' : ($menu->stok < 20 ? 'warning text-dark' : 'success') }}">
                            {{ $menu->stok }}
                        </span>
                    </td>
                    <td class="d-none d-md-table-cell">
                        @if($menu->is_available)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-secondary">Tidak Tersedia</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus menu {{ $menu->nama_menu }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada menu ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($menus->hasPages())
    <div class="card-footer">
        {{ $menus->links() }}
    </div>
    @endif
</div>
@endsection
