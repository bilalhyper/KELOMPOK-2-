@extends('layouts.admin')

@section('title', 'Manajemen Trip')
@section('page_title', 'Manajemen Trip Wisata')

@section('styles')
<style>
    .action-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .trip-table tr:hover td {
        background-color: #f8fafc;
    }

    .trip-banner-thumb {
        width: 80px;
        height: 50px;
        border-radius: var(--radius-md);
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .action-btns {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        border: 1px solid #e2e8f0;
        background: white;
        cursor: pointer;
    }

    .btn-icon:hover {
        background: #f1f5f9;
        transform: translateY(-1px);
    }

    .btn-icon.edit { color: var(--primary-teal); }
    .btn-icon.delete { color: #ef4444; }
    .btn-icon.delete:hover { background: #fef2f2; border-color: #fee2e2; }

    .price-tag {
        font-weight: 800;
        color: var(--text-main);
    }
</style>
@endsection

@section('admin_content')
    <div class="action-header">
        <div class="search-box">
            <!-- Search placeholder -->
        </div>
        <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
            <i data-lucide="plus" style="width: 18px;"></i>
            Tambah Paket Trip
        </a>
    </div>

    <div class="card">
        <table class="mini-table trip-table">
            <thead>
                <tr>
                    <th style="width: 100px; text-align: center;">Banner</th>
                    <th>Nama Paket</th>
                    <th>Destinasi</th>
                    <th>Harga</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Opsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trips as $trip)
                <tr>
                    <td style="text-align: center;">
                        <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=150' }}" class="trip-banner-thumb">
                    </td>
                    <td>
                        <div style="font-weight: 700;">{{ $trip->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Trip ID #{{ $trip->id }}</div>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 6px; font-weight: 500;">
                            <i data-lucide="map-pin" style="width: 14px; color: var(--primary-orange);"></i>
                            {{ $trip->destination }}
                        </div>
                    </td>
                    <td>
                        <div class="price-tag">Rp{{ number_format($trip->price, 0, ',', '.') }}</div>
                    </td>
                    <td style="text-align: center;">
                        @php 
                            $statusClass = $trip->status === 'Aktif' || $trip->status === 'A' ? 'status-active' : 'status-inactive';
                        @endphp
                        <span class="status-badge {{ $statusClass }}">{{ $trip->status }}</span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.trips.edit', $trip) }}" class="btn-icon edit" title="Edit Trip">
                                <i data-lucide="edit-3" style="width: 16px;"></i>
                            </a>
                            <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket trip ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon delete" title="Hapus Trip">
                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 4rem; color: var(--text-muted);">
                        <i data-lucide="map" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>Belum ada paket trip yang terdaftar.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
