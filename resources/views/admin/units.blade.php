@extends('layouts.admin')

@section('title', 'Manajemen Unit')

@section('styles')
<style>
    :root {
        --primary-orange: #FF7E3D;
        --primary-orange-hover: #e06d34;
        --bg-light: #1A1A1A; /* Dark Surface */
        --text-dark: #FFFFFF; /* White Text */
        --text-muted: #D1D1D1; /* Lighter grey for better visibility */
        --border-color: rgba(255, 255, 255, 0.1);
    }

    .page-header-custom {
        margin-bottom: 2rem;
    }

    .page-title-custom {
        font-size: 14px;
        font-weight: 500;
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
        background: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
    }

    .filter-btn:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-color: var(--primary-orange);
    }

    .filter-btn i {
        color: var(--text-muted);
    }

    .btn-reset {
        color: var(--primary-orange);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        text-decoration: none;
        font-size: 14px;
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
        box-shadow: 0 4px 12px rgba(255, 126, 61, 0.2);
    }

    .btn-add-custom:hover {
        background: var(--primary-orange-hover);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(255, 126, 61, 0.3);
    }

    .unit-card {
        background: var(--bg-light);
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: none;
        overflow: hidden;
    }

    .unit-table {
        width: 100%;
        border-collapse: collapse;
    }

    .unit-table th {
        padding: 1.25rem 1.5rem;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: capitalize;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
    }

    .unit-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-dark);
        font-size: 14px;
    }

    .unit-table tr:last-child td {
        border-bottom: none;
    }

    .unit-img-wrapper {
        width: 64px;
        height: 48px;
        border-radius: 12px;
        overflow: hidden;
        background: #333;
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
        font-size: 14px;
    }

    .unit-price {
        font-weight: 600;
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

    .btn-view-lite {
        background: rgba(64, 192, 87, 0.1) !important;
        color: #40C057 !important;
    }
    .btn-view-lite:hover {
        background: #40C057 !important;
        color: white !important;
    }

    .btn-edit-lite {
        background: rgba(92, 124, 250, 0.1);
        color: #5C7CFA;
    }

    .btn-edit-lite:hover {
        background: #5C7CFA;
        color: white;
    }

    .btn-delete-lite {
        background: rgba(255, 107, 107, 0.1);
        color: #FF6B6B;
    }

    .btn-delete-lite:hover {
        background: #FF6B6B;
        color: white;
    }

    .status-badge-custom {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
    }

    .status-ready { background: rgba(32, 201, 151, 0.2); color: #20C997; border: 1px solid rgba(32, 201, 151, 0.3); }
    .status-rented { background: rgba(255, 146, 43, 0.2); color: #FF922B; border: 1px solid rgba(255, 146, 43, 0.3); }
    .status-maintenance { background: rgba(134, 142, 150, 0.2); color: #adb5bd; border: 1px solid rgba(134, 142, 150, 0.3); }

    .search-input-wrapper {
        position: relative;
        width: 300px;
    }

    .search-input-custom {
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.5rem;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--bg-light);
        color: var(--text-dark);
        font-size: 14px;
    }
    
    .search-input-custom:focus {
        border-color: var(--primary-orange);
        outline: none;
        box-shadow: 0 0 0 2px rgba(255, 126, 61, 0.2);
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
    
    /* Dropdown overrides for local context */
    .dropdown-menu {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
    }
    .dropdown-item {
        color: var(--text-dark);
    }
    .dropdown-item:hover {
        background-color: rgba(255,255,255,0.05);
        color: #fff;
    }
</style>
@endsection

@section('admin_content')
    <div class="page-header-custom">
        <div class="action-bar flex-nowrap">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <form action="{{ route('admin.units.index') }}" method="GET" class="filter-group" id="filterForm">
                    <div class="search-input-wrapper" style="width: 250px;">
                        <i data-lucide="search"></i>
                        <input type="text" name="search" class="search-input-custom" placeholder="Search here..." value="{{ request('search') }}">
                    </div>
                    
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i data-lucide="filter" style="width: 16px;"></i> 
                            {{ request('sort') ? (str_contains(request('sort'), 'price') ? 'Harga' : 'Nama') : 'Filter By' }}
                        </button>
                        <ul class="dropdown-menu border-0 shadow-sm">
                            <li><a class="dropdown-item" href="#" onclick="applySort('name_asc')">Nama (A-Z)</a></li>
                            <li><a class="dropdown-item" href="#" onclick="applySort('name_desc')">Nama (Z-A)</a></li>
                            <li><a class="dropdown-item" href="#" onclick="applySort('price_asc')">Harga Terendah</a></li>
                            <li><a class="dropdown-item" href="#" onclick="applySort('price_desc')">Harga Tertinggi</a></li>
                        </ul>
                        <input type="hidden" name="sort" id="sortInput" value="{{ request('sort') }}">
                    </div>

                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            {{ request('category') ?: 'Kategori' }}
                        </button>
                        <ul class="dropdown-menu border-0 shadow-sm">
                            <li><a class="dropdown-item" href="#" onclick="applyCategory('')">Semua Kategori</a></li>
                            @foreach($all_categories as $cat)
                                <li><a class="dropdown-item" href="#" onclick="applyCategory('{{ $cat }}')">{{ $cat }}</a></li>
                            @endforeach
                        </ul>
                        <input type="hidden" name="category" id="categoryInput" value="{{ request('category') }}">
                    </div>

                    <a href="{{ route('admin.units.index') }}" class="btn-reset">
                        <i data-lucide="rotate-ccw" style="width: 16px;"></i> Riset Filter
                    </a>
                </form>
            </div>

            <script>
                function applySort(val) {
                    document.getElementById('sortInput').value = val;
                    document.getElementById('filterForm').submit();
                }
                function applyCategory(val) {
                    document.getElementById('categoryInput').value = val;
                    document.getElementById('filterForm').submit();
                }
                // Optional: submit on search input enter is default for forms with one text input
            </script>

            <div class="d-flex gap-2 ms-auto">
                <a href="{{ route('admin.units.create') }}" class="btn-add-custom text-decoration-none">
                    <i data-lucide="plus" style="width: 20px;"></i> Tambah Unit
                </a>
                <a href="{{ route('admin.units.export') }}" class="filter-btn text-decoration-none">
                    <i data-lucide="download" style="width: 16px;"></i> Export
                </a>
            </div>
        </div>
    </div>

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
    </div>
@endsection
