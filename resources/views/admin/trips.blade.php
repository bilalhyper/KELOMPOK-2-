@extends('layouts.admin')

@section('title', 'Halaman Trip Wisata')
@section('page_title', 'Halaman Trip Wisata')

@section('admin_content')
    <div class="page-actions">
        <a href="#" class="btn-tambah">Tambah Trip</a>
    </div>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Banner</th>
                    <th style="width: 20%;">Nama Paket</th>
                    <th style="width: 20%;">Destinasi</th>
                    <th style="width: 20%;">Harga</th>
                    <th style="width: 20%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Tour Bromo</td>
                    <td>Sunrise Trip</td>
                    <td>Batu/Bromo</td>
                    <td>Rp500.000</td>
                    <td>Aktif</td>
                </tr>
                {{-- Empty placeholder rows --}}
                @for ($i = 0; $i < 7; $i++)
                <tr>
                    <td style="height: 45px;">&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
@endsection
