{{-- resources/views/admin/menus/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu — ' . $menu->nama_menu)

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.menus._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Update Menu
                </button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
