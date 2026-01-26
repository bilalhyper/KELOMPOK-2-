@extends('layouts.admin')

@section('title', 'Tambah Unit')
@section('page_title', 'Tambah Unit Baru')

@section('admin_content')
<div class="admin-table-card" style="padding: 2rem; max-width: 600px;">
    @if ($errors->any())
        <div style="color: red; margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.units.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label>Nama Unit</label>
            <input type="text" name="name" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Kategori</label>
            <select name="category" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
                <option value="Trail">Trail</option>
                <option value="Jeep">Jeep</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Gambar Unit</label>
            <input type="file" name="image" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Sewa (Dasar)</label>
            <input type="number" name="price" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Weekday (Opsional)</label>
            <input type="number" name="price_weekday" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Kosongkan jika sama dengan harga dasar">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Weekend (Opsional)</label>
            <input type="number" name="price_weekend" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Kosongkan jika sama dengan harga dasar">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Status</label>
            <select name="status" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
                <option value="Ready">Ready</option>
                <option value="Pakai">Pakai</option>
            </select>
        </div>
        <button type="submit" class="btn-tambah" style="border:none; cursor:pointer;">Simpan</button>
        <a href="{{ route('admin.units.index') }}" style="margin-left: 1rem; color: #666; text-decoration:none;">Batal</a>
    </form>
</div>
@endsection
