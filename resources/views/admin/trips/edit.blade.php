@extends('layouts.admin')

@section('title', 'Edit Trip')
@section('page_title', 'Edit Trip')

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

    <form action="{{ route('admin.trips.update', $trip) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 1rem;">
            <label>Nama Paket</label>
            <input type="text" name="name" value="{{ $trip->name }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Destinasi</label>
            <input type="text" name="destination" value="{{ $trip->destination }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Harga (Normal)</label>
            <input type="number" name="price" value="{{ $trip->price }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;" required>
        </div>
        <div style="display: flex; gap: 1rem; margin-bottom: 1rem;">
            <div style="flex: 1;">
                <label>Harga Weekend</label>
                <input type="number" name="price_weekend" value="{{ $trip->price_weekend }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
            </div>
            <div style="flex: 1;">
                <label>Harga Weekday</label>
                <input type="number" name="price_weekday" value="{{ $trip->price_weekday }}" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
            </div>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Fasilitas (Pisahkan dengan koma)</label>
            <textarea name="includes" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem; height: 80px;">{{ is_array($trip->includes) ? implode(', ', $trip->includes) : $trip->includes }}</textarea>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Status</label>
            <select name="status" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
                <option value="Aktif" {{ $trip->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ $trip->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div style="margin-bottom: 1rem;">
            <label>Banner (Biarkan kosong jika tidak ingin mengubah)</label>
            <input type="file" name="banner" class="form-control" style="width:100%; padding:0.5rem; margin-top:0.5rem;">
            @if($trip->banner_path)
                <div style="margin-top: 5px;">
                    <small>Banner Saat Ini:</small><br>
                    <img src="{{ asset('storage/' . $trip->banner_path) }}" alt="Current Banner" style="height: 50px;">
                </div>
            @endif
        </div>
        <button type="submit" class="btn-tambah" style="border:none; cursor:pointer;">Update</button>
        <a href="{{ route('admin.trips.index') }}" style="margin-left: 1rem; color: #666; text-decoration:none;">Batal</a>
    </form>
</div>
@endsection
