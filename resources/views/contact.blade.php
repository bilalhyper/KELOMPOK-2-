@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">KONTAK KAMI</span>
    </div>

    <main class="contact-wrapper">
        <div class="contact-header animate-fade">
            <h1>Hubungi Kami</h1>
            <p>Punya pertanyaan atau ingin booking langsung? Tim kami siap membantu Anda.</p>
        </div>

        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info-panel animate-fade">
                <div class="info-card">
                    <div class="info-icon">
                        <i data-lucide="map-pin"></i>
                    </div>
                    <div class="info-text">
                        <h3>Alamat</h3>
                        <p>Gadang Gg. 19 No.7, Gadang, Kec. Sukun, Kota Malang, Jawa Timur</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i data-lucide="phone"></i>
                    </div>
                    <div class="info-text">
                        <h3>Nomor HP / WhatsApp</h3>
                        <p>+62 877-8141-4321</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i data-lucide="mail"></i>
                    </div>
                    <div class="info-text">
                        <h3>Email</h3>
                        <p>trans19trip@gmail.com</p>
                    </div>
                </div>

                <div class="info-card">
                    <div class="info-icon">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="info-text">
                        <h3>Jam Operasional</h3>
                        <p>Senin - Minggu: 24 Jam</p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-panel animate-fade">
                <form class="premium-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" placeholder="Masukkan nama Anda">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" placeholder="Alamat email aktif">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Subjek</label>
                        <select>
                            <option>Tanya Sewa Trail</option>
                            <option>Booking Jeep Bromo</option>
                            <option>Paket Trip Wisata</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pesan</label>
                        <textarea rows="5" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..."></textarea>
                    </div>

                    <button type="button" class="btn-send-message">KIRIM PESAN</button>
                </form>
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        .contact-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 5% 6rem 5%;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .contact-header h1 {
            font-size: 3rem;
            font-weight: 800;
            color: #0A424D;
            margin-bottom: 1rem;
            text-transform: uppercase;
        }

        .contact-header p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 4rem;
            align-items: flex-start;
        }

        /* Info Panel */
        .contact-info-panel {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .info-card {
            display: flex;
            gap: 1.5rem;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: var(--transition);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .info-icon {
            width: 50px;
            height: 50px;
            background-color: #0A424D;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-text h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #0A424D;
        }

        .info-text p {
            color: #666;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        /* Form Panel */
        .contact-form-panel {
            background: #EDEDED;
            padding: 4rem;
            border-radius: 30px;
        }

        .premium-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .form-group label {
            font-weight: 700;
            font-size: 0.95rem;
            color: #0A424D;
            padding-left: 0.5rem;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 1.25rem 1.5rem;
            background: white;
            border: none;
            border-radius: 15px;
            font-size: 0.95rem;
            color: #333;
            outline: none;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
            transition: var(--transition);
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            box-shadow: 0 5px 20px rgba(10, 66, 77, 0.1);
        }

        .form-group textarea {
            resize: none;
        }

        .btn-send-message {
            margin-top: 1rem;
            background-color: #0A424D;
            color: white;
            border: none;
            padding: 1.25rem;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            letter-spacing: 1px;
            transition: var(--transition);
        }

        .btn-send-message:hover {
            filter: brightness(1.2);
            transform: scale(1.02);
        }

        @media (max-width: 992px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .contact-form-panel {
                padding: 2.5rem;
            }
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
