@extends('layouts.app')

@section('title', 'Profil Saya - Trans19 Adventure')

@section('content')
<div class="profile-dashboard-new">
    {{-- Hero Section --}}
    <section class="profile-hero-section">
        <div class="container-custom">
            <div class="hero-flex">
                <div class="avatar-wrapper">
                    <div class="avatar-main-orange">
                        @auth
                            <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}</span>
                        @else
                            <span>JD</span>
                        @endauth
                    </div>
                    <div class="avatar-camera">
                        <i data-lucide="camera"></i>
                    </div>
                </div>
                <div class="hero-text-box">
                    <h1 class="user-display-name">{{ Auth::user()->name ?? 'John Doe' }}</h1>
                    <p class="user-display-email">{{ Auth::user()->email ?? 'john.doe@email.com' }}</p>
                    
                    <div class="premium-badge-pill">
                        <i data-lucide="star" class="star-icon-small"></i>
                        <span>Member Premium</span>
                    </div>

                    <div class="hero-stats-row">
                        <div class="hero-stat-item">
                            <span class="stat-value-big">{{ $totalOrders }}</span>
                            <span class="stat-label-small">Total Pesanan</span>
                        </div>
                        <div class="hero-stat-item">
                            <span class="stat-value-big">{{ $completedOrders }}</span>
                            <span class="stat-label-small">Selesai</span>
                        </div>
                        <div class="hero-stat-item">
                            <div class="rating-flex-hero">
                                <i data-lucide="star" class="star-yellow-fill"></i>
                                <span class="stat-value-big">4.9</span>
                            </div>
                            <span class="stat-label-small">Rating</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Dashboard Body --}}
    <div class="container-custom dashboard-layout-grid">
        {{-- Sidebar Card --}}
        <aside class="sidebar-dashboard-card">
            <nav class="sidebar-menu-new">
                <a href="/profile/edit" class="menu-item-new {{ Request::is('profile/edit') ? 'active' : '' }}">
                    <span class="menu-icon">👤</span>
                    <span class="menu-text">Profil Saya</span>
                </a>
                <a href="/history" class="menu-item-new {{ Request::is('history') ? 'active' : '' }}">
                    <span class="menu-icon">📦</span>
                    <span class="menu-text">Riwayat Pesanan</span>
                </a>
            </nav>
            
            <form action="{{ route('logout') }}" method="POST" class="logout-form-sidebar">
                @csrf
                <button type="submit" class="logout-btn-card">
                    <span class="logout-square">■</span>
                    <span>Keluar</span>
                </button>
            </form>
        </aside>

        {{-- Main Content --}}
        <main class="dashboard-main-content">
            <h2 class="dashboard-title">Profil Saya</h2>
            <p class="dashboard-subtitle">Kelola informasi pribadi Anda</p>

            {{-- Personal Info Card --}}
            <div class="premium-form-card">
                <div class="card-header-form">
                    <i data-lucide="user" class="icon-header-purple"></i>
                    <h3>Informasi Pribadi</h3>
                </div>

                @if (session('success'))
                    <div style="background-color: rgba(40, 167, 69, 0.1); border: 1px solid #28a745; color: #72cc85; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;">
                        <i data-lucide="check-circle" style="width: 18px;"></i> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div style="background-color: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545; color: #ff868f; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach ($errors->all() as $error)
                                <li style="display: flex; align-items: center; gap: 8px;"><i data-lucide="alert-circle" style="width: 16px;"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" class="profile-edit-form">
                    @csrf
                    <div class="form-row-grid">
                        <div class="form-group-custom">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="form-group-custom">
                            <label>Email (Tidak bisa diubah)</label>
                            <input type="email" value="{{ $user->email }}" placeholder="Email" disabled style="opacity: 0.6; cursor: not-allowed;">
                        </div>
                    </div>

                    <div class="form-row-grid">
                        <div class="form-group-custom">
                            <label>Nomor HP</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="form-group-custom">
                            <label>Tanggal Lahir</label>
                            <div class="input-with-icon">
                                <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label>Alamat Lengkap</label>
                        <textarea name="address" placeholder="Alamat Lengkap" rows="4">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="form-row-grid">
                        <div class="form-group-custom">
                            <label>Nomor KTP/SIM</label>
                            <input type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}" placeholder="Masukkan nomor identitas">
                        </div>
                        <div class="form-group-custom">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="custom-select-dark">
                                <option value="" disabled {{ !old('gender', $user->gender) ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ old('gender', $user->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('gender', $user->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions-edit">
                        <button type="submit" class="btn-submit-orange">
                            <i data-lucide="save"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Documents Section - MATCHING IMAGE --}}
            <div class="premium-form-card document-section-card">
                <div class="card-header-form">
                    <i data-lucide="file-text" class="icon-header-white"></i>
                    <h3>Dokumen</h3>
                </div>

                <div class="document-items-container">
                    {{-- KTP Card --}}
                    <div class="doc-item-box">
                        <div class="doc-icon-wrapper">
                            <img src="https://em-content.zobj.net/source/apple/391/identification-card_1faaa.png" alt="ID Card" class="doc-emoji">
                        </div>
                        <div class="doc-info-wrapper">
                            <h4 class="doc-title-main">KTP/Identitas</h4>
                            <p class="doc-subtitle-text">Upload KTP atau identitas resmi lainnya</p>
                            <button class="btn-upload-doc">
                                <i data-lucide="upload-cloud"></i>
                                Upload KTP
                            </button>
                        </div>
                    </div>

                    {{-- SIM Card --}}
                    <div class="doc-item-box">
                        <div class="doc-icon-wrapper">
                            <img src="https://em-content.zobj.net/source/apple/391/automobile_1f697.png" alt="Car" class="doc-emoji">
                        </div>
                        <div class="doc-info-wrapper">
                            <h4 class="doc-title-main">SIM (Opsional)</h4>
                            <p class="doc-subtitle-text">Upload SIM untuk verifikasi tambahan</p>
                            <button class="btn-upload-doc">
                                <i data-lucide="upload-cloud"></i>
                                Upload SIM
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    /* Force Body Background */
    body {
        background-color: #0A0A0A !important;
    }

    /* Hide Global Elements - RESTORED */
    /* .navbar-main, footer {
        display: none !important;
    } */

    .profile-dashboard-new {
        background-color: #0A0A0A;
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        padding-top: 0; /* Space to navbar removed */
        padding-bottom: 80px;
    }

    /* Hero Section matching Profile */
    .profile-hero-section {
        background: linear-gradient(rgba(31, 22, 19, 0.85), rgba(31, 22, 19, 0.85)), url('{{ asset('images/hero-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        height: 60vh;
        display: flex;
        align-items: center;
        margin-bottom: 40px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
    }
    
    .profile-hero-section .container-custom {
        margin-left: 0;
        margin-right: auto;
    }

    .hero-flex {
        display: flex;
        align-items: center;
        gap: 40px;
    }

    .avatar-wrapper {
        position: relative;
        flex-shrink: 0;
    }

    .avatar-main-orange {
        width: 150px;
        height: 150px;
        background-color: #FF7E3D;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        font-weight: 800;
        color: #fff;
        box-shadow: 0 0 30px rgba(255, 126, 61, 0.4);
    }

    .avatar-camera {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #FF7E3D;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #111;
        color: #fff;
    }

    .avatar-camera i {
        width: 18px;
        height: 18px;
    }

    .hero-text-box .user-display-name {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 4px;
        letter-spacing: -0.5px;
    }

    .hero-text-box .user-display-email {
        color: #888;
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    .premium-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1.5px solid #10b981;
        color: #10b981;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.95rem;
        font-weight: 700;
        margin-bottom: 30px;
    }

    .premium-badge-pill i {
        width: 16px;
        height: 16px;
        fill: #fbbf24;
        color: #fbbf24;
    }

    .hero-stats-row {
        display: flex;
        gap: 40px;
    }

    .hero-stat-item {
        display: flex;
        flex-direction: column;
    }

    .stat-value-big {
        font-size: 2rem;
        font-weight: 800;
        color: #FF7E3D;
        line-height: 1;
        margin-bottom: 5px;
    }

    .stat-label-small {
        color: #888;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .rating-flex-hero {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .star-yellow-fill {
        color: #fbbf24;
        fill: #fbbf24;
        width: 28px;
        height: 28px;
    }

    .container-custom {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 4%;
    }

    .dashboard-layout-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 40px;
        align-items: start;
    }

    /* Sidebar Card */
    .sidebar-dashboard-card {
        background: #111;
        border-radius: 20px;
        padding: 25px;
        border: 1px solid rgba(255,255,255,0.05);
        position: sticky;
        top: 50px;
    }

    .sidebar-menu-new {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 30px;
    }

    .menu-item-new {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 14px 20px;
        border-radius: 14px;
        text-decoration: none;
        color: #999;
        font-weight: 700;
        transition: 0.3s;
    }

    .menu-item-new:hover {
        background: rgba(255,255,255,0.03);
        color: #fff;
    }

    .menu-item-new.active {
        background: #FF7E3D;
        color: #fff;
    }

    .menu-icon {
        font-size: 1.3rem;
    }

    .logout-btn-card {
        width: 100%;
        background: transparent;
        border: 1px solid #ef4444;
        color: #ef4444;
        padding: 12px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .logout-btn-card:hover {
        background: rgba(239, 68, 68, 0.1);
    }

    /* Main Content */
    .dashboard-main-content {
        background-color: #0A0A0A;
    }

    .dashboard-title {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .dashboard-subtitle {
        color: #777;
        margin-bottom: 35px;
        font-size: 1.1rem;
    }

    /* Premium Form Card - MATCHING IMAGE */
    .premium-form-card {
        background: #111;
        border-radius: 24px;
        border: 1px solid rgba(255,255,255,0.05);
        padding: 40px;
    }

    .card-header-form {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 35px;
        border-bottom: 1px solid rgba(255,255,255,0.03);
        padding-bottom: 20px;
    }

    .card-header-form h3 {
        font-size: 1.3rem;
        font-weight: 800;
        margin: 0;
    }

    .icon-header-purple {
        color: #a78bfa;
        width: 24px;
        height: 24px;
    }

    .icon-header-white {
        color: #fff;
        width: 24px;
        height: 24px;
    }

    .document-section-card {
        margin-top: 30px;
    }

    .document-items-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .doc-item-box {
        background: #181818;
        border: 1px solid #333;
        border-radius: 18px;
        padding: 25px;
        display: flex;
        gap: 25px;
        align-items: flex-start;
        transition: 0.3s;
    }

    .doc-item-box:hover {
        border-color: rgba(255, 126, 61, 0.3);
        background: #1c1c1c;
    }

    .doc-icon-wrapper {
        width: 60px;
        height: 60px;
        background: #222;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .doc-emoji {
        width: 32px;
        height: 32px;
    }

    .doc-info-wrapper {
        flex: 1;
    }

    .doc-title-main {
        font-size: 1.15rem;
        font-weight: 800;
        margin-bottom: 5px;
        color: #fff;
    }

    .doc-subtitle-text {
        color: #888;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .btn-upload-doc {
        background: transparent;
        border: 1px solid #FF7E3D;
        color: #FF7E3D;
        padding: 10px 25px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-upload-doc:hover {
        background: #FF7E3D;
        color: #fff;
        box-shadow: 0 5px 15px rgba(255, 126, 61, 0.2);
    }

    .btn-upload-doc i {
        width: 18px;
        height: 18px;
    }

    .profile-edit-form {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .form-row-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-group-custom {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .form-group-custom label {
        font-size: 0.95rem;
        font-weight: 700;
        color: #eee;
    }

    .form-group-custom input, 
    .form-group-custom textarea,
    .custom-select-dark {
        background: #181818;
        border: 1px solid #333;
        color: #fff;
        padding: 14px 20px;
        border-radius: 14px;
        font-size: 1rem;
        transition: 0.3s;
        outline: none;
    }

    .form-group-custom input:focus, 
    .form-group-custom textarea:focus,
    .custom-select-dark:focus {
        border-color: #FF7E3D;
        background: #1f1f1f;
    }

    .input-with-icon {
        position: relative;
    }

    .input-with-icon input {
        width: 100%;
        padding-right: 50px;
    }

    .input-icon-right {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #555;
    }

    .custom-select-dark {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 20px center;
        background-size: 18px;
    }

    .form-actions-edit {
        margin-top: 15px;
    }

    .btn-submit-orange {
        background: #FF7E3D;
        color: #fff;
        border: none;
        padding: 15px 35px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit-orange:hover {
        transform: translateY(-3px);
        filter: brightness(1.1);
        box-shadow: 0 10px 20px rgba(255, 126, 61, 0.2);
    }

    .btn-submit-orange i {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 1024px) {
        .dashboard-layout-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .form-row-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>
@endsection
