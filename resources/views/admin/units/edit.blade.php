@extends('layouts.admin')

@section('title', 'Edit Unit')
@section('page_title', 'Edit Unit: ' . $unit->name)

@section('admin_content')
    <div style="max-width: 800px; margin: 0 auto;">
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

            <form action="{{ route('admin.units.update', $unit) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Nama Unit</label>
                    <input type="text" name="name" value="{{ $unit->name }}" class="form-control"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Contoh: Honda CRF 150L" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;" class="mb-3">
                    <div class="form-group">
                        <label class="form-label" style="color: var(--text-muted);">Kategori</label>
                        <select name="category" class="form-control form-select"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            required>
                            <option value="Trail" {{ $unit->category == 'Trail' ? 'selected' : '' }}>Trail</option>
                            <option value="Jeep" {{ $unit->category == 'Jeep' ? 'selected' : '' }}>Jeep</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="color: var(--text-muted);">Status Unit</label>
                        <select name="status" class="form-control form-select"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                            <option value="Ready" {{ $unit->status == 'Ready' ? 'selected' : '' }}>Tersedia (Ready)</option>
                            <option value="Pakai" {{ $unit->status == 'Pakai' ? 'selected' : '' }}>Sedang Dipakai</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;"
                    class="mb-3">
                    <!-- CC Field (For Trail) -->
                    <div class="form-group" id="cc-group">
                        <label class="form-label" style="color: var(--text-muted);">Kapasitas Mesin (CC)</label>
                        <input type="text" name="cc" value="{{ $unit->cc }}" class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Contoh: 150cc">
                    </div>

                    <!-- Passenger Capacity (For Jeep) -->
                    <div class="form-group" id="passenger-group" style="display: none;">
                        <label class="form-label" style="color: var(--text-muted);">Kapasitas Penumpang</label>
                        <input type="text" name="passenger_capacity" value="{{ $unit->passenger_capacity }}"
                            class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Contoh: 5 Orang">
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--text-muted);">Bahan Bakar</label>
                        <select name="fuel_type" class="form-control form-select"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                            <option value="">-- Pilih --</option>
                            <option value="Bensin" {{ $unit->fuel_type == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                            <option value="Solar" {{ $unit->fuel_type == 'Solar' ? 'selected' : '' }}>Solar</option>
                            <option value="Listrik" {{ $unit->fuel_type == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" style="color: var(--text-muted);">Transmisi</label>
                        <select name="transmission" class="form-control form-select"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                            <option value="">-- Pilih --</option>
                            <option value="Manual" {{ $unit->transmission == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Matic" {{ $unit->transmission == 'Matic' ? 'selected' : '' }}>Matic</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Gambar Unit</label>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        @if($unit->image_path)
                            <div style="flex-shrink: 0;">
                                <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">
                                    SAAT INI:</p>
                                <img src="{{ asset('storage/' . $unit->image_path) }}" alt="Current Image"
                                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 1px solid var(--border-color);">
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <input type="file" name="image" class="form-control"
                                style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px;">
                                Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, WEBP.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Deskripsi Singkat (Di bawah nama
                        unit)</label>
                    <textarea name="short_description" class="form-control" rows="2"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Ringkasan singkat tentang unit ini...">{{ old('short_description', $unit->short_description) }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Deskripsi Lengkap (Untuk Tab
                        Deskripsi)</label>
                    <textarea name="description" class="form-control" rows="4"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Jelajahi jalur adrenalin...">{{ $unit->description }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Fitur / Layanan (Pisahkan dengan
                        koma)</label>
                    <textarea name="features" class="form-control" rows="2"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Transmisi Manual, Include Helm, ...">{{ is_array($unit->features) ? implode(', ', $unit->features) : $unit->features }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Rute Guide (Pisahkan dengan koma)</label>
                    <textarea name="routes" class="form-control" rows="2"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Rute Gunung Bromo, Rute Coban Pelangi, ...">{{ is_array($unit->routes) ? implode(', ', $unit->routes) : $unit->routes }}</textarea>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label" style="color: var(--text-muted);">Spesifikasi Unit (Format: Nama Spek : Nilai,
                        per baris)</label>
                    <textarea name="specifications" class="form-control" rows="4"
                        style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                        placeholder="Ukuran Ban : 18 - 21&#10;Volume Silinder : 150cc&#10;Suspensi Depan : Upside Down">@if(is_array($unit->specifications))@foreach($unit->specifications as $label => $value){{ $label }} : {{ $value }}&#10;@endforeach @else{{ $unit->specifications }}@endif</textarea>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Contoh: Ukuran Ban : 18 - 21. Gunakan baris baru untuk spek lainnya.
                    </p>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 1.5rem; background: rgba(255, 255, 255, 0.05); border-radius: 10px; margin-bottom: 2rem; border: 1px solid var(--border-color);">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="color: var(--text-muted);">Harga Weekday</label>
                        <input type="number" name="price_weekday" value="{{ $unit->price_weekday }}" class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Rp" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" style="color: var(--text-muted);">Harga Weekend</label>
                        <input type="number" name="price_weekend" value="{{ $unit->price_weekend }}" class="form-control"
                            style="background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"
                            placeholder="Rp" required>
                    </div>
                </div>

                <div
                    style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 2rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary"
                        style="background-color: var(--primary-orange); border-color: var(--primary-orange);">
                        <i data-lucide="refresh-cw" style="width: 18px;"></i>
                        Update Unit
                    </button>
                    <a href="{{ route('admin.units.index') }}" class="btn btn-secondary"
                        style="background-color: transparent; border: 1px solid var(--border-color); color: var(--text-muted);">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categorySelect = document.querySelector('select[name="category"]');
            const ccGroup = document.getElementById('cc-group');
            const passengerGroup = document.getElementById('passenger-group');

            function toggleFields() {
                if (categorySelect.value === 'Jeep') {
                    ccGroup.style.display = 'none';
                    passengerGroup.style.display = 'block';
                } else {
                    ccGroup.style.display = 'block';
                    passengerGroup.style.display = 'none';
                }
            }

            // Initial check
            toggleFields();

            // Listen for changes
            categorySelect.addEventListener('change', toggleFields);
        });
    </script>
@endsection