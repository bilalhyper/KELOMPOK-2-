@extends('layouts.admin')

@section('title', 'Manajemen Video')

@section('styles')
<style>
    :root {
        --primary-orange: #FF5D02;
        --border-color: #F1F2F4;
        --bg-light: #F8F9FA;
    }
    .video-img-thumb {
        width: 100px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    .status-badge {
        padding: 0.3rem 0.6rem;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
    }
    .status-active { background: #E7F9F0; color: #20C997; }
    .status-inactive { background: #F8F9FA; color: #ADB5BD; }
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
    }
    .btn-edit-lite { background: #F0F4FF; color: #5C7CFA; }
    .btn-edit-lite:hover { background: #5C7CFA; color: white; }
    .btn-delete-lite { background: #FFF0F0; color: #FF6B6B; }
    .btn-delete-lite:hover { background: #FF6B6B; color: white; }
</style>
@endsection

@section('admin_content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-nowrap gap-3">
    <h1 class="h3 mb-0 text-gray-800">Video Adventure</h1>
    
    <div class="d-flex gap-2 align-items-center flex-wrap">
        <form action="{{ route('admin.videos.index') }}" method="GET" class="d-flex gap-2 align-items-center" id="filterForm">
            <div class="position-relative" style="width: 250px;">
                <i data-lucide="search" class="position-absolute" style="left: 10px; top: 50%; transform: translateY(-50%); width: 16px; color: #888;"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari video..." value="{{ request('search') }}" style="padding-left: 35px; border-radius: 10px;">
            </div>

            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" style="border-radius: 10px; background: white;">
                    <i data-lucide="filter" class="me-1" style="width: 16px; display: inline-block;"></i>
                    Urutkan
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="applySort('order_asc')">Urutan Terkecil</a></li>
                    <li><a class="dropdown-item" href="#" onclick="applySort('order_desc')">Urutan Terbesar</a></li>
                    <li><a class="dropdown-item" href="#" onclick="applySort('title_asc')">Judul (A-Z)</a></li>
                    <li><a class="dropdown-item" href="#" onclick="applySort('title_desc')">Judul (Z-A)</a></li>
                </ul>
                <input type="hidden" name="sort" id="sortInput" value="{{ request('sort') }}">
            </div>

            <a href="{{ route('admin.videos.index') }}" class="text-primary text-decoration-none fw-bold small">
                <i data-lucide="rotate-ccw" style="width: 14px; display: inline-block;"></i> Reset
            </a>
        </form>

        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary ms-3" style="background: var(--primary-orange); border: none; border-radius: 10px; padding: 0.6rem 1.2rem; font-weight: 600;">
            <i data-lucide="plus" style="width: 18px; margin-right: 5px;"></i> Tambah Video
        </a>
    </div>
</div>

<script>
    function applySort(val) {
        document.getElementById('sortInput').value = val;
        document.getElementById('filterForm').submit();
    }
</script>

<div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table align-middle mb-0" style="min-width: 800px;">
            <thead class="bg-light">
                <tr>
                    <th style="padding: 1.25rem; font-size: 15px; font-weight: 700;">Thumbnail</th>
                    <th style="font-size: 15px; font-weight: 700;">Judul Video</th>
                    <th style="text-align: center; font-size: 15px; font-weight: 700;">Featured</th>
                    <th style="text-align: center; font-size: 15px; font-weight: 700;">Highlight</th>
                    <th style="text-align: center; font-size: 15px; font-weight: 700;">Order</th>
                    <th style="text-align: center; font-size: 15px; font-weight: 700;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($videos as $video)
                <tr>
                    <td style="padding: 1.25rem;">
                        @if($video->thumbnail_path)
                            <img src="{{ asset('storage/' . $video->thumbnail_path) }}" class="video-img-thumb" alt="Thumbnail">
                        @else
                            <div class="video-img-thumb d-flex align-items-center justify-content-center bg-light text-muted">
                                <i data-lucide="video" style="width: 24px;"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $video->title }}</div>
                        <div style="font-size: 14px; color: #888; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $video->video_url }}</div>
                    </td>
                    <td style="text-align: center;">
                        @if($video->is_featured)
                            <span class="status-badge status-active">Featured</span>
                        @else
                            <span class="status-badge status-inactive">-</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($video->is_highlight)
                            <span class="status-badge status-active">Highlight Home</span>
                        @else
                            <span class="status-badge status-inactive">-</span>
                        @endif
                    </td>
                    <td style="text-align: center; font-weight: 600;">{{ $video->order }}</td>
                    <td>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('admin.videos.edit', $video) }}" class="action-btn btn-edit-lite" title="Edit">
                                <i data-lucide="pencil" style="width: 16px;"></i>
                            </a>
                            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn btn-delete-lite" title="Hapus">
                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i data-lucide="video-off" style="width: 48px; height: 48px; opacity: 0.2; margin-bottom: 1rem;"></i>
                        <p>Belum ada video yang ditambahkan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
