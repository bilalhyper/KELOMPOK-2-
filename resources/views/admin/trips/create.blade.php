@extends('layouts.admin')

@section('title', 'Tambah Trip')
@section('page_title', 'Tambah Trip Baru')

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

    <form action="{{ route('admin.trips.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="margin-bottom: 1rem;">
            <label>Nama Paket</label>
            <input type="text" name="name" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Destinasi</label>
            <input type="text" name="destination" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga (Normal)</label>
            <input type="number" name="price" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <div style="flex: 1;">
                <label>Harga Weekend</label>
                <input type="number" name="price_weekend" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Optional">
            </div>
            <div style="flex: 1;">
                <label>Harga Weekday</label>
                <input type="number" name="price_weekday" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Optional">
            </div>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Fasilitas (Pisahkan dengan koma)</label>
            <textarea name="includes" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem; height: 80px;" placeholder="Contoh: Makan Siang, Tiket Masuk, Guide"></textarea>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Status</label>
            <select name="status" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Banner</label>
            <input type="file" name="banner" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
        </div>
        <button type="submit" class="btn-tambah" style="border:none; cursor:pointer;">Simpan</button>
        <a href="{{ route('admin.trips.index') }}" style="margin-left: 1rem; color: #666; text-decoration:none;">Batal</a>
    </form>
</div>
@endsection
