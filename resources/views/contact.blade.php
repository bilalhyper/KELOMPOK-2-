@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <div class="breadcrumbs">
        <a href="/">Home</a>
        <i data-lucide="chevron-right"></i>
        <a href="{{ request()->fullUrl() }}" class="breadcrumb-current">Hubungi Kami</a>
    </div>

    <main class="contact-page">
        <div class="contact-container">
            <h1 class="page-title">Pesan Kami</h1>

            <form class="contact-form">
                <div class="form-group">
                    <label for="name">NAME</label>
                    <input type="text" id="name" name="name" class="form-control">
                </div>

                <div class="form-group">
                    <label for="email">EMAIL</label>
                    <input type="email" id="email" name="email" class="form-control">
                </div>

                <div class="form-group">
                    <label for="location">LOCATION</label>
                    <input type="text" id="location" name="location" class="form-control">
                </div>

                <div class="form-group">
                    <label for="message">MESSEGE</label>
                    <textarea id="message" name="message" class="form-control" rows="6"></textarea>
                </div>

                <button type="submit" class="subscribe-btn">SUSCRIBE</button>
            </form>
        </div>
    </main>
@endsection

@section('styles')
    <style>
        .contact-page {
            background-color: #0A0A0A;
            padding: 2rem 0 5rem 0;
            display: flex;
            justify-content: center;
        }

        .contact-container {
            width: 100%;
            max-width: 600px;
            padding: 0 5%;
        }

        .page-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 2.5rem;
            letter-spacing: 1px;
        }

        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 1.1rem;
            font-weight: 700;
            color: #FF7E3D;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1.5rem;
            border: 2px solid #333;
            border-radius: 20px;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
            background: #181818;
            color: #fff;
        }

        .form-control:focus {
            box-shadow: 0 0 12px rgba(255, 126, 61, 0.2);
            border-color: #FF7E3D;
        }

        textarea.form-control {
            border-radius: 20px;
            resize: none;
        }

        .breadcrumbs {
            padding: 2rem 5% 1rem 3%;
            background: #0A0A0A;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        .breadcrumbs a { color: #888; text-decoration: none; transition: 0.3s; }
        .breadcrumbs a:hover { color: var(--booking-orange); }
        .breadcrumbs i { width: 14px; height: 14px; color: #828282; }
        .breadcrumb-current { color: #F1780F !important; }

        .subscribe-btn {
            background-color: #FF7E3D;
            color: #fff;
            border: none;
            padding: 1rem;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 1rem;
            transition: all 0.3s ease;
            letter-spacing: 1px;
        }

        .subscribe-btn:hover {
            filter: brightness(1.2);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(10, 66, 77, 0.3);
        }

        /* Mobile */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
                margin-bottom: 2rem;
            }
            .form-group label {
                font-size: 1rem;
            }
            .subscribe-btn {
                font-size: 1.1rem;
                padding: 1rem;
            }
            .contact-container {
                padding: 0 8%;
            }
        }
    </style>
@endsection
