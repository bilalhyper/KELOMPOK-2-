@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('styles')
<style>
    .order-categories {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 2rem;
    }

    .category-card {
        background: white;
        border: 1px solid #999;
        border-radius: 20px;
        height: 180px;
        padding: 15px 20px;
        position: relative;
    }

    .category-card span {
        font-weight: 700;
        font-size: 1.1rem;
        color: #000;
    }

    .section-card {
        background: white;
        border: 1px solid #999;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 2rem;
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
        text-align: center;
        padding: 1rem;
        font-size: 1.1rem;
        font-weight: 400;
        color: #333;
        border-bottom: 2px solid #999;
        background: transparent !important;
        border-right: none !important;
        border-left: none !important;
        border-top: none !important;
    }

    .custom-table td {
        padding: 1rem;
        text-align: center;
        font-size: 1.1rem;
        border-bottom: 1px solid #999;
        background: transparent !important;
        border-right: none !important;
        border-left: none !important;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    .btn-status {
        display: inline-block;
        background: #f57c00;
        color: white;
        padding: 5px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .text-link {
        color: #333;
        text-decoration: none;
    }

    .text-link:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('admin_content')
    <div class="order-categories">
        <div class="category-card"><span>Motor</span></div>
        <div class="category-card"><span>Jeep</span></div>
        <div class="category-card"></div>
        <div class="category-card"></div>
    </div>

    <div class="section-card">
        <h3 class="section-title">Status Unit</h3>
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Unit</th>
                    <th style="width: 20%;">Jumlah Unit</th>
                    <th style="width: 40%;" colspan="2">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Trail Honda CRF 150</td>
                    <td>9</td>
                    <td>Tersedia</td>
                    <td><a href="#" class="btn-status">Disewa</a></td>
                </tr>
                <tr>
                    <td>Trail Yamaha WR155</td>
                    <td>5</td>
                    <td><a href="#" class="btn-status">Tersedia</a></td>
                    <td>Disewa</td>
                </tr>
                <tr>
                    <td>Jeep</td>
                    <td>4</td>
                    <td>Tersedia</td>
                    <td><a href="#" class="btn-status">Disewa</a></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="section-card">
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Nama</th>
                    <th style="width: 25%;">Jenis</th>
                    <th style="width: 25%;">Tanggal</th>
                    <th style="width: 25%;">Status</th>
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
@endsection
