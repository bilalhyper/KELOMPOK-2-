@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('styles')
<style>
    .order-status-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
    }

    .order-status-btn {
        width: 80px;
        padding: 0.4rem 0;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
    }

    /* Active States */
    .order-status-btn.active-lunas {
        background-color: #28a745; /* Green */
        color: white;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.2);
    }

    .order-status-btn.active-belum {
        background-color: #dc3545; /* Red */
        color: white;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }

    /* Inactive States */
    .order-status-btn.inactive {
        background-color: transparent;
        color: #666;
    }

    .order-status-btn.inactive:hover {
        background-color: rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('admin_content')
    <div class="page-header-custom mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form action="/admin/orders" method="GET" class="d-flex gap-2 align-items-center flex-wrap" id="filterForm">
                <div class="position-relative" style="width: 250px;">
                    <i data-lucide="search" class="position-absolute" style="left: 10px; top: 50%; transform: translateY(-50%); width: 16px; color: #888;"></i>
                    <input type="text" name="search" class="form-control" placeholder="Cari unit..." value="{{ request('search') }}" style="padding-left: 35px; border-radius: 10px;">
                </div>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="border-radius: 10px; background: white;">
                        <i data-lucide="filter" class="me-1" style="width: 16px; display: inline-block;"></i>
                        {{ request('status') ?: 'Status' }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="applyStatus('')">Semua Status</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applyStatus('Lunas')">Lunas</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applyStatus('Belum')">Belum Lunas</a></li>
                    </ul>
                    <input type="hidden" name="status" id="statusInput" value="{{ request('status') }}">
                </div>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="border-radius: 10px; background: white;">
                        Urutkan
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="applySort('newest')">Terbaru</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applySort('oldest')">Terlama</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applySort('price_high')">Harga Tertinggi</a></li>
                        <li><a class="dropdown-item" href="#" onclick="applySort('price_low')">Harga Terendah</a></li>
                    </ul>
                    <input type="hidden" name="sort" id="sortInput" value="{{ request('sort') }}">
                </div>

                <a href="/admin/orders" class="text-primary text-decoration-none fw-bold small">
                    <i data-lucide="rotate-ccw" style="width: 14px; display: inline-block;"></i> Reset
                </a>
            </form>
        </div>
    </div>

    <script>
        function applyStatus(val) {
            document.getElementById('statusInput').value = val;
            document.getElementById('filterForm').submit();
        }
        function applySort(val) {
            document.getElementById('sortInput').value = val;
            document.getElementById('filterForm').submit();
        }
    </script>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Unit/Trip</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th style="text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody id="order-table-body">
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->user ? $order->user->name : 'Guest' }}</td>
                    <td>{{ $order->unit_name }} <br> <small class="text-muted">{{ $order->category }}</small></td>
                    <td>{{ \Carbon\Carbon::parse($order->start_date)->format('d/m/y') }}</td>
                    <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <div class="order-status-container">
                            <button class="order-status-btn {{ $order->status == 'Lunas' ? 'active-lunas' : 'inactive' }}" onclick="updateStatus({{ $order->id }}, 'Lunas')">Lunas</button>
                            <button class="order-status-btn {{ $order->status == 'Belum' ? 'active-belum' : 'inactive' }}" onclick="updateStatus({{ $order->id }}, 'Belum')">Belum</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">Belum ada pemesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
<script>
    function toggleOrderStatus(btn, type) {
        const container = btn.parentElement;
        const buttons = container.querySelectorAll('.order-status-btn');
        
        buttons.forEach(b => {
            b.classList.remove('active-lunas', 'active-belum');
            b.classList.add('inactive');
        });
        
        btn.classList.remove('inactive');
        if (type === 'lunas') {
            btn.classList.add('active-lunas');
        } else {
            btn.classList.add('active-belum');
        }
    }
</script>
@endsection
