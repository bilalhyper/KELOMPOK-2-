@extends('layouts.admin')

@section('title', 'Halaman Trip Wisata')
@section('page_title', 'Halaman Trip Wisata')

@section('admin_content')
    <div class="page-actions">
        <a href="{{ route('admin.trips.create') }}" class="btn-tambah">Tambah Trip</a>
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
                @foreach($trips as $trip)
                <tr>
                    <td>
                        @if($trip->banner_path)
                            <img src="{{ asset('storage/' . $trip->banner_path) }}" alt="Banner" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span style="color:#ccc;">No Image</span>
                        @endif
                    </td>
                    <td>{{ $trip->name }}</td>
                    <td>{{ $trip->destination }}</td>
                    <td>Rp{{ number_format($trip->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-badge {{ $trip->status == 'Aktif' ? 'status-success' : 'status-warning' }}">
                            {{ $trip->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.trips.edit', $trip) }}" style="margin-right: 10px; color: blue;">Edit</a>
                        <form action="{{ route('admin.trips.destroy', $trip) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:red; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($trips->isEmpty())
                <tr>
                    <td colspan="6">Belum ada data trip.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
