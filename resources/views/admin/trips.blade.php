@extends('layouts.admin')

@section('title', 'Manajemen Trip')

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

    .trip-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        overflow: hidden;
    }

    .trip-table {
        width: 100%;
        border-collapse: collapse;
    }

    .trip-table th {
        padding: 1.25rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-dark);
        text-transform: capitalize;
        border-bottom: 2px solid var(--bg-light);
    }

    .trip-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--bg-light);
        color: var(--text-dark);
        font-size: 0.95rem;
    }

    .trip-table tr:last-child td {
        border-bottom: none;
    }

    .trip-img-wrapper {
        width: 80px;
        height: 50px;
        border-radius: 12px;
        overflow: hidden;
        background: var(--bg-light);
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
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .trip-price {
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

    .status-active { background: #E7F9F0; color: #20C997; }
    .status-inactive { background: #F1F3F5; color: #868E96; }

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
            <table class="trip-table">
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
