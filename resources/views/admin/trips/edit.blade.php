@extends('layouts.admin')

@section('title', 'Edit Trip')
@section('page_title', 'Edit Trip: ' . $trip->name)

@section('admin_content')
<div style="max-width: 850px; margin: 0 auto;">
    <div class="card" style="padding: 2.5rem;">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 2rem;">
                <i data-lucide="alert-circle"></i>
                <div style="flex: 1;">
                    <div style="font-weight: 800; margin-bottom: 4px;">Terjadi Kesalahan</div>
                    <ul style="list-style: none; font-size: 0.85rem; opacity: 0.9;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.trips.update', $trip) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-label">Nama Paket Trip</label>
                        <input type="text" name="name" value="{{ $trip->name }}" class="form-control" placeholder="Contoh: Tour Bromo Sunrise" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" value="{{ $trip->category }}" class="form-control" placeholder="Contoh: Bromo">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Destinasi</label>
                <div style="position: relative;">
                    <i data-lucide="map-pin" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; color: var(--text-muted);"></i>
                    <input type="text" name="destination" value="{{ $trip->destination }}" class="form-control" style="padding-left: 3rem;" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; padding: 1.5rem; background: #f8fafc; border-radius: var(--radius-md); margin-bottom: 2rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Harga Dasar</label>
                    <input type="number" name="price" value="{{ $trip->price }}" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Harga Weekday</label>
                    <input type="number" name="price_weekday" value="{{ $trip->price_weekday }}" class="form-control">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Harga Weekend</label>
                    <input type="number" name="price_weekend" value="{{ $trip->price_weekend }}" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Trip</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Rasakan sensasi petualangan...">{{ $trip->description }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Rute Guide (Pisahkan dengan koma)</label>
                <textarea name="routes" class="form-control" rows="2" placeholder="Rute Gunung Bromo, Rute Coban Pelangi, ...">{{ is_array($trip->routes) ? implode(', ', $trip->routes) : $trip->routes }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Detail Paket (Format: Nama Detail : Nilai, per baris)</label>
                <textarea name="specifications" class="form-control" rows="4" placeholder="Destinasi : BROMO&#10;Durasi : Full Day / Camping&#10;Fasilitas : Jeep, Makan, Tiket&#10;Titik Kumpul : Malang / Batu">@if(is_array($trip->specifications))@foreach($trip->specifications as $label => $value){{ $label }} : {{ $value }}&#10;@endforeach @else{{ $trip->specifications }}@endif</textarea>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                    Contoh: Destinasi : BROMO. Gunakan baris baru untuk detail lainnya.
                </p>
            </div>

            <div class="form-group">
                <label class="form-label">Fasilitas (Includes)</label>
                <textarea name="includes" class="form-control" style="height: 100px; resize: vertical;">{{ is_array($trip->includes) ? implode(', ', $trip->includes) : $trip->includes }}</textarea>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                    Pisahkan dengan koma.
                </p>
            </div>

            <div class="form-group">
                <label class="form-label">Banner Trip</label>
                <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                    @if($trip->banner_path)
                        <div style="flex-shrink: 0;">
                            <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">BANNER SAAT INI:</p>
                            <img src="{{ asset('storage/' . $trip->banner_path) }}" alt="Current Banner" style="width: 160px; height: 100px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;">
                        </div>
                    @endif
                    <div style="flex: 1;">
                        <input type="file" name="banner" class="form-control">
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px;">
                            Biarkan kosong jika tetap menggunakan banner lama.
                        </p>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Status Paket</label>
                <select name="status" class="form-control form-select">
                    <option value="Aktif" {{ $trip->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $trip->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid #e2e8f0; padding-top: 2rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary">
                    <i data-lucide="refresh-cw" style="width: 18px;"></i>
                    Update Paket Trip
                </button>
                <a href="{{ route('admin.trips.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
