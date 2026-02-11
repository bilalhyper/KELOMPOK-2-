@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('styles')
    <style>
        :root {
            --primary-orange: #FF7E3D;
            --primary-orange-hover: #e06d34;
            --bg-light: #1A1A1A;
            /* Dark Surface */
            --text-dark: #FFFFFF;
            /* White Text */
            --text-muted: #D1D1D1; /* Lighter grey for better visibility */
            --border-color: rgba(255, 255, 255, 0.1);
        }

        .status-badge-custom {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 400;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-diproses {
            background: rgba(54, 185, 204, 0.2);
            color: #36b9cc;
            border: 1px solid rgba(54, 185, 204, 0.3);
        }

        .status-selesai {
            background: rgba(28, 200, 138, 0.2);
            color: #1cc88a;
            border: 1px solid rgba(28, 200, 138, 0.3);
        }

        .status-dibatalkan {
            background: rgba(231, 74, 59, 0.2);
            color: #e74a3b;
            border: 1px solid rgba(231, 74, 59, 0.3);
        }

        .status-menunggu {
            background: rgba(246, 194, 62, 0.2);
            color: #f6c23e;
            border: 1px solid rgba(246, 194, 62, 0.3);
        }

        .admin-card {
            background: var(--bg-light);
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: none;
            overflow: hidden;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th {
            padding: 1.25rem 1.5rem;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: capitalize;
            border-bottom: 2px solid var(--border-color);
            background: transparent;
            text-align: left;
        }

        .admin-table td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-dark);
            font-size: 14px;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .order-id-label {
            font-family: 'Monaco', 'Consolas', monospace;
            font-weight: 500;
            color: var(--primary-orange);
            font-size: 14px;
        }

        .customer-name {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 2px;
        }

        .customer-info-sub {
            font-size: 14px;
            color: var(--text-muted);
        }

        .unit-display-name {
            font-weight: 600;
            color: var(--text-dark);
        }

        .unit-display-cat {
            font-size: 14px;
            color: var(--text-muted);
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
            background: rgba(92, 124, 250, 0.1);
            color: #5C7CFA;
        }

        .btn-view-lite:hover {
            background: #5C7CFA;
            color: white;
        }

        .btn-status-lite {
            background: rgba(255, 126, 61, 0.1);
            color: var(--primary-orange);
        }

        .btn-status-lite:hover {
            background: var(--primary-orange);
            color: white;
        }

        .filter-btn-custom {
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

        .filter-btn-custom:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border-color: var(--primary-orange);
        }

        .btn-reset-custom {
            color: var(--primary-orange);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
@endsection

@section('admin_content')
    <div class="page-header-custom mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form action="/admin/orders" method="GET" class="d-flex gap-2 align-items-center flex-wrap" id="filterForm">
                <div class="position-relative" style="width: 250px;">
                    <i data-lucide="search" class="position-absolute"
                        style="left: 10px; top: 50%; transform: translateY(-50%); width: 16px; color: var(--text-muted);"></i>
                    <input type="text" name="search" class="form-control" placeholder="Cari ID, Unit, atau Pelanggan..."
                        value="{{ request('search') }}"
                        style="padding-left: 35px; border-radius: 10px; border: 1px solid var(--border-color); background: var(--bg-light); color: var(--text-dark);">
                </div>

                <div class="dropdown">
                    <button class="filter-btn-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i data-lucide="filter" style="width: 16px;"></i>
                        {{ request('status') ?: 'Semua Status' }}
                    </button>
                    <ul class="dropdown-menu border-0 shadow-sm" style="border-radius: 12px;">
                        <li><a class="dropdown-item py-2" href="#" onclick="applyStatus('')">Semua Status</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applyStatus('Diproses')">Diproses</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applyStatus('Selesai')">Selesai</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applyStatus('Dibatalkan')">Dibatalkan</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applyStatus('Menunggu Pembayaran')">Menunggu</a>
                        </li>
                    </ul>
                    <input type="hidden" name="status" id="statusInput" value="{{ request('status') }}">
                </div>

                <div class="dropdown">
                    <button class="filter-btn-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i data-lucide="arrow-up-down" style="width: 16px;"></i>
                        {{ request('sort') == 'price_high' ? 'Harga Tertinggi' : (request('sort') == 'price_low' ? 'Harga Terendah' : 'Terbaru') }}
                    </button>
                    <ul class="dropdown-menu border-0 shadow-sm" style="border-radius: 12px;">
                        <li><a class="dropdown-item py-2" href="#" onclick="applySort('newest')">Terbaru</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applySort('oldest')">Terlama</a></li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applySort('price_high')">Harga Tertinggi</a>
                        </li>
                        <li><a class="dropdown-item py-2" href="#" onclick="applySort('price_low')">Harga Terendah</a></li>
                    </ul>
                    <input type="hidden" name="sort" id="sortInput" value="{{ request('sort') }}">
                </div>

                <a href="/admin/orders" class="btn-reset-custom">
                    <i data-lucide="rotate-ccw" style="width: 16px;"></i> Reset
                </a>

                <a href="{{ route('admin.orders.export') }}" class="filter-btn-custom text-decoration-none ms-auto">
                    <i data-lucide="download" style="width: 16px;"></i> Export Data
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

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 140px;">Order ID</th>
                        <th>Pelanggan</th>
                        <th>Unit/Trip</th>
                        <th>Periode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="order-table-body">
                    @forelse($orders as $order)
                        <tr>
                            <td><span class="order-id-label">#{{ $order->order_id }}</span></td>
                            <td>
                                <div class="customer-name">{{ $order->user ? $order->user->name : 'Guest' }}</div>
                                <div class="customer-info-sub">{{ $order->user ? $order->user->phone : '-' }}</div>
                            </td>
                            <td>
                                <div class="unit-display-name">{{ $order->unit_name }}</div>
                                <div class="unit-display-cat">{{ $order->category }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 500; font-size: 0.9rem; color: var(--text-dark);">
                                    {{ \Carbon\Carbon::parse($order->start_date)->format('d/m/Y') }}
                                </div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">
                                    {{ $order->end_date ? 's/d ' . \Carbon\Carbon::parse($order->end_date)->format('d/m/Y') : '-' }}
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-dark);">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $statusSlug = strtolower(str_replace(' ', '', $order->status));
                                    if ($statusSlug == 'menunggupembayaran')
                                        $statusSlug = 'menunggu';
                                @endphp
                                <span class="status-badge-custom status-{{ $statusSlug }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons justify-content-center">
                                    <button class="action-btn btn-view-lite" title="Detail Pesanan"
                                        onclick="showOrderDetail({{ json_encode($order->load('user')) }})">
                                        <i data-lucide="eye" style="width: 18px;"></i>
                                    </button>

                                    <div class="dropdown">
                                        <button class="action-btn btn-status-lite" data-bs-toggle="dropdown"
                                            title="Ubah Status">
                                            <i data-lucide="edit-3" style="width: 18px;"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm"
                                            style="border-radius: 12px;">
                                            <li><a class="dropdown-item py-2 small fw-500" href="#"
                                                    onclick="updateStatus({{ $order->id }}, 'Diproses')">Set Diproses</a></li>
                                            <li><a class="dropdown-item py-2 small fw-500" href="#"
                                                    onclick="updateStatus({{ $order->id }}, 'Selesai')">Set Selesai</a></li>
                                            <li><a class="dropdown-item py-2 small fw-500" href="#"
                                                    onclick="updateStatus({{ $order->id }}, 'Menunggu Pembayaran')">Set
                                                    Menunggu</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item py-2 small fw-500 text-danger" href="#"
                                                    onclick="updateStatus({{ $order->id }}, 'Dibatalkan')">Batalkan</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i data-lucide="package-x" class="mb-3" style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                <p class="text-muted">Belum ada pemesanan yang sesuai filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Modal --}}
    <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <div class="modal-header bg-dark text-white border-0 px-4 py-3">
                    <h5 class="modal-title fw-bold" id="detailId">ID Pesanan: #ORD-XXXXXX</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="detailBody">
                    <div class="row g-4">
                        {{-- Customer Info --}}
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted fw-bold small mb-3">Informasi Pelanggan</h6>
                            <div class="p-3 bg-light rounded-3">
                                <p class="mb-1 fw-bold text-dark" id="detailName">Nama: -</p>
                                <p class="mb-1 small" id="detailEmail">Email: -</p>
                                <p class="mb-1 small" id="detailPhone">Phone: -</p>
                                <p class="mb-1 small" id="detailKtp">KTP/SIM: -</p>
                                <hr class="my-2 opacity-10">
                                <p class="mb-0 small text-muted" id="detailAddress">Alamat: -</p>
                            </div>
                        </div>
                        {{-- Order Info --}}
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted fw-bold small mb-3">Rincian Pesanan</h6>
                            <div class="p-3 bg-light rounded-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small text-muted">Unit/Trip:</span>
                                    <span class="small fw-bold text-dark" id="detailUnit">-</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small text-muted">Kategori:</span>
                                    <span class="small fw-bold text-orange" id="detailCategory">-</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small text-muted">Tanggal Mulai:</span>
                                    <span class="small fw-bold text-dark" id="detailStart">-</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small text-muted">Tanggal Selesai:</span>
                                    <span class="small fw-bold text-dark" id="detailEnd">-</span>
                                </div>
                                <hr class="my-2 opacity-10">
                                <div class="d-flex justify-content-between mb-0">
                                    <span class="small text-muted">Metode Bayar:</span>
                                    <span class="small fw-bold text-dark" id="detailMethod">-</span>
                                </div>
                            </div>
                        </div>
                        {{-- Status & Summary --}}
                        <div class="col-12">
                            <div class="p-3 bg-dark text-white rounded-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="small opacity-75">Status Saat Ini:</span>
                                    <h5 class="mb-0 fw-bold" id="detailStatusText">-</h5>
                                </div>
                                <div class="text-end">
                                    <span class="small opacity-75">Total Pembayaran:</span>
                                    <h4 class="mb-0 fw-bold text-orange" id="detailTotal">-</h4>
                                </div>
                            </div>
                            <div id="detailReasonBox"
                                style="display: none; margin-top: 15px; padding: 15px; background: #fff5f5; border-radius: 12px; border: 1px solid #fee2e2;">
                                <span class="fw-bold text-danger d-block mb-1 small"
                                    style="text-transform: uppercase;">Alasan Pembatalan:</span>
                                <p id="detailReasonText" class="mb-0 small text-dark"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Admin Cancellation Reason Modal --}}
    <div class="modal fade" id="adminCancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
                <div class="modal-header bg-danger text-white border-0 px-4 py-3">
                    <h5 class="modal-title fw-bold">Konfirmasi Pembatalan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">Berikan alasan mengapa pesanan ini dibatalkan:</p>
                    <textarea id="adminCancelReason" class="form-control" rows="3"
                        placeholder="Contoh: Unit tidak tersedia, data tidak valid..."
                        style="border-radius: 12px; font-size: 0.9rem;"></textarea>
                    <input type="hidden" id="pendingCancelId">
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal"
                        style="border-radius: 10px; font-weight: 600;">Batal</button>
                    <button type="button" class="btn btn-danger" onclick="confirmAdminCancellation()"
                        style="border-radius: 10px; font-weight: 700; padding-left: 20px; padding-right: 20px;">Ya,
                        Batalkan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function showOrderDetail(order) {
            document.getElementById('detailId').textContent = 'ID Pesanan: #' + order.order_id;
            document.getElementById('detailName').textContent = 'Nama: ' + (order.user ? order.user.name : 'Guest');
            document.getElementById('detailEmail').textContent = 'Email: ' + (order.user ? order.user.email : '-');
            document.getElementById('detailPhone').textContent = 'Phone: ' + (order.user ? order.user.phone : '-');
            document.getElementById('detailKtp').textContent = 'KTP/SIM: ' + (order.user ? (order.user.id_number || '-') : '-');
            document.getElementById('detailAddress').textContent = 'Alamat: ' + (order.user ? (order.user.address || '-') : '-');

            document.getElementById('detailUnit').textContent = order.unit_name;
            document.getElementById('detailCategory').textContent = order.category;
            document.getElementById('detailStart').textContent = order.start_date;
            document.getElementById('detailEnd').textContent = order.end_date || '-';
            document.getElementById('detailMethod').textContent = order.payment_method || 'Cash';

            document.getElementById('detailStatusText').textContent = order.status;
            document.getElementById('detailTotal').textContent = 'Rp' + parseInt(order.total_price).toLocaleString('id-ID');

            // Manage Cancellation Reason Box
            const reasonBox = document.getElementById('detailReasonBox');
            if (order.status === 'Dibatalkan' && order.cancellation_reason) {
                reasonBox.style.display = 'block';
                document.getElementById('detailReasonText').textContent = order.cancellation_reason;
            } else {
                reasonBox.style.display = 'none';
            }

            const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
            modal.show();
        }

        function updateStatus(id, status) {
            if (status === 'Dibatalkan') {
                document.getElementById('pendingCancelId').value = id;
                document.getElementById('adminCancelReason').value = '';
                const cancelModal = new bootstrap.Modal(document.getElementById('adminCancelModal'));
                cancelModal.show();
                return;
            }

            if (!confirm(`Ubah status pesanan ke "${status}"?`)) return;
            submitStatusUpdate(id, status);
        }

        function confirmAdminCancellation() {
            const id = document.getElementById('pendingCancelId').value;
            const reason = document.getElementById('adminCancelReason').value;

            if (!reason.trim()) {
                alert('Silakan masukkan alasan pembatalan.');
                return;
            }

            submitStatusUpdate(id, 'Dibatalkan', reason);
        }

        function submitStatusUpdate(id, status, reason = '') {
            fetch(`/admin/orders/${id}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status, reason: reason })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Gagal memperbarui status: ' + (data.message || 'Error tidak diketahui'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi kesalahan jaringan.');
                });
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endsection