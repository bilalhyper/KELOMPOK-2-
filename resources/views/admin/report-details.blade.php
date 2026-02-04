@extends('layouts.admin')

@section('title', 'Rincian Transaksi - ' . $monthName)
@section('page_title', 'Rincian Transaksi - ' . $monthName)

@section('styles')
<style>
    :root {
        --primary-orange: #FF5D02;
        --bg-light: #F8F9FA;
        --text-dark: #2D3436;
        --text-muted: #8E95A2;
        --border-color: #F1F2F4;
    }

    .back-btn-box {
        margin-bottom: 2rem;
    }

    .btn-back-report {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--text-muted);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.2s;
        background: white;
        padding: 8px 16px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
    }

    .btn-back-report:hover {
        color: var(--primary-orange);
        border-color: var(--primary-orange);
        background: #FFF5F0;
    }

    .summary-card-mini {
        background: white;
        padding: 1.5rem;
        border-radius: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid rgba(0,0,0,0.02);
    }

    .mini-stat-item {
        text-align: center;
        flex: 1;
    }

    .mini-stat-item:not(:last-child) {
        border-right: 1px solid var(--border-color);
    }

    .mini-stat-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        display: block;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .mini-stat-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-dark);
    }

    .admin-card {
        background: white;
        border-radius: 24px;
        border: none;
        box-shadow: 0 4px 25px rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-table th {
        padding: 1.25rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--text-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--bg-light);
        background: #fdfdfd;
    }

    .admin-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--bg-light);
        color: var(--text-dark);
        font-size: 0.95rem;
    }

    .order-id-pill {
        background: #F0F4FF;
        color: #5C7CFA;
        padding: 4px 12px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.8rem;
        font-family: monospace;
    }

    .customer-info {
        display: flex;
        flex-direction: column;
    }

    .customer-name {
        font-weight: 700;
        font-size: 0.95rem;
    }

    .customer-meta {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .unit-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: var(--text-dark);
    }

    .price-text {
        font-weight: 800;
        color: var(--primary-orange);
    }

    .status-final {
        background: #E7F9F0;
        color: #20C997;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
</style>
@endsection

@section('admin_content')
    <div class="back-btn-box">
        <a href="{{ route('admin.reports') }}" class="btn-back-report">
            <i data-lucide="chevron-left" style="width: 18px;"></i>
            Kembali ke Laporan
        </a>
    </div>

    <div class="summary-card-mini">
        <div class="mini-stat-item">
            <span class="mini-stat-label">Periode</span>
            <span class="mini-stat-value">{{ $monthName }}</span>
        </div>
        <div class="mini-stat-item">
            <span class="mini-stat-label">Total Transaksi</span>
            <span class="mini-stat-value">{{ $orders->count() }} Order</span>
        </div>
        <div class="mini-stat-item">
            <span class="mini-stat-label">Total Pendapatan</span>
            <span class="mini-stat-value">Rp{{ number_format($orders->sum('total_price'), 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Unit / Trip</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>
                            <span class="order-id-pill">{{ $order->order_id }}</span>
                        </td>
                        <td>
                            <div class="customer-info">
                                <span class="customer-name">{{ $order->user->name ?? 'Guest User' }}</span>
                                <span class="customer-meta">{{ $order->user->phone ?? '-' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="unit-badge">
                                @if($order->category == 'Trail')
                                    <span>🏍️</span>
                                @elseif($order->category == 'Jeep')
                                    <span>🚙</span>
                                @else
                                    <span>🎒</span>
                                @endif
                                {{ $order->unit_name }}
                            </div>
                        </td>
                        <td>
                            <span class="text-muted small">
                                {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y') }}
                            </span>
                        </td>
                        <td>
                            <span class="price-text">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="status-final">
                                <i data-lucide="check-circle" style="width: 12px;"></i>
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
