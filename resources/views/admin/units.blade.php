@extends('layouts.admin')

@section('title', 'Manajemen Unit')

@section('styles')
<style>
    :root {
        --primary-orange: #FF5D02;
        --primary-orange-hover: #E65402;
        --bg-light: #F8F9FA;
        --text-dark: #2D3436;
        --text-muted: #8E95A2;
        --border-color: #F1F2F4;
    }

    .page-header-custom {
        margin-bottom: 2rem;
    }

    .page-title-custom {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .filter-group {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .filter-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1rem;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-dark);
        font-size: 0.9rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .filter-btn:hover {
        background: var(--bg-light);
        color: var(--text-dark);
    }

    .filter-btn i {
        color: var(--text-muted);
    }

    .btn-reset {
        color: var(--primary-orange);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .btn-add-custom {
        background: var(--primary-orange);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.2s;
        box-shadow: 0 4px 12px rgba(255, 93, 2, 0.2);
    }

    .btn-add-custom:hover {
        background: var(--primary-orange-hover);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(255, 93, 2, 0.3);
    }

    .unit-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .unit-table {
        width: 100%;
        border-collapse: collapse;
    }

    .unit-table th {
        padding: 1.25rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-dark);
        text-transform: capitalize;
        border-bottom: 2px solid var(--bg-light);
    }

    .unit-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--bg-light);
        color: var(--text-dark);
        font-size: 0.95rem;
    }

    .unit-table tr:last-child td {
        border-bottom: none;
    }

    .unit-img-wrapper {
        width: 64px;
        height: 48px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--bg-light);
    }

    .unit-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .unit-name {
        font-weight: 600;
        color: var(--text-dark);
    }

    .unit-category {
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .unit-price {
        font-weight: 700;
        color: var(--text-dark);
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: none;
    }

    .btn-edit-lite {
        background: #F0F4FF;
        color: #5C7CFA;
    }

    .btn-edit-lite:hover {
        background: #5C7CFA;
        color: white;
    }

    .btn-delete-lite {
        background: #FFF0F0;
        color: #FF6B6B;
    }

    .btn-delete-lite:hover {
        background: #FF6B6B;
        color: white;
    }

    .status-badge-custom {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-ready { background: #E7F9F0; color: #20C997; }
    .status-rented { background: #FFF5F0; color: #FF922B; }
    .status-maintenance { background: #F1F3F5; color: #868E96; }

    .search-input-wrapper {
        position: relative;
        width: 300px;
    }

    .search-input-custom {
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.5rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: white;
        font-size: 0.9rem;
    }

    .search-input-wrapper i,
    .search-input-wrapper svg {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted);
        width: 18px;
        height: 18px;
        pointer-events: none;
    }
</style>
@endsection

@section('admin_content')
    <div class="page-header-custom">
        <div class="action-bar">
            <div class="filter-group">
                <div class="search-input-wrapper">
                    <i data-lucide="search"></i>
                    <input type="text" class="search-input-custom" placeholder="Search here...">
                </div>
                
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i data-lucide="filter" style="width: 16px;"></i> Filter By
                    </button>
                    <ul class="dropdown-menu border-0 shadow-sm">
                        <li><a class="dropdown-item" href="#">Nama</a></li>
                        <li><a class="dropdown-item" href="#">Harga</a></li>
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Kategori
                    </button>
                    <ul class="dropdown-menu border-0 shadow-sm">
                        @php $categories = $units->pluck('category')->unique(); @endphp
                        @foreach($categories as $cat)
                            <li><a class="dropdown-item" href="#">{{ $cat }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <a href="#" class="btn-reset">
                    <i data-lucide="rotate-ccw" style="width: 16px;"></i> Riset Filter
                </a>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.units.create') }}" class="btn-add-custom text-decoration-none">
                    <i data-lucide="plus" style="width: 20px;"></i> Tambah Unit
                </a>
                <button class="filter-btn">
                    <i data-lucide="download" style="width: 16px;"></i> Export
                </button>
            </div>
        </div>
    </div>

<<<<<<< HEAD
    <div class="unit-card">
        <div class="table-responsive">
            <table class="unit-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">Id</th>
                        <th style="width: 100px;">Gambar</th>
                        <th>Nama Unit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="unit-img-wrapper">
                                @php
                                    $imageExists = false;
                                    if ($unit->image_path) {
                                        $imageExists = file_exists(storage_path('app/public/' . $unit->image_path)) || file_exists(public_path('images/' . $unit->image_path));
                                    }
                                    
                                    $imageSrc = 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=200';
                                    if ($unit->image_path) {
                                        if (file_exists(public_path('images/' . $unit->image_path))) {
                                            $imageSrc = asset('images/' . $unit->image_path);
                                        } else {
                                            $imageSrc = asset('storage/' . $unit->image_path);
                                        }
                                    }
                                @endphp
                                <img src="{{ $imageSrc }}" alt="{{ $unit->name }}">
                            </div>
                        </td>
                        <td>
                            <div class="unit-name">{{ $unit->name }}</div>
                        </td>
                        <td>
                            <div class="unit-category">{{ $unit->category }}</div>
                        </td>
                        <td>
                            <div class="unit-price">Rp{{ number_format($unit->price, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            @php 
                                $status = strtolower($unit->status);
                                $statusClass = 'status-maintenance';
                                if($status == 'ready' || $status == 'tersedia') $statusClass = 'status-ready';
                                if($status == 'disewa' || $status == 'rented') $statusClass = 'status-rented';
                            @endphp
                            <span class="status-badge-custom {{ $statusClass }}">{{ $unit->status }}</span>
                        </td>
                        <td>
                            <div class="action-buttons justify-content-center">
                                <a href="/product/{{ $unit->id }}" target="_blank" class="action-btn btn-view-lite" title="Lihat Produk" style="background: #EBFBEE; color: #40C057;">
                                    <i data-lucide="external-link" style="width: 16px;"></i>
                                </a>
                                <a href="{{ route('admin.units.edit', $unit) }}" class="action-btn btn-edit-lite" title="Edit Unit">
                                    <i data-lucide="pencil" style="width: 16px;"></i>
                                </a>
                                <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete-lite" title="Hapus Unit">
                                        <i data-lucide="trash-2" style="width: 16px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i data-lucide="package-search" style="width: 48px; height: 48px; opacity: 0.2;" class="mb-3"></i>
                            <p class="text-muted">Belum ada unit yang terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
=======
    <div class="card">
        <table class="mini-table unit-table">
            <thead>
                <tr>
                    <th style="width: 80px; text-align: center;">Thumbnail</th>
                    <th>Nama Unit</th>
                    <th>Kategori</th>
                    <th>Harga Sewa</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Opsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($units as $unit)
                <tr>
                    <td style="text-align: center;">
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg') }}" class="unit-img-thumb">
                    </td>
                    <td>
                        <div style="font-weight: 700;">{{ $unit->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">ID #{{ $unit->id }}</div>
                    </td>
                    <td>
                        <span class="category-tag">{{ $unit->category }}</span>
                    </td>
                    <td>
                        <div class="price-tag">Rp{{ number_format($unit->price, 0, ',', '.') }}</div>
                    </td>
                    <td style="text-align: center;">
                        @php 
                            $statusClass = $unit->status === 'Ready' || $unit->status === 'Tersedia' ? 'status-active' : ($unit->status === 'Disewa' ? 'status-rented' : 'status-inactive');
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $unit->status }}</span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="/product/{{ $unit->id }}" target="_blank" class="btn-icon view" title="Lihat Produk" style="color: #40C057;">
                                <i data-lucide="external-link" style="width: 16px;"></i>
                            </a>
                            <a href="{{ route('admin.units.edit', $unit) }}" class="btn-icon edit" title="Edit Unit">
                                <i data-lucide="edit-3" style="width: 16px;"></i>
                            </a>
                            <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon delete" title="Hapus Unit">
                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem; color: var(--text-muted);">
                        <i data-lucide="package-search" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>Belum ada unit yang terdaftar.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
>>>>>>> 49f98574d3d943037768f7951182423ba008f660
    </div>
@endsection
