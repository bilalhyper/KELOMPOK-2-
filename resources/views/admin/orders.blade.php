@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('styles')
<style>
    .admin-content-wrapper {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        padding-bottom: 2rem;
    }

    /* Category Cards Row */
    .category-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }

    .category-card {
        background: white;
        border: 1px solid #666; /* Thin dark border as in image */
        border-radius: 15px;
        height: 140px;
        display: flex;
        align-items: flex-start;
        padding: 1.2rem;
        font-size: 1.1rem;
        font-weight: 500;
        color: #000;
    }

    /* Section Container */
    .section-container {
        background: white;
        border: 1px solid #666;
        border-radius: 20px;
        padding: 2rem;
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 500;
        color: #000;
        margin-bottom: 2rem;
    }

    /* Custom Table Styles to match image */
    .custom-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    .custom-table th {
        text-align: center;
        padding: 1rem;
        font-size: 1.1rem;
        font-weight: 400;
        color: #333;
        border: none;
        border-bottom: 2px solid #999;
        background: transparent;
    }

    .custom-table td {
        padding: 1rem;
        font-size: 1.1rem;
        color: #000;
        border: none;
        border-bottom: 1px solid #ccc;
        background: transparent;
        text-align: center;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    /* Specific for Status Unit Buttons */
    .status-badge-container {
        display: flex;
        justify-content: center;
        gap: 2rem;
        align-items: center;
        width: 100%;
    }

    .badge-text, .btn-status-orange {
        width: 140px; /* Fixed width for both to ensure perfect centering */
        text-align: center;
        display: inline-block;
    }

    .badge-text {
        font-size: 1.1rem;
        color: #000;
        font-weight: 400;
    }

    .btn-status-orange {
        background: #f57c00;
        color: white;
        border: none;
        padding: 0.5rem 0; /* Padding top/bottom, width handles horizontal */
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
    }

    /* Bottom table specific */
    .bottom-table-container {
        min-height: 250px;
    }

    .bottom-table th {
        border-bottom: 2px solid #ccc;
    }
</style>
@endsection

@section('admin_content')
<div class="admin-content-wrapper">
    <!-- Top Row: Cards -->
    <div class="category-cards">
        <div class="category-card">Motor</div>
        <div class="category-card">Jeep</div>
        <div class="category-card"></div>
        <div class="category-card"></div>
    </div>

    <!-- Section: Status Unit -->
    <div class="section-container">
        <h3 class="section-title">Status Unit</h3>
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Unit</th>
                    <th style="width: 20%;">Jumlah Unit</th>
                    <th style="width: 40%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Trail Honda CRF 150</td>
                    <td>9</td>
                    <td>
                        <div class="status-badge-container">
                            <span class="badge-text">Tersedia</span>
                            <button class="btn-status-orange">Disewa</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Trail Yamaha WR155</td>
                    <td>5</td>
                    <td>
                        <div class="status-badge-container">
                            <button class="btn-status-orange">Tersedia</button>
                            <span class="badge-text">Disewa</span>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Jeep</td>
                    <td>4</td>
                    <td>
                        <div class="status-badge-container">
                            <span class="badge-text">Tersedia</span>
                            <button class="btn-status-orange">Disewa</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Section: Recent Orders (Bottom Table) -->
    <div class="section-container bottom-table-container">
        <table class="custom-table bottom-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Tomen</td>
                    <td>Trail Honda CRF 150</td>
                    <td>09/09/26</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Tukimah</td>
                    <td>Trail Honda CRF 150</td>
                    <td>09/09/26</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Rokim</td>
                    <td>Jeep</td>
                    <td>09/09/26</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Lucide icons are handled by layout
</script>
@endsection
