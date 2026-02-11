@extends('layouts.admin')

@section('title', 'Dashboard')

@section('admin_content')

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i data-lucide="download" class="me-1" style="width: 14px; display: inline-block;"></i> Generate Report
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Trail</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_trail'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i data-lucide="bike" class="text-gray-300" style="width: 2rem; height: 2rem;"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-white">
                        <span class="text-warning font-weight-bold">{{ $stats['rented_trail'] }}</span> unit sedang disewa
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings (Annual) Card Example -->
        <div class="col-xl col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Jeep</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_jeep'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i data-lucide="car" class="text-gray-300" style="width: 2rem; height: 2rem;"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-white">
                        <span class="text-warning font-weight-bold">{{ $stats['rented_jeep'] }}</span> unit sedang disewa
                    </div>
                </div>
            </div>
        </div>

        <!-- Trips Card Example -->
        <div class="col-xl col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Trip Wisata
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_trip'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i data-lucide="map" class="text-gray-300" style="width: 2rem; height: 2rem;"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-white">Destinasi Seru</div>
                </div>
            </div>
        </div>

        <!-- Video Card Example -->
        <div class="col-xl col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Video
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_video'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i data-lucide="video" class="text-gray-300" style="width: 2rem; height: 2rem;"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-white">Review & Highlight</div>
                </div>
            </div>
        </div>

        <!-- Pending Requests Card Example -->
        <div class="col-xl col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_orders'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i data-lucide="shopping-bag" class="text-gray-300" style="width: 2rem; height: 2rem;"></i>
                        </div>
                    </div>
                    <div class="mt-2 text-xs text-white">Menunggu Konfirmasi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Bar Chart Example</h6>
                </div>
                <div class="card-body" style="overflow-x: auto; padding-bottom: 20px;">
                    <div class="chart-bar" style="position: relative; height:40vh; min-width: 1200px;">
                        <canvas id="myBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div
                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Unit Terbaru</h6>
                    <div class="dropdown no-arrow">
                        <a href="/admin/units" class="btn btn-sm btn-primary shadow-sm" style="font-size: 0.8rem;">Lihat Semua</a>
                    </div>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered w-100">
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
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $unit->image_path ? asset('storage/' . $unit->image_path) : asset('images/trail-unit.jpg') }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                            <span class="fw-bold text-dark">{{ $unit->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $unit->category }}</span></td>
                                    <td class="fw-bold">Rp{{ number_format($unit->price, 0, ',', '.') }}</td>
                                    <td>
                                        @php 
                                            $status = strtolower($unit->status);
                                            $statusClass = 'status-maintenance';
                                            if($status == 'ready' || $status == 'tersedia') $statusClass = 'status-ready';
                                            if($status == 'disewa' || $status == 'rented') $statusClass = 'status-rented';
                                        @endphp
                                        <span class="status-badge-custom {{ $statusClass }}">{{ $unit->status }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center p-4">Belum ada data unit.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div
                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Trip Terbaru</h6>
                    <div class="dropdown no-arrow">
                        <a href="/admin/trips" class="btn btn-sm btn-primary shadow-sm" style="font-size: 0.8rem;">Lihat Semua</a>
                    </div>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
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
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $trip->banner_path ? asset('storage/' . $trip->banner_path) : asset('images/paket-trip.jpg') }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $trip->name }}</span>
                                                <small class="text-muted">{{ $trip->destination }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">Rp{{ number_format($trip->price, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="2" class="text-center p-4">Belum ada data trip.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Set new default font family and font color to mimic Bootstrap's default styling
    Chart.defaults.font.family = 'Nunito, -apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
    Chart.defaults.color = '#858796';

    function number_format(number, decimals, dec_point, thousands_sep) {
        // *     example: number_format(1234.56, 2, ',', ' ');
        // *     return: '1 234,56'
        number = (number + '').replace(',', '').replace(' ', '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function(n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }

    // Bar Chart Example
    var ctx = document.getElementById("myBarChart");
    var myBarChart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: @json($chartLabels),
          datasets: [{
            label: "Revenue",
            backgroundColor: "#FF7E3D", // Orange
            hoverBackgroundColor: "#e06d34",
            borderColor: "#FF7E3D",
            data: @json($chartData),
          }],
        },
        options: {
          maintainAspectRatio: false,
          layout: {
            padding: {
              left: 10,
              right: 25,
              top: 25,
              bottom: 0
            }
          },
          scales: {
            x: {
              grid: {
                display: false,
                drawBorder: false
              },
              ticks: {
                maxTicksLimit: 12,
                color: '#D1D1D1'
              },
              maxBarThickness: 25,
            },
            y: {
              ticks: {
                min: 0,
                max: 15000,
                maxTicksLimit: 5,
                padding: 10,
                color: '#D1D1D1',
                // Include a dollar sign in the ticks
                callback: function(value, index, values) {
                  return 'Rp' + number_format(value);
                }
              },
              grid: {
                color: "rgba(255, 255, 255, 0.1)",
                zeroLineColor: "rgba(255, 255, 255, 0.1)",
                drawBorder: false,
                borderDash: [2],
                zeroLineBorderDash: [2]
              }
            },
          },
          plugins: {
              legend: {
                  display: false
              },
              tooltip: {
                titleMarginBottom: 10,
                titleColor: '#fff',
                titleFont: {
                  size: 14,
                },
                backgroundColor: "#333",
                bodyColor: "#fff",
                borderColor: '#555',
                borderWidth: 1,
                padding: 15,
                displayColors: false,
                caretPadding: 10,
                callbacks: {
                  label: function(tooltipItem, chart) {
                    var datasetLabel = tooltipItem.dataset.label || '';
                    return datasetLabel + ': Rp' + number_format(tooltipItem.raw);
                  }
                }
              },
          }
        }
    });
