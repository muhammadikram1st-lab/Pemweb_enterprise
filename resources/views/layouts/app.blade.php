<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inaklug - Konsultan Pendidikan Internasional')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Ubuntu:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        /* ====== GAYA GLOBAL ====== */
        body {
            font-family: "Poppins", sans-serif;
            scroll-behavior: smooth;
            background-color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            margin-top: 100px;
        }

        /* ====== NAVBAR ====== */
        .navbar {
            background: linear-gradient(to right, #46074E, #197BD0);
            opacity: 0.95;
            padding: 1rem 2rem;
        }

        .navbar-brand img { height: 45px; }

        .navbar-nav { gap: 20px; }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 12px;
            transition: color 0.3s;
        }
        .nav-link:hover { color: #ffd700 !important; }

        .search-bar {
            display: flex;
            align-items: center;
            background: transparent;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            padding: 3px 10px;
            width: 200px;
            color: #fff;
            margin-left: 20px;
        }

        .search-bar input {
            background: transparent;
            border: none;
            outline: none;
            color: #fff;
            flex: 1;
            padding-left: 5px;
            font-size: 0.9rem;
        }

        .search-bar input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-bar button {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            cursor: pointer;
        }

        .btn-daftar {
            background: #276194;
            color: #fff;
            border-radius: 500px;
            padding: 8px 10px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            margin-left: 10px;
            margin-right: 10px;
        }
        .btn-daftar:hover {
            background: #0e3f69;
            color: #fff;
        }

        /* === PEMBATAS (GARIS DI ATAS HUBUNGI KAMI) === */
        .divider-hubungi {
            border: none;
            border-top: 1px solid #ccc;
            width: 90%;
            margin: 0px auto 0 auto;
        }

        /* === HUBUNGI KAMI SECTION === */
        #hubungi {
            padding: 50px 0 80px 0;
            margin-top: 20px; 
            text-align: center;
            color: #333;
        }

        .contact-info {
            margin-bottom: 3rem;
            padding: 0 15px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-group-contact {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .btn-lokasi {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(to right, #46074E, #197BD0);
            transition: opacity 0.3s ease;
            text-decoration: none;
        }

        .btn-lokasi:hover {
            opacity: 0.9;
            color: #fff;
        }

        .btn-pesan {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            color: #4b0082;
            background: 
                linear-gradient(#fff, #fff) padding-box, 
                linear-gradient(to right, #46074E, #197BD0) border-box; 
            border: 2px solid transparent; 
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-pesan:hover {
            background: linear-gradient(to right, #46074E, #197BD0);
            color: #fff;
            border-color: transparent;
        }

        /* === FOOTER === */
        footer {
            background: linear-gradient(to right, #46074E, #197BD0);
            color: #fff;
            text-align: center;
            padding: 30px 0; 
            margin-top: auto;
            font-size: 0.9rem; 
        }

        footer .container {
            padding: 0 15px;
            width: 100%;
        }

        footer .container-fluid {
            max-width: 1400px; 
            margin: 0 auto; 
        }

        /* Responsive */
        @media (max-width: 768px) {
            .btn-daftar { margin-top: 10px; }
            .search-bar { width: 150px; }
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('image/inaklug.png') }}" alt="INAKLUG Logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navmenu">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="{{ url('/tentangkami') }}" class="nav-link">Tentang Kami</a></li>
                    <li class="nav-item"><a href="{{ url('/layanankami') }}" class="nav-link">Layanan Kami</a></li>
                    <li class="nav-item"><a href="{{ url('/artikel') }}" class="nav-link">Artikel</a></li>
                    <li class="nav-item"><a href="{{ url('/hubungi') }}" class="nav-link">Hubungi Kami</a></li>
                </ul>
            </div>

            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item">
                    <form class="search-bar" action="{{ url('/search') }}" method="GET">
                        <button type="submit"><i class="fa fa-search"></i></button>
                        <input type="text" name="query" placeholder="Ketik pencarian..." required>
                    </form>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <button class="btn-daftar">DAFTAR ON-LINE</button>
                </li>
            </ul>
        </div>
    </nav>

    {{-- Konten Halaman --}}
    <main>
        @yield('content')
    </main>

    {{-- Garis Pembatas --}}
    <hr class="divider-hubungi">

    
    {{-- Hubungi Kami Section --}}

    @unless (Request::is('hubungi'))
    {{-- Section Hubungi Kami --}}
    <section id="hubungi">
        <div class="container">
            <h2 class="fw-bold mb-3">HUBUNGI KAMI</h2>
            <h5 class="text-uppercase mb-3" style="color:#444;">KANTOR PUSAT</h5>
            <div class="contact-info">
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
                <p>Phone: (+62 21) 398 38706 &nbsp;&nbsp; Fax: (+62 21) 316 1701</p>
                <p>Hotline: +6281519040071 / +62811998167</p>
            </div>
            <div class="btn-group-contact">
                <a href="https://maps.app.goo.gl/Uwz6fgKQwjZPkYqD8" target="_blank" class="btn-lokasi">
                    LOKASI KAMI
                </a>
                <a href="{{ url('/hubungi') }}" class="btn-pesan">
                    KIRIM PESAN
                </a>
            </div>
        </div>
    </section>
@endunless



    {{-- Footer --}}
    <footer>
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} INAKLUG - Konsultan Pendidikan Internasional. All Rights Reserved.</p>
        </div>
    </footer>

    {{-- Script --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
