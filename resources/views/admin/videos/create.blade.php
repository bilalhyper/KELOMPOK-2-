@extends('layouts.admin')

@section('title', 'Tambah Video')

@section('admin_content')
    <div class="container-fluid" style="max-width: 800px;">
        <div class="card shadow-sm border-0"
            style="border-radius: 15px; padding: 2rem; background-color: var(--bg-light); border: 1px solid var(--border-color) !important; color: var(--text-dark);">
            <h2 class="h4 mb-4" style="font-weight: 700; color: var(--text-dark);">Tambah Video Baru</h2>

            <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Judul Video</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Bromo Midnight Expedition"
                        required
                        style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Kategori</label>
                        <input type="text" name="category" class="form-control" placeholder="Contoh: Petualangan, Tutorial"
                            style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Durasi</label>
                        <input type="text" name="duration" class="form-control" placeholder="Contoh: 08:24"
                            style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600; color: var(--text-muted);">URL Video
                        (YouTube/Link)</label>
                    <input type="text" name="video_url" class="form-control"
                        placeholder="https://www.youtube.com/watch?v=..." required
                        style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                    <p class="text-muted small mt-1" style="color: var(--text-muted) !important;">Masukkan URL video yang
                        akan diputar saat tombol play diklik.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Ceritakan sedikit tentang video ini..."
                        style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);"></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Thumbnail
                            Video</label>
                        <input type="file" name="thumbnail" accept="image/*"
                            class="form-control @error('thumbnail') is-invalid @enderror"
                            style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                        @error('thumbnail')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <p class="text-muted small mt-1" style="color: var(--text-muted) !important;">Gunakan gambar dengan
                            aspek rasio 16:9.</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600; color: var(--text-muted);">Urutan Tampil
                            (Order)</label>
                        <input type="number" name="order" class="form-control" value="0"
                            style="border-radius: 10px; padding: 0.7rem 1rem; background-color: var(--bg-light); border-color: var(--border-color); color: var(--text-dark);">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                            style="background-color: var(--bg-light); border-color: var(--border-color);">
                        <label class="form-check-label" for="is_featured"
                            style="font-weight: 600; color: var(--text-muted);">Set sebagai Video Utama
                            (Featured)</label>
                        <p class="text-muted small" style="color: var(--text-muted) !important;">Akan muncul sebagai kartu
                            besar di halaman Video.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_highlight" value="1" id="is_highlight"
                            style="background-color: var(--bg-light); border-color: var(--border-color);">
                        <label class="form-check-label" for="is_highlight"
                            style="font-weight: 600; color: var(--text-muted);">Tampilkan di Highlight
                            Homepage</label>
                        <p class="text-muted small" style="color: var(--text-muted) !important;">Akan muncul di slider
                            "Video Highlight" di Beranda.</p>
                    </div>
                </div>

                <div class="d-flex gap-2 pt-3 border-top" style="border-color: var(--border-color) !important;">
                    <button type="submit" class="btn btn-primary px-4"
                        style="background: #FF5D02; border: none; border-radius: 10px; font-weight: 600;">Simpan
                        Video</button>
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-light px-4"
                        style="border-radius: 10px; font-weight: 600; background-color: transparent; border: 1px solid var(--border-color); color: var(--text-muted);">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection