@extends('layouts.admin')

@section('title', 'Halaman Pemesanan')
@section('page_title', 'Halaman Pemesanan')

@section('admin_content')
    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Nama</th>
                    <th style="width: 20%;">Jenis</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 20%;">Total</th>
                    <th style="width: 20%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <span class="status-badge status-success">Lunas</span>
                    </td>
                </tr>
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <span class="status-badge status-success">Lunas</span>
                    </td>
                </tr>
                <tr>
                    <td>Adit</td>
                    <td>Trail</td>
                    <td>03/01/26</td>
                    <td>Rp250.000</td>
                    <td>
                        <span class="status-badge status-success">Lunas</span>
                    </td>
                </tr>
                {{-- Empty placeholder rows to match general design --}}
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
