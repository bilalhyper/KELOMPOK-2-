@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Halaman Dashboard')

@section('styles')
<style>
    /* Override canvas padding for dashboard to allow full-width header */
    .canvas-area {
        padding: 0 !important;
    }

    .dashboard-header {
        background-color: #0a4044;
        height: 180px;
        position: relative;
        padding: 2rem 2.5rem;
    }

    .stats-overlay {
        position: absolute;
        bottom: -60px;
        left: 2.5rem;
        right: 2.5rem;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .stat-card-custom {
        background: #f0f0ff; /* Light bluish/lavender */
        border-radius: 16px;
        padding: 1.5rem;
        height: 160px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        color: #000;
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .stat-card-custom:hover {
        transform: translateY(-5px);
    }

    .stat-card-custom.empty {
        background: #ffffff;
        border: 1px solid #e0e0e0;
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .stat-card-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }

    .stat-card-value {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .stat-card-footer {
        font-size: 0.95rem;
        font-weight: 500;
    }

    .stat-icon-box {
        color: #000;
    }

    /* Main Dashboard Content */
    .dashboard-body {
        padding: 100px 2.5rem 3rem 2.5rem;
        background-color: #ffffff;
    }

    .dashboard-section {
        background: #ffffff;
        border: 1px solid #dcdcdc;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #000;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table th {
        text-align: left;
        padding: 1rem 0;
        font-weight: 600;
        color: #666;
        border-bottom: 1.5px solid #eee;
        font-size: 1rem;
    }

    .custom-table td {
        padding: 1.2rem 0;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
        font-size: 1rem;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    /* Status Badges */
    .status-btn {
        width: 100px;
        padding: 0.6rem 0;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        display: inline-block;
    }

    .status-btn.active {
        background-color: #ff7e1a;
        color: white;
        box-shadow: 0 4px 10px rgba(255, 126, 26, 0.2);
    }

    .status-btn.inactive {
        background-color: transparent;
        color: #333;
    }

    .status-btn.inactive:hover {
        background-color: rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('admin_content')
    {{-- ... header and stats remain same ... --}}
    <div class="dashboard-header">
        <div class="stats-overlay">
            <a href="/admin/units?category=trail" class="stat-card-custom">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-title">Trail</div>
                        <div class="stat-card-value">120</div>
                    </div>
                    <div class="stat-icon-box">
                        <i data-lucide="bike" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
                <div class="stat-card-footer">
                    Disewa 2
                </div>
            </a>

            <a href="/admin/units?category=jeep" class="stat-card-custom" style="background: #efebff;">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-title">Jeep</div>
                        <div class="stat-card-value">120</div>
                    </div>
                    <div class="stat-icon-box">
                        <i data-lucide="car" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
                <div class="stat-card-footer">
                    Disewa 2
                </div>
            </a>

            <div class="stat-card-custom empty"></div>
            <div class="stat-card-custom empty"></div>
        </div>
    </div>

    <div class="dashboard-body">
        <!-- Status Unit Section -->
        <div class="dashboard-section">
            <h3 class="section-title">Status Unit</h3>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 40%; text-align: center;">Unit</th>
                        <th style="width: 30%; text-align: center;">Jumlah Unit</th>
                        <th style="width: 30%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody id="unit-status-body">
                    <tr>
                        <td style="text-align: center;">Trail Honda CRF 150</td>
                        <td style="text-align: center;">9</td>
                        <td style="display: flex; justify-content: center; align-items: center; gap: 15px; border-bottom: 1px solid #f0f0f0;">
                            <button class="status-btn inactive" onclick="toggleStatus(this)">Tersedia</button>
                            <button class="status-btn active" onclick="toggleStatus(this)">Disewa</button>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Trail Yamaha WR155</td>
                        <td style="text-align: center;">5</td>
                        <td style="display: flex; justify-content: center; align-items: center; gap: 15px; border-bottom: 1px solid #f0f0f0;">
                            <button class="status-btn active" onclick="toggleStatus(this)">Tersedia</button>
                            <button class="status-btn inactive" onclick="toggleStatus(this)">Disewa</button>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Jeep</td>
                        <td style="text-align: center;">4</td>
                        <td style="display: flex; justify-content: center; align-items: center; gap: 15px; border-bottom: none;">
                            <button class="status-btn inactive" onclick="toggleStatus(this)">Tersedia</button>
                            <button class="status-btn active" onclick="toggleStatus(this)">Disewa</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Recent Activity Section -->
        <div class="dashboard-section">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th style="width: 30%; text-align: center;">Nama</th>
                        <th style="width: 30%; text-align: center;">Jenis</th>
                        <th style="width: 20%; text-align: center;">Tanggal</th>
                        <th style="width: 20%; text-align: center;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">Tomen</td>
                        <td style="text-align: center;">Trail Honda CRF 150</td>
                        <td style="text-align: center;">09/09/26</td>
                        <td style="text-align: center;"></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Tukimah</td>
                        <td style="text-align: center;">Trail Honda CRF 150</td>
                        <td style="text-align: center;">09/09/26</td>
                        <td style="text-align: center;"></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">Rokim</td>
                        <td style="text-align: center;">Jeep</td>
                        <td style="text-align: center;">09/09/26</td>
                        <td style="text-align: center;"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function toggleStatus(btn) {
        const parent = btn.parentElement;
        const buttons = parent.querySelectorAll('.status-btn');
        
        buttons.forEach(b => {
            b.classList.remove('active');
            b.classList.add('inactive');
        });
        
        btn.classList.add('active');
        btn.classList.remove('inactive');
    }
</script>
@endsection