</script>
@endsection

@section('styles')
<style>
    :root {
        --primary-orange: #FF7E3D;
        --bg-light: #1A1A1A; /* Dark Surface */
        --text-dark: #FFFFFF; /* White Text */
        --text-muted: #D1D1D1; /* Lighter grey for better visibility */
        --border-color: rgba(255, 255, 255, 0.1);
    }

    /* Additional tweak for font-weight classes that might be missing in default bootstrap 5 if not using SCSS but using CDN */
    .text-xs { font-size: 14px; }
    .no-gutters { margin-right: 0; margin-left: 0; }
    .no-gutters > .col, .no-gutters > [class*="col-"] { padding-right: 0; padding-left: 0; }
    
    .card {
        background-color: var(--bg-light) !important;
        border: 1px solid var(--border-color) !important;
    }

    .text-gray-800 {
        color: var(--text-dark) !important;
    }

    .text-gray-300 {
        color: var(--text-muted) !important;
        opacity: 0.3;
    }

    .table {
        color: var(--text-dark);
        border-color: var(--border-color);
    }

    .table thead th {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border-color);
        background: transparent;
    }
    
    .table tbody td {
        font-size: 14px;
        color: var(--text-dark);
        border-bottom: 1px solid var(--border-color);
        background: transparent;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #fff;
    }

    .h5 { font-size: 14px; } 

    .status-badge-custom {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    /* Dark Mode Status Badges */
    .status-ready { background: rgba(32, 201, 151, 0.2); color: #20C997; border: 1px solid rgba(32, 201, 151, 0.3); }
    .status-rented { background: rgba(255, 146, 43, 0.2); color: #FF922B; border: 1px solid rgba(255, 146, 43, 0.3); }
    .status-maintenance { background: rgba(134, 142, 150, 0.2); color: #adb5bd; border: 1px solid rgba(134, 142, 150, 0.3); }

    /* Dropdown overrides */
    .dropdown-menu {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
    }
    .dropdown-item {
        color: var(--text-dark);
    }
    .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

</style>
@endsection
