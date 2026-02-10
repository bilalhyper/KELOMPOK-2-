@extends('layouts.admin')

@section('title', 'Edit Trip')
@section('page_title', 'Edit Trip: ' . $trip->name)

@section('admin_content')
    <div style="max-width: 850px; margin: 0 auto;">
        <div class="card"
            style="padding: 2.5rem; background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-dark);">
            @if ($errors->any())
                <div class="alert alert-error"
                    style="margin-bottom: 2rem; background-color: rgba(231, 74, 59, 0.1); border: 1px solid #e74a3b; color: #e74a3b;">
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

                <div class="row mb-3">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label" style="color: var(--text-muted);">Nama Paket Trip</label>
                            <input type="text" name="name" value="{{ $trip->name }}" class="form-control"
                                style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                                placeholder="Contoh: Tour Bromo Sunrise" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label" style="color: var(--text-muted);">Kategori</label>
                            <input type="text" name="category" value="{{ $trip->category }}" class="form-control"
                                style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                                placeholder="Contoh: Bromo">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Destinasi</label>
                    <div style="position: relative;">
                        <i data-lucide="map-pin"
                            style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; color: var(--text-muted);"></i>
                        <input type="text" name="destination" value="{{ $trip->destination }}" class="form-control"
                            style="padding-left: 3rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            required>
                    </div>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 1.5rem; background: rgba(255, 255, 255, 0.05); border-radius: 10px; margin-bottom: 2rem; border: 1px solid var(--border-color);">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="color: var(--text-muted);">Harga Weekday</label>
                        <input type="number" name="price_weekday" value="{{ $trip->price_weekday }}" class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Rp" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="color: var(--text-muted);">Harga Weekend</label>
                        <input type="number" name="price_weekend" value="{{ $trip->price_weekend }}" class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Rp" required>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Deskripsi Trip</label>
                    <textarea name="description" class="form-control" rows="4"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Rasakan sensasi petualangan...">{{ $trip->description }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Rute Guide (Pisahkan dengan koma)</label>
                    <textarea name="routes" class="form-control" rows="2"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Rute Gunung Bromo, Rute Coban Pelangi, ...">{{ is_array($trip->routes) ? implode(', ', $trip->routes) : $trip->routes }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Detail Paket (Format: Nama Detail : Nilai,
                        per baris)</label>
                    <textarea name="specifications" class="form-control" rows="4"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Destinasi : BROMO&#10;Durasi : Full Day / Camping&#10;Fasilitas : Jeep, Makan, Tiket&#10;Titik Kumpul : Malang / Batu">@if(is_array($trip->specifications))@foreach($trip->specifications as $label => $value){{ $label }} : {{ $value }}&#10;@endforeach @else{{ $trip->specifications }}@endif</textarea>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Contoh: Destinasi : BROMO. Gunakan baris baru untuk detail lainnya.
                    </p>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Fasilitas (Includes)</label>
                    <textarea name="includes" class="form-control"
                        style="height: 100px; resize: vertical; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">{{ is_array($trip->includes) ? implode(', ', $trip->includes) : $trip->includes }}</textarea>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Pisahkan dengan koma.
                    </p>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Banner Trip</label>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        @if($trip->banner_path)
                            <div style="flex-shrink: 0;">
                                <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">
                                    BANNER SAAT INI:</p>
                                <img src="{{ asset('storage/' . $trip->banner_path) }}" alt="Current Banner"
                                    style="width: 160px; height: 100px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border-color);">
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <input type="file" name="banner" class="form-control"
                                style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px;">
                                Biarkan kosong jika tetap menggunakan banner lama.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Status Paket</label>
                    <select name="status" class="form-control form-select"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                        <option value="Aktif" {{ $trip->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ $trip->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div
                    style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 2rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary"
                        style="background-color: var(--primary-orange); border-color: var(--primary-orange);">
                        <i data-lucide="refresh-cw" style="width: 18px;"></i>
                        Update Paket Trip
                    </button>
                    <a href="{{ route('admin.trips.index') }}" class="btn btn-secondary"
                        style="background-color: transparent; border: 1px solid var(--border-color); color: var(--text-muted);">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection