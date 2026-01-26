@extends('layouts.admin')

@section('title', 'Edit Unit')
@section('page_title', 'Edit Unit')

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

    <form action="{{ route('admin.units.update', $unit) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 1rem;">
            <label>Nama Unit</label>
            <input type="text" name="name" value="{{ $unit->name }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Kategori</label>
            <select name="category" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
                <option value="Trail" {{ $unit->category == 'Trail' ? 'selected' : '' }}>Trail</option>
                <option value="Jeep" {{ $unit->category == 'Jeep' ? 'selected' : '' }}>Jeep</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Gambar Unit (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" name="image" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
            @if($unit->image_path)
                <div style="margin-top: 5px;">
                    <small>Gambar Saat Ini:</small><br>
                    <img src="{{ asset('storage/' . $unit->image_path) }}" alt="Current Image" style="height: 50px;">
                </div>
            @endif
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Sewa (Dasar)</label>
            <input type="number" name="price" value="{{ $unit->price }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Weekday (Opsional)</label>
            <input type="number" name="price_weekday" value="{{ $unit->price_weekday }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Kosongkan jika sama dengan harga dasar">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga Weekend (Opsional)</label>
            <input type="number" name="price_weekend" value="{{ $unit->price_weekend }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" placeholder="Kosongkan jika sama dengan harga dasar">
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Status</label>
            <select name="status" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
                <option value="Ready" {{ $unit->status == 'Ready' ? 'selected' : '' }}>Ready</option>
                <option value="Pakai" {{ $unit->status == 'Pakai' ? 'selected' : '' }}>Pakai</option>
            </select>
        </div>
        <button type="submit" class="btn-tambah" style="border:none; cursor:pointer;">Update</button>
        <a href="{{ route('admin.units.index') }}" style="margin-left: 1rem; color: #666; text-decoration:none;">Batal</a>
    </form>
</div>
@endsection
