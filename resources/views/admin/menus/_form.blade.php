{{-- resources/views/admin/menus/_form.blade.php --}}
@if($errors->any())
<div class="alert alert-danger small">
    <ul class="mb-0">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
</div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-medium">Kode Menu <span class="text-danger">*</span></label>
        <input type="text" name="kode_menu" class="form-control @error('kode_menu') is-invalid @enderror"
               value="{{ old('kode_menu', $menu->kode_menu ?? '') }}" placeholder="MK001" required>
        @error('kode_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-medium">Nama Menu <span class="text-danger">*</span></label>
        <input type="text" name="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror"
               value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" placeholder="Nasi Goreng Spesial" required>
        @error('nama_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ old('category_id', $menu->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }} ({{ ucfirst($cat->type) }})
            </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
        <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror"
               value="{{ old('harga', $menu->harga ?? '') }}" min="0" step="500" required>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-medium">Stok <span class="text-danger">*</span></label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $menu->stok ?? 0) }}" min="0" required>
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-medium">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat menu...">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-medium">Foto Menu</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">
        @isset($menu->gambar)
        <div class="mt-2">
            <img src="{{ Storage::url($menu->gambar) }}" alt="Foto" class="rounded" style="height:80px">
        </div>
        @endisset
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_available" value="0">
            <input class="form-check-input" type="checkbox" name="is_available" value="1" id="is_available"
                   {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-medium" for="is_available">Menu Tersedia</label>
            <div class="text-muted small">Matikan jika menu sedang habis</div>
        </div>
    </div>
</div>
