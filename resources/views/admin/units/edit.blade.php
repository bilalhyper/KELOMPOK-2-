@extends('layouts.admin')

@section('title', 'Edit Unit')
@section('page_title', 'Edit Unit: ' . $unit->name)

@section('admin_content')
    <div style="max-width: 800px; margin: 0 auto;">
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

            <form action="{{ route('admin.units.update', $unit) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" name="name" value="{{ $unit->name }}" class="form-control"
                        placeholder="Contoh: Honda CRF 150L" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-control form-select" required>
                            <option value="Trail" {{ $unit->category == 'Trail' ? 'selected' : '' }}>Trail</option>
                            <option value="Jeep" {{ $unit->category == 'Jeep' ? 'selected' : '' }}>Jeep</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Unit</label>
                        <select name="status" class="form-control form-select">
                            <option value="Ready" {{ $unit->status == 'Ready' ? 'selected' : '' }}>Tersedia (Ready)</option>
                            <option value="Pakai" {{ $unit->status == 'Pakai' ? 'selected' : '' }}>Sedang Dipakai</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
                    <!-- CC Field (For Trail) -->
                    <div class="form-group" id="cc-group">
                        <label class="form-label">Kapasitas Mesin (CC)</label>
                        <input type="text" name="cc" value="{{ $unit->cc }}" class="form-control"
                            placeholder="Contoh: 150cc">
                    </div>

                    <!-- Passenger Capacity (For Jeep) -->
                    <div class="form-group" id="passenger-group" style="display: none;">
                        <label class="form-label">Kapasitas Penumpang</label>
                        <input type="text" name="passenger_capacity" value="{{ $unit->passenger_capacity }}"
                            class="form-control" placeholder="Contoh: 5 Orang">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bahan Bakar</label>
                        <select name="fuel_type" class="form-control form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Bensin" {{ $unit->fuel_type == 'Bensin' ? 'selected' : '' }}>Bensin</option>
                            <option value="Solar" {{ $unit->fuel_type == 'Solar' ? 'selected' : '' }}>Solar</option>
                            <option value="Listrik" {{ $unit->fuel_type == 'Listrik' ? 'selected' : '' }}>Listrik</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Transmisi</label>
                        <select name="transmission" class="form-control form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Manual" {{ $unit->transmission == 'Manual' ? 'selected' : '' }}>Manual</option>
                            <option value="Matic" {{ $unit->transmission == 'Matic' ? 'selected' : '' }}>Matic</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Unit</label>
                    <div style="display: flex; gap: 1.5rem; align-items: flex-start;">
                        @if($unit->image_path)
                            <div style="flex-shrink: 0;">
                                <p style="font-size: 0.7rem; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">
                                    SAAT INI:</p>
                                <img src="{{ asset('storage/' . $unit->image_path) }}" alt="Current Image"
                                    style="width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;">
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <input type="file" name="image" class="form-control">
                            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 8px;">
                                Biarkan kosong jika tidak ingin mengubah gambar. Format: JPG, PNG, WEBP.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat (Di bawah nama unit)</label>
                    <textarea name="short_description" class="form-control" rows="2"
                        placeholder="Ringkasan singkat tentang unit ini...">{{ old('short_description', $unit->short_description) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Lengkap (Untuk Tab Deskripsi)</label>
                    <textarea name="description" class="form-control" rows="4"
                        placeholder="Jelajahi jalur adrenalin...">{{ $unit->description }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Fitur / Layanan (Pisahkan dengan koma)</label>
                    <textarea name="features" class="form-control" rows="2"
                        placeholder="Transmisi Manual, Include Helm, ...">{{ is_array($unit->features) ? implode(', ', $unit->features) : $unit->features }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Rute Guide (Pisahkan dengan koma)</label>
                    <textarea name="routes" class="form-control" rows="2"
                        placeholder="Rute Gunung Bromo, Rute Coban Pelangi, ...">{{ is_array($unit->routes) ? implode(', ', $unit->routes) : $unit->routes }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Spesifikasi Unit (Format: Nama Spek : Nilai, per baris)</label>
                    <textarea name="specifications" class="form-control" rows="4"
                        placeholder="Ukuran Ban : 18 - 21&#10;Volume Silinder : 150cc&#10;Suspensi Depan : Upside Down">@if(is_array($unit->specifications))@foreach($unit->specifications as $label => $value){{ $label }} : {{ $value }}&#10;@endforeach @else{{ $unit->specifications }}@endif</textarea>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Contoh: Ukuran Ban : 18 - 21. Gunakan baris baru untuk spek lainnya.
                    </p>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 1.5rem; background: #f8fafc; border-radius: var(--radius-md); margin-bottom: 2rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Harga Weekday</label>
                        <input type="number" name="price_weekday" value="{{ $unit->price_weekday }}" class="form-control"
                            placeholder="Rp" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Harga Weekend</label>
                        <input type="number" name="price_weekend" value="{{ $unit->price_weekend }}" class="form-control"
                            placeholder="Rp" required>
                    </div>
                </div>

                <div
                    style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid #e2e8f0; padding-top: 2rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="refresh-cw" style="width: 18px;"></i>
                        Update Unit
                    </button>
                    <a href="{{ route('admin.units.index') }}" class="btn btn-secondary">Batal</a>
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