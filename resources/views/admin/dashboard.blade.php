@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Bisnis')

@section('styles')
<style>
    .stats-layout {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        padding: 1.5rem;
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -8px rgba(0,0,0,0.1);
        border-color: var(--primary-orange);
    }

    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .stat-icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 1.85rem;
        font-weight: 800;
        color: var(--text-main);
    }

    .stat-meta {
        font-size: 0.85rem;
        padding-top: 0.75rem;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Grid for tables */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
    }

    .data-table-container {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .table-title {
        font-size: 1.15rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mini-table {
        width: 100%;
        border-collapse: collapse;
    }

    .mini-table th {
        text-align: left;
        font-size: 0.8rem;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.5px;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .mini-table td {
        padding: 1rem;
        font-size: 0.95rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .mini-table tr:last-child td {
        border-bottom: none;
    }

    .item-preview {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .item-img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .category-tag {
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 4px;
        background: #f1f5f9;
        font-weight: 700;
        text-transform: uppercase;
    }

    @media (max-width: 1280px) {
        .dashboard-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('admin_content')
    <div class="stats-layout">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon-wrapper" style="background: rgba(6, 61, 65, 0.1); color: #063d41;">
                    <i data-lucide="bike"></i>
                </div>
                <div class="stat-label">Total Trail</div>
            </div>
            <div class="stat-value">{{ $stats['total_trail'] }}</div>
            <div class="stat-meta">
                <span style="color: #f59e0b; font-weight: 700;">{{ $stats['rented_trail'] }}</span> unit sedang disewa
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon-wrapper" style="background: rgba(245, 124, 0, 0.1); color: #f57c00;">
                    <i data-lucide="car"></i>
                </div>
                <div class="stat-label">Total Jeep</div>
            </div>
            <div class="stat-value">{{ $stats['total_jeep'] }}</div>
            <div class="stat-meta">
                <span style="color: #f59e0b; font-weight: 700;">{{ $stats['rented_jeep'] }}</span> unit sedang disewa
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon-wrapper" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                    <i data-lucide="map"></i>
                </div>
                <div class="stat-label">Trip Wisata</div>
            </div>
            <div class="stat-value">{{ $stats['total_trip'] }}</div>
            <div class="stat-meta">
                Berbagai destinasi seru
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon-wrapper" style="background: rgba(34, 197, 94, 0.1); color: #22c55e;">
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="stat-label">Pemesanan</div>
            </div>
            <div class="stat-value">Coming Soon</div>
            <div class="stat-meta">
                Fitur riwayat pesanan
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Newest Units -->
        <div class="data-table-container">
            <div class="table-header">
                <h3 class="table-title"><i data-lucide="clock-3" style="width: 20px;"></i> Unit Terbaru</h3>
                <a href="/admin/units" class="btn" style="color: var(--primary-orange); font-size: 0.85rem;">Lihat Semua</a>
            </div>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUnits as $unit)
                    <tr>
                        <td>
                            <div class="item-preview">
                                <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : 'https://images.unsplash.com/photo-1525160354320-d8e92641c563?q=80&w=100' }}" class="item-img">
                                <span style="font-weight: 600;">{{ $unit->name }}</span>
                            </div>
                        </td>
                        <td><span class="category-tag">{{ $unit->category }}</span></td>
                        <td style="font-weight: 700;">Rp{{ number_format($unit->price, 0, ',', '.') }}</td>
                        <td>
                            @php 
                                $statusClass = $unit->status === 'Tersedia' ? 'status-active' : ($unit->status === 'Disewa' ? 'status-rented' : 'status-inactive');
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $unit->status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">Belum ada data unit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Newest Trips -->
        <div class="data-table-container">
            <div class="table-header">
                <h3 class="table-title"><i data-lucide="compass" style="width: 20px;"></i> Trip Terbaru</h3>
                <a href="/admin/trips" class="btn" style="color: var(--primary-orange); font-size: 0.85rem;">Lihat Semua</a>
            </div>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Destinasi</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTrips as $trip)
                    <tr>
                        <td>
                            <div class="item-preview">
                                <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=100' }}" class="item-img">
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 600;">{{ $trip->name }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $trip->destination }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="font-weight: 700;">Rp{{ number_format($trip->price, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="2" style="text-align: center; color: var(--text-muted); padding: 2rem;">Belum ada data trip.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
