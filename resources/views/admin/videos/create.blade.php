@extends('layouts.admin')

@section('title', 'Tambah Video')

@section('admin_content')
    <div class="container-fluid" style="max-width: 800px;">
        <div class="card shadow-sm border-0" style="border-radius: 15px; padding: 2rem;">
            <h2 class="h4 mb-4" style="font-weight: 700;">Tambah Video Baru</h2>

            <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Judul Video</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Bromo Midnight Expedition"
                        required style="border-radius: 10px; padding: 0.7rem 1rem;">
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Kategori</label>
                        <input type="text" name="category" class="form-control" placeholder="Contoh: Petualangan, Tutorial"
                            style="border-radius: 10px; padding: 0.7rem 1rem;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Durasi</label>
                        <input type="text" name="duration" class="form-control" placeholder="Contoh: 08:24"
                            style="border-radius: 10px; padding: 0.7rem 1rem;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">URL Video (YouTube/Link)</label>
                    <input type="text" name="video_url" class="form-control"
                        placeholder="https://www.youtube.com/watch?v=..." required
                        style="border-radius: 10px; padding: 0.7rem 1rem;">
                    <p class="text-muted small mt-1">Masukkan URL video yang akan diputar saat tombol play diklik.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label" style="font-weight: 600;">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Ceritakan sedikit tentang video ini..."
                        style="border-radius: 10px; padding: 0.7rem 1rem;"></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Thumbnail Video</label>
                        <input type="file" name="thumbnail" accept="image/*"
                            class="form-control @error('thumbnail') is-invalid @enderror"
                            style="border-radius: 10px; padding: 0.7rem 1rem;">
                        @error('thumbnail')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <p class="text-muted small mt-1">Gunakan gambar dengan aspek rasio 16:9.</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-weight: 600;">Urutan Tampil (Order)</label>
                        <input type="number" name="order" class="form-control" value="0"
                            style="border-radius: 10px; padding: 0.7rem 1rem;">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured">
                        <label class="form-check-label" for="is_featured" style="font-weight: 600;">Set sebagai Video Utama
                            (Featured)</label>
                        <p class="text-muted small">Akan muncul sebagai kartu besar di halaman Video.</p>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_highlight" value="1" id="is_highlight">
                        <label class="form-check-label" for="is_highlight" style="font-weight: 600;">Tampilkan di Highlight
                            Homepage</label>
                        <p class="text-muted small">Akan muncul di slider "Video Highlight" di Beranda.</p>
                    </div>
                </div>

                <div class="d-flex gap-2 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-4"
                        style="background: #FF5D02; border: none; border-radius: 10px; font-weight: 600;">Simpan
                        Video</button>
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-light px-4"
                        style="border-radius: 10px; font-weight: 600;">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection