@extends('layouts.admin')

@section('title', 'Tambah Unit')
@section('page_title', 'Tambah Unit Baru')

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

            <form action="{{ route('admin.units.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Honda CRF 150L" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div class="form-group">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-control form-select" required>
                            <option value="Trail">Trail</option>
                            <option value="Jeep">Jeep</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status Awal</label>
                        <select name="status" class="form-control form-select">
                            <option value="Ready">Tersedia (Ready)</option>
                            <option value="Pakai">Sedang Dipakai</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-top: 1.5rem;">
                    {{-- Dynamic Spec Fields Container --}}
                    <!-- CC Field (For Trail) -->
                    <div class="form-group" id="cc-group">
                        <label class="form-label">Kapasitas Mesin (CC)</label>
                        <input type="text" name="cc" class="form-control" placeholder="Contoh: 150cc">
                    </div>

                    <!-- Passenger Capacity (For Jeep) -->
                    <div class="form-group" id="passenger-group" style="display: none;">
                        <label class="form-label">Kapasitas Penumpang</label>
                        <input type="text" name="passenger_capacity" class="form-control" placeholder="Contoh: 5 Orang">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bahan Bakar</label>
                        <select name="fuel_type" class="form-control form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Bensin">Bensin</option>
                            <option value="Solar">Solar</option>
                            <option value="Listrik">Listrik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Transmisi</label>
                        <select name="transmission" class="form-control form-select">
                            <option value="">-- Pilih --</option>
                            <option value="Manual">Manual</option>
                            <option value="Matic">Matic</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Unit</label>
                    <input type="file" name="image" class="form-control">
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Format: JPG, PNG, WEBP. Ukuran maks 2MB.
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat (Di bawah nama unit)</label>
                    <textarea name="short_description" class="form-control" rows="2"
                        placeholder="Ringkasan singkat tentang unit ini..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Lengkap (Untuk Tab Deskripsi)</label>
                    <textarea name="description" class="form-control" rows="4"
                        placeholder="Jelajahi jalur adrenalin..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Fitur / Layanan (Pisahkan dengan koma)</label>
                    <textarea name="features" class="form-control" rows="2"
                        placeholder="Transmisi Manual, Include Helm, ..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Rute Guide (Pisahkan dengan koma)</label>
                    <textarea name="routes" class="form-control" rows="2"
                        placeholder="Rute Gunung Bromo, Rute Coban Pelangi, ..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Spesifikasi Unit (Format: Nama Spek : Nilai, per baris)</label>
                    <textarea name="specifications" class="form-control" rows="4"
                        placeholder="Ukuran Ban : 18 - 21&#10;Volume Silinder : 150cc&#10;Suspensi Depan : Upside Down"></textarea>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        Contoh: Ukuran Ban : 18 - 21. Gunakan baris baru untuk spek lainnya.
                    </p>
                </div>

                <div
                    style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; padding: 1.5rem; background: #f8fafc; border-radius: var(--radius-md); margin-bottom: 2rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Harga Weekday</label>
                        <input type="number" name="price_weekday" class="form-control" placeholder="Rp" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Harga Weekend</label>
                        <input type="number" name="price_weekend" class="form-control" placeholder="Rp" required>
                    </div>
                </div>

                <div
                    style="display: flex; align-items: center; gap: 1rem; border-top: 1px solid #e2e8f0; padding-top: 2rem; margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <i data-lucide="save" style="width: 18px;"></i>
                        Simpan Unit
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