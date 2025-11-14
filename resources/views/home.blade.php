@extends('layouts.app')

@section('title', 'Home')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: url('{{ asset('images/panggungmpl.webp') }}') no-repeat center center fixed; /* Ganti sesuai nama foto kamu */
        background-size: cover;
        background-attachment: fixed;
        color: white;
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1; /* biar konten mengisi ruang tengah dan footer tetap di bawah */
    }

    /* ===== NAVBAR ===== */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: rgba(0, 0, 0, 0.7);
        padding: 15px 30px;
        font-size: 14px;
        backdrop-filter: blur(4px);
    }

    .navbar a {
        color: white;
        text-decoration: none;
        margin: 0 10px;
        font-weight: 500;
    }

    .navbar a:hover {
        text-decoration: underline;
    }

    /* ===== TITLE ===== */
    .title {
        text-align: center;
        margin-top: 60px;
        font-size: 22px;
        text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.6);
    }

    /* ===== GALLERY ===== */
    .gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        padding: 60px;
    }

    .card {
        position: relative;
        overflow: hidden;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
    }

    .card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .card-title {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 10px;
        background: rgba(0, 0, 0, 0.6);
        font-weight: 500;
        font-size: 15px;
        text-align: center;
        text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
    }

    /* ===== FOOTER ===== */
    footer {
        text-align: center;
        padding: 20px;
        background-color: rgba(0, 0, 0, 0.7);
        font-size: 13px;
        backdrop-filter: blur(4px);
        margin-top: auto; /* supaya selalu di paling bawah */
    }
</style>

<div class="navbar">
    <div>
        <a href="/">Home</a>
        <a href="/about">About</a>
    </div>
    <div>2301010073 - NIZAR ZULHADI (GANJIL)</div>
    
</div>

<main>
    <div class="title">
        <h2>TEAM - TEAM MPL INDONESIA </h2>
        <p>Dibuat oleh 2301010073 - NIZAR ZULHADI</p>
    </div>

    <div class="gallery">
        <div class="card">
            <img src="{{ asset('images/teamonic.jpg') }}" alt="onic">
            <div class="card-title">ONIC</div>
        </div>
        <div class="card">
            <img src="{{ asset('images/rrqhosi.jpg') }}" alt="arsenal">
            <div class="card-title">ARSENAL</div>
        </div>
        <div class="card">
            <img src="{{ asset('images/evos.jpg') }}" alt="psg">
            <div class="card-title">PSG</div>
        </div>
        <div class="card">
            <img src="{{ asset('images/alter.jpg') }}" alt="barca">
            <div class="card-title">BARCA</div>
        </div>
        <div class="card">
            <img src="{{ asset('images/dewa.jpg') }}" alt="madrid">
            <div class="card-title">MADRID</div>
        </div>
    </div>
</main>

<footer>
    © 2025 - Galeri Wisata Dunia | Dibuat untuk Tugas UTS Pemrograman Web
</footer>
@endsection