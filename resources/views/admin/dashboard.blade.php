@extends('layouts.admin')

@section('title', 'Halaman Dashboard')
@section('page_title', 'Halaman Dashboard')

@section('admin_content')
    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 20%;">Order ID</th>
                    <th style="width: 20%;">Pelanggan</th>
                    <th style="width: 20%;">Unit</th>
                    <th style="width: 20%;">Tanggal</th>
                    <th style="width: 20%;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#TRX-9821</td>
                    <td>Budi Santoso</td>
                    <td>Honda CRF 150</td>
                    <td>18 Jan 2026</td>
                    <td>Selesai</td>
                </tr>
                <tr>
                    <td>#TRX-9822</td>
                    <td>Siska Amelia</td>
                    <td>Jeep Wrangler</td>
                    <td>18 Jan 2026</td>
                    <td>Pending</td>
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
