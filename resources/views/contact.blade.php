@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="breadcrumbs">
        <a href="/">HOME</a>
        <i data-lucide="chevron-right"></i>
        <span class="breadcrumb-current">CONTACT</span>
    </div>

    <main class="contact-container">
        <h1 class="contact-title">CONTACT</h1>
        
        <form class="contact-form">
            <div class="form-group">
                <label>NAME</label>
                <input type="text" placeholder="">
            </div>

            <div class="form-group">
                <label>EMAIL</label>
                <input type="email" placeholder="">
            </div>

            <div class="form-group">
                <label>LOCATION</label>
                <input type="text" placeholder="">
            </div>

            <div class="form-group">
                <label>MESSEGE</label>
                <textarea rows="5"></textarea>
            </div>

            <button type="button" class="subscribe-btn">SUSCRIBE</button>
        </form>
    </main>
@endsection

@section('styles')
    <style>
        .contact-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 4rem 2rem;
            text-align: center;
            background: white !important;
        }

        .contact-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 3rem;
            color: var(--text);
        }

        .contact-form {
            text-align: left;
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
            font-weight: 700;
            color: #6366f1; /* Purple color from image */
            font-size: 1.1rem;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 1.5px solid #818cf8; /* Light purple border */
            border-radius: 99px;
            font-size: 1rem;
            outline: none;
            background: #fff;
            transition: var(--transition);
        }

        .form-group textarea {
            border-radius: 20px;
            resize: none;
        }

        .form-group input:focus, .form-group textarea:focus {
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .subscribe-btn {
            margin-top: 1rem;
            width: 100%;
            padding: 1.2rem;
            background: #e0e7ff; /* Very light purple */
            color: #4f46e5; /* Deeper purple text */
            border: none;
            border-radius: 99px;
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: var(--transition);
            letter-spacing: 1px;
        }

        .subscribe-btn:hover {
            background: #c7d2fe;
            transform: translateY(-2px);
        }
    </style>
@endsection
