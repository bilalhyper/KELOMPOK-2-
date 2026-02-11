@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')
@section('page_title', 'Laporan Pendapatan')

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

        .report-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card-modern {
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: 20px;
            box-shadow: none;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            border: 1px solid var(--border-color);
        }

        .stat-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-income {
            background: rgba(32, 201, 151, 0.2);
            color: #20C997;
        }

        .icon-orders {
            background: rgba(92, 124, 250, 0.1);
            color: #5C7CFA;
        }

        .icon-avg {
            background: rgba(255, 146, 43, 0.2);
            color: #FF922B;
        }

        .stat-info-box h3 {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 4px;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-info-box .value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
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

        .income-amount {
            font-weight: 600;
            color: var(--text-dark);
        }

        .order-count {
            font-weight: 600;
            color: var(--primary-orange);
        }

        .month-badge {
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .month-badge i {
            color: var(--text-muted);
        }

        .action-bar-reports {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 1.5rem;
        }

        .btn-export-report {
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-dark);
            transition: 0.2s;
        }

        .btn-export-report:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border-color: var(--primary-orange);
        }
    </style>
@endsection

@section('admin_content')
    {{-- Summary Stats --}}
    <div class="report-stats-grid">
        @php
            $overallIncome = $monthlyReports->sum('total_income');
            $overallOrders = $monthlyReports->sum('total_orders');
            $avgPerOrder = $overallOrders > 0 ? $overallIncome / $overallOrders : 0;
        @endphp
        <div class="stat-card-modern">
            <div class="stat-icon-box icon-income">
                <i data-lucide="banknote" style="width: 28px; height: 28px;"></i>
            </div>
            <div class="stat-info-box">
                <h3>Total Pendapatan</h3>
                <div class="value">Rp{{ number_format($overallIncome, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="stat-card-modern">
            <div class="stat-icon-box icon-orders">
                <i data-lucide="package" style="width: 28px; height: 28px;"></i>
            </div>
            <div class="stat-info-box">
                <h3>Total Pesanan</h3>
                <div class="value">{{ number_format($overallOrders, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="stat-card-modern">
            <div class="stat-icon-box icon-avg">
                <i data-lucide="trending-up" style="width: 28px; height: 28px;"></i>
            </div>
            <div class="stat-info-box">
                <h3>Rata-rata / Order</h3>
                <div class="value">Rp{{ number_format($avgPerOrder, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="action-bar-reports" style="align-items: center; gap: 1rem;">
        <div style="font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
            <div style="width: 8px; height: 8px; background: #20C997; border-radius: 50%; box-shadow: 0 0 5px #20C997;"></div>
            Terhubung dengan Midtrans
        </div>
        <a href="{{ route('admin.reports.export') }}" class="btn-export-report text-decoration-none">
            <i data-lucide="download" style="width: 18px;"></i>
            Export PDF Laporan
        </a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 300px;">Periode Bulan</th>
                        <th>Total Pesanan</th>
                        <th>Pendapatan Kotor</th>
                        <th style="text-align: right;">Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monthlyReports as $report)
                        <tr>
                            <td>
                                <div class="month-badge">
                                    <i data-lucide="calendar" style="width: 18px;"></i>
                                    {{ \Carbon\Carbon::create($report->year, $report->month, 1)->translatedFormat('F Y') }}
                                </div>
                            </td>
                            <td>
                                <span class="order-count">{{ $report->total_orders }} Pesanan</span>
                            </td>
                            <td>
                                <span class="income-amount">Rp{{ number_format($report->total_income, 0, ',', '.') }}</span>
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.reports.details', ['year' => $report->year, 'month' => $report->month]) }}"
                                    class="text-primary text-decoration-none fw-600 small">
                                    Lihat Transaksi <i data-lucide="chevron-right"
                                        style="width: 14px; display: inline-block;"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i data-lucide="line-chart" style="width: 48px; height: 48px; opacity: 0.1;" class="mb-3"></i>
                                <p class="text-muted">Belum ada data pendapatan yang tercatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection