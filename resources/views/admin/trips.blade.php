@extends('layouts.admin')

@section('title', 'Manajemen Trip')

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

    .trip-card {
        background: var(--bg-light);
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: none;
        overflow: hidden;
    }

    .table {
        color: var(--text-dark);
        border-color: var(--border-color);
        --bs-table-bg: transparent;
        --bs-table-striped-bg: transparent;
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

    .table thead th {
        padding: 1.25rem 1.5rem;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: capitalize;
        border-bottom: 2px solid var(--border-color);
        background: transparent;
        text-align: left;
    }

    .table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-dark);
        font-size: 14px;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
        color: #fff;
    }

    .trip-img-wrapper {
        width: 80px;
        height: 50px;
        border-radius: 12px;
        overflow: hidden;
        background: #333;
    }

    .trip-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .trip-name {
        font-weight: 600;
        color: var(--text-dark);
    }

    .trip-dest {
        color: var(--text-muted);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .trip-price {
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
        text-decoration: none;
    }


    .btn-view-lite {
        background: rgba(64, 192, 87, 0.1) !important;
        color: #40C057 !important;
    }
    .btn-view-lite:hover {
        background: #40C057 !important;
        color: white !important;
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
        font-weight: 400;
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
        font-weight: 400;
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
        font-weight: 400;
    }

    .status-active { background: rgba(32, 201, 151, 0.2); color: #20C997; border: 1px solid rgba(32, 201, 151, 0.3); }
    .status-inactive { background: rgba(134, 142, 150, 0.2); color: #adb5bd; border: 1px solid rgba(134, 142, 150, 0.3); }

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
</style>
@endsection

@section('admin_content')
    <div class="page-header-custom">
        <div class="action-bar flex-nowrap">
            <div class="d-flex align-items-center gap-3 flex-grow-1">
                <form action="{{ route('admin.trips.index') }}" method="GET" class="filter-group" id="filterForm">
                    <div class="search-input-wrapper" style="width: 250px;">
                        <i data-lucide="search"></i>
                        <input type="text" name="search" class="search-input-custom" placeholder="Cari trip..." value="{{ request('search') }}">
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

                    @if($all_categories->count() > 0)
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
                    @endif

                    <a href="{{ route('admin.trips.index') }}" class="btn-reset">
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
            </script>

            <div class="d-flex gap-2 ms-auto">
                <a href="{{ route('admin.trips.create') }}" class="btn-add-custom text-decoration-none">
                    <i data-lucide="plus" style="width: 20px;"></i> Tambah Paket Trip
                </a>
                <a href="{{ route('admin.trips.export') }}" class="filter-btn text-decoration-none">
                    <i data-lucide="download" style="width: 16px;"></i> Export
                </a>
            </div>
        </div>
    </div>

    <div class="trip-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">Id</th>
                        <th style="width: 120px;">Banner</th>
                        <th>Nama Paket</th>
                        <th>Destinasi</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $trip)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="trip-img-wrapper">
                                @php
                                    $imageSrc = 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=200';
                                    if ($trip->banner_path) {
                                        if (file_exists(public_path('images/' . $trip->banner_path))) {
                                            $imageSrc = asset('images/' . $trip->banner_path);
                                        } else {
                                            $imageSrc = asset('storage/' . $trip->banner_path);
                                        }
                                    }
                                @endphp
                                <img src="{{ $imageSrc }}" alt="{{ $trip->name }}">
                            </div>
                        </td>
                        <td>
                            <div class="trip-name">{{ $trip->name }}</div>
                        </td>
                        <td>
                            <div class="trip-dest">
                                <i data-lucide="map-pin" style="width: 14px;"></i>
                                {{ $trip->destination }}
                            </div>
                        </td>
                        <td>
                            <div class="trip-price">Rp{{ number_format($trip->price, 0, ',', '.') }}</div>
                        </td>
                        <td>
                            @php 
                                $status = strtolower($trip->status);
                                $statusClass = ($status === 'aktif' || $status === 'a') ? 'status-active' : 'status-inactive';
                            @endphp
                            <span class="status-badge-custom {{ $statusClass }}">{{ $trip->status }}</span>
                        </td>
                        <td>
                            <div class="action-buttons justify-content-center">
                                <a href="/product/{{ $trip->id }}?type=trip" target="_blank" class="action-btn btn-view-lite" title="Lihat Trip" style="background: #EBFBEE; color: #40C057;">
                                    <i data-lucide="external-link" style="width: 16px;"></i>
                                </a>
                                <a href="{{ route('admin.trips.edit', $trip) }}" class="action-btn btn-edit-lite" title="Edit Trip">
                                    <i data-lucide="pencil" style="width: 16px;"></i>
                                </a>
                                <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket trip ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete-lite" title="Hapus Trip">
                                        <i data-lucide="trash-2" style="width: 16px;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i data-lucide="map" style="width: 48px; height: 48px; opacity: 0.2;" class="mb-3"></i>
                            <p class="text-muted">Belum ada paket trip yang terdaftar.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
