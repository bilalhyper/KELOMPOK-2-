@extends('layouts.admin')

@section('title', 'Halaman Laporan')
@section('page_title', 'Halaman Laporan')

@section('admin_content')
    <div class="page-actions">
        <a href="#" class="btn-tambah">Tambah Laporan</a>
    </div>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 25%;">Periode</th>
                    <th style="width: 25%;">Pendapatan</th>
                    <th style="width: 25%;">Total Order</th>
                    <th style="width: 25%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Januari 2026</td>
                    <td>Rp45.200.000</td>
                    <td>128</td>
                    <td>Selesai</td>
                </tr>
                {{-- Empty placeholder rows --}}
                @for ($i = 0; $i < 8; $i++)
                <tr>
                    <td style="height: 45px;">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
@endsection
