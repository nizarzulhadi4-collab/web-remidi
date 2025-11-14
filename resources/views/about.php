@extends('layouts.app')

@section('title', 'About')

@section('content')
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: url('{{ asset('images/stadion.webp') }}') no-repeat center center fixed;
        background-size: cover;
        color: white;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: rgba(0, 0, 0, 0.7);
        padding: 15px 30px;
        font-size: 14px;
    }

    .navbar a {
        color: white;
        text-decoration: none;
        margin: 0 10px;
    }

    .navbar a:hover {
        text-decoration: underline;
    }

    .title {
        text-align: center;
        margin-top: 40px;
        font-size: 22px;
        font-weight: 600;
    }

    .profile-section {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 40px;
        flex-wrap: wrap;
        padding: 60px;
    }

    .card {
        width: 350px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(12px);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .card img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.8);
    }

    .card h3 {
        margin-top: 15px;
        font-weight: 600;
    }

    .card small {
        color: #ddd;
        display: block;
        margin-bottom: 15px;
    }

    .bio {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        padding: 15px;
        font-size: 13px;
        text-align: left;
    }

    footer {
        text-align: center;
        padding: 20px;
        background-color: rgba(0, 0, 0, 0.7);
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        font-size: 13px;
    }
</style>

<div class="navbar">
    <div>
        <a href="/">Home</a>
        <a href="/about">About</a>
    </div>
    <div>2301010073 - NIZAR ZULHADI (GANJIL)</div>
</div>

<div class="title">
    <h2>Halaman ini dibuat oleh: 2301010073 - NIZAR ZULHADI (GANJIL)</h2>
</div>

<div class="profile-section">
    <div class="card">
        <img src="{{ asset('images/madrid.jpg') }}" alt="nizar">
        <h3>NIZAR ZULHADI</h3>
        <small>2301010073</small>
        <div class="bio">
            <strong>BIO</strong><br>
            FANS MADRID
        </div>
    </div>

    <div class="card">
        <img src="{{ asset('images/madrid.jpg') }}" alt="nizar">
        <h3>NIZAR ZULHADI</h3>
        <small>2301010073</small>
        <div class="bio">
            <strong>BIO</strong><br>
            FANS MADRID
        </div>
    </div>
</div>

<footer>
    © 2025 - About Page | Dibuat untuk tugas UTS Pemrograman Web
</footer>
@endsection