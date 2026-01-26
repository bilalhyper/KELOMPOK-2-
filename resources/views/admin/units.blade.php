@extends('layouts.admin')

@section('title', 'Manajemen Unit')
@section('page_title', 'Manajemen Unit Rental')

@section('styles')
<style>
    .action-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .unit-table tr:hover td {
        background-color: #f8fafc;
    }

    .unit-img-thumb {
        width: 60px;
        height: 60px;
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
        <div class="search-box" style="position: relative;">
            <!-- Could add search input here later if useful -->
        </div>
        <a href="{{ route('admin.units.create') }}" class="btn btn-primary">
            <i data-lucide="plus" style="width: 18px;"></i>
            Tambah Unit
        </a>
    </div>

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
                        <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=100' }}" class="unit-img-thumb">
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
    </div>
@endsection
