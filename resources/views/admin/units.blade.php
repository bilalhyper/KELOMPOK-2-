@extends('layouts.admin')

@section('title', 'Halaman Unit Rental')
@section('page_title', 'Halaman Unit Rental')

@section('admin_content')
    <div class="page-actions">
        <a href="#" class="btn-tambah">Tambah Unit</a>
    </div>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Nama</th>
                    <th style="width: 20%;">Kode</th>
                    <th style="width: 20%;">Harga</th>
                    <th style="width: 20%;">Status</th>
                    <th style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Trail A</td>
                    <td>TR01</td>
                    <td>Rp250.000</td>
                    <td>Ready</td>
                    <td>Lunas</td>
                </tr>
                <tr>
                    <td>Jeep B</td>
                    <td>JP02</td>
                    <td>Rp550.000</td>
                    <td>Pakai</td>
                    <td>Lunas</td>
                </tr>
                {{-- Empty placeholder rows --}}
                @for ($i = 0; $i < 6; $i++)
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
