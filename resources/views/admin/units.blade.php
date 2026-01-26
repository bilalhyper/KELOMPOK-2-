@extends('layouts.admin')

@section('title', 'Halaman Unit Rental')
@section('page_title', 'Halaman Unit Rental')

@section('admin_content')
    <div class="page-actions">
        <a href="{{ route('admin.units.create') }}" class="btn-tambah">Tambah Unit</a>
    </div>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">Nama</th>
                    <th style="width: 15%;">Kategori</th>
                    <th style="width: 20%;">Gambar</th>
                    <th style="width: 15%;">Harga</th>
                    <th style="width: 15%;">Status</th>
                    <th style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($units as $unit)
                <tr>
                    <td>{{ $unit->name }}</td>
                    <td>{{ $unit->category }}</td>
                    <td>
                        @if($unit->image_path)
                            <img src="{{ asset('storage/' . $unit->image_path) }}" alt="Unit Image" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span style="color:#ccc;">No Image</span>
                        @endif
                    </td>
                    <td>Rp{{ number_format($unit->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-badge {{ $unit->status == 'Ready' ? 'status-success' : 'status-warning' }}">
                            {{ $unit->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.units.edit', $unit) }}" style="margin-right: 10px; color: blue;">Edit</a>
                        <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none; border:none; color:red; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($units->isEmpty())
                <tr>
                    <td colspan="6">Belum ada data unit.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection
