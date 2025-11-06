<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inaklug - Konsultan Pendidikan Internasional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Ubuntu:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        /* === GLOBAL STYLES & LAYOUT === */
        body {
            font-family: "Poppins", sans-serif;
            scroll-behavior: smooth;
            background-color: #fff;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            /* Margin top untuk main content setelah navbar fixed-top */
            margin-top: 100px; 
        }

        /* === NAVBAR & SEARCH BAR === */
        .navbar {
            background: linear-gradient(to right, #46074E, #197BD0);
            padding: 1rem 2rem;
            border-radius: 0 0 0px 0px;
            opacity: 90%;
        }

        .navbar-brand img {
            height: 45px;
        }

        .navbar-nav {
            margin-left: 40px; 
            gap: 20px; 
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 12px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #ffd700 !important;
        }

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
            background: #276194ff;
            color: #fff;
            border-radius: 500px;
            border-color: #000000ff;
            padding: 8px 10px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            margin-left: 10px;
            margin-right: 10px;
        }

        .btn-daftar:hover {
            background: #0e3f69ff;
            color: #fff;
        }

        /* === HERO SECTION === */
        #home {
            position: relative;
            height: 100vh;
            background: url("../image/gg.png") center center / cover no-repeat;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            color: #fff;
            overflow: hidden;
            /* Penyesuaian agar menutupi area di bawah navbar fixed-top */
            margin-top: -80px; 
        }

        #home::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        .hero-box {
            position: absolute;
            bottom: 11.2%;
            left: 123px;
            z-index: 2;
            background: linear-gradient(90deg, #46074E, rgba(25, 123, 208, 0.8));
            padding: 0;
            width: 800px;
            height: 120px;
            margin: 0;
            border-radius: 0;
            color: #fff;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            box-shadow: 10px 10px 4px rgba(0, 0, 0, 0.2);
        }

        .hero-box h1 {
            font-family: 'Ubuntu', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.5;
            margin-bottom: 0;
            padding-left: 46px;
            width: 500px;
            flex-shrink: 0;
        }

        .btn-outline-light {
            border: 2px solid #fff;
            border-radius: 50px;
            height: 60px;
            padding: 0 35px;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
            margin-right: 23px;
            justify-content: center;
            width: 245px;
        }

        .btn-outline-light:hover {
            background: #fff;
            color: #197BD0;
        }

        /* === TENTANG KAMI SECTION === */
        #tentang {
            padding: 100px 0;
            text-align: center;
        }

        #tentang h2 {
            font-weight: 598;
            color: #4A4A4A;
            margin-bottom: 1rem;
        }

        #tentang p {
            color: #555;
            max-width: 848px;
            margin: 0 auto;
            font-size: 1.05rem;
        }

        /* === LAYANAN KAMI SECTION === */
        #layanan {
            padding: 50px 0 100px 0;

        }

        #layanan h2 {
            font-weight: 500;
            color: #000000ff;
            text-align: center;
            margin-bottom: 3rem;
            text-transform: uppercase;
        }

        .layanan-card {
            position: relative;
            height: 280px;
            overflow: hidden;
            border-radius: 5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            margin-bottom: 1.3rem;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .layanan-card:hover {
            transform: translateY(-5px);
        }

        .layanan-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .layanan-card:hover img {
            transform: scale(1.05);
        }

        .layanan-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            padding: 15px;
            background: linear-gradient(to right, rgba(45, 14, 80, 0.85), rgba(14, 17, 206, 0.35), transparent 70%);
            color: #fff;
            font-weight: 600;
            font-size: 1.2rem;
            text-align: left;
            border-radius: 12px;
            display: flex;
            align-items: flex-end;
        }

        .layanan-overlay span {
            padding-bottom: 10px;
            width: 100%;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }

        /* === MITRA KAMI SECTION === */
        #mitra {
            padding: 80px 0 50px 0;
            text-align: center;
        }

        #mitra h2 {
            font-weight: 600;
            color: #333;
            margin-bottom: 2rem; 
        }

        .logo-box {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 5px; 
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100px;
            width: 200px;
            margin: 5px; 
            transition: none; 
        }

        .logo-box:hover {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); 
            transform: none;
        }

        .logo-box img {
            max-height: 100px;
            max-width: 100%;
            object-fit: contain;
            filter: grayscale(0%);
        }



        /* === KONSELING GRATIS BANNER === */
        #konseling {
            padding: 0 0 80px 0;
        }

        .konseling-banner {
            background: linear-gradient(90deg, #46074E, #197BD0);
            border-radius: 10px;
            padding: 30px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            max-width: 960px;
            margin: 0 auto;
        }

        .konseling-text h3 {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .konseling-text p {
            font-size: 0.9rem;
            margin: 0;
            opacity: 0.9;
        }

        .btn-konsultasi {
            background-color: #fff;
            color: #197BD0;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-konsultasi:hover {
            background-color: #f0f0f0;
            color: #197BD0;
        }

        .btn-konsultasi i {
            margin-left: 8px;
        }

        /* === ARTIKEL SECTION === */
        #artikel {
            padding: 80px 0 120px 0;
            text-align: center;
        }

        #artikel h2 {
            font-weight: 600;
            color: #333;
            margin-bottom: 3rem;
            text-transform: uppercase;
        }

        .artikel-card {
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }


        .artikel-card img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .artikel-card:nth-child(odd) {
            transform: scale(0.95) translateX(15px);
        }

        .artikel-card:nth-child(even) {
            transform: scale(0.95) translateX(-15px);
        }

        .artikel-card:nth-child(odd):hover,
        .artikel-card:nth-child(even):hover {
            transform: scale(0.95) translateY(-8px);
        }

        .artikel-title {
            margin-top: 15px;
            font-weight: 600;
            color: #333;
            font-size: 1rem;
            line-height: 1.4;
            text-align: center;
            max-width: 90%;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-lainnya {
            display: inline-block;
            padding: 12px 36px;
            background: transparent;
            color: #46074E;
            font-weight: 600;
            border: 2px solid transparent;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(70, 7, 78, 0.3);
            background-image: linear-gradient(#fff, #fff), linear-gradient(90deg, #46074E, #197BD0);
            background-origin: border-box;
            background-clip: padding-box, border-box;
        }

        .btn-lainnya:hover {
            color: #fff;
            background-image: linear-gradient(90deg, #46074E, #197BD0);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(70, 7, 78, 0.4);
        }

        /* Garis pemisah antar section */
        .section-divider {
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


        /* === MEDIA QUERIES === */
        @media (max-width: 992px) {
            .hero-box {
                width: 90%;
                left: 5%;
                height: auto;
                padding: 20px;
                flex-direction: column;
                justify-content: center;
                text-align: center;
            }

            .hero-box h1 {
                width: 100%;
                padding-left: 0;
                margin-bottom: 1rem;
            }

            .btn-outline-light {
                margin: 10px auto 0 auto;
                width: 80%;
            }
        }

        @media (max-width: 768px) {
            .hero-box {
                position: relative;
                width: auto;
                height: auto;
                left: auto;
                bottom: auto;
                margin: 20px;
                padding: 20px;
                flex-direction: column;
                box-shadow: none;
            }

            .hero-box h1 {
                margin-bottom: 0.5rem;
                width: auto;
                padding-left: 0;
                text-align: center;
            }

            .btn-outline-light {
                margin-top: 10px;
                margin-left: 0;
                margin-right: 0;
                width: 100%;
            }

            .hero-photo {
                display: none;
            }

            .konseling-banner {
                flex-direction: column;
                text-align: center;
            }

            .konseling-text {
                margin-bottom: 20px;
            }

            .artikel-card img {
                height: 120px;
            }

            .btn-group-contact {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('image/inaklug.png') }}" alt="KLUG Logo">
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
    
        <section id="home">
            <div class="hero-box">
                <h1>INGIN KULIAH DAN BERKARIR<br>DI LUAR NEGERI ?</h1>
                <a href="#tentang" class="btn-outline-light">SELENGKAPNYA <span>▼</span></a>
            </div>
        </section>
        
        <section id="tentang">
            <div class="container">
                <h2>TENTANG KAMI</h2>
                <p>
                    INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah memberangkatkan
                    lebih dari 3000 mahasiswa Indonesia yang ingin kuliah, perjalanan wisata, dan berkarir di negara maju di dunia.
                </p>
            </div>
        </section>

        <section id="layanan">
            <div class="container">
                <h2>Layanan Kami</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/s1.jpg') }}" alt="Studi S1 - Bachelor">
                            <div class="layanan-overlay">
                                <span>Studi S1 - Bachelor</span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/s2.png') }}" alt="Studi S2 - Master" width="400">
                            <div class="layanan-overlay">
                                <span>Studi S2 - Master</span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/s3.jpg') }}" alt="Studi S3 - Ph.D">
                            <div class="layanan-overlay">
                                <span>Studi S3 - Ph.D</span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/training.png') }}" alt="Kursus Bahasa Asing" width="400">
                            <div class="layanan-overlay">
                                <span>Kursus Bahasa Asing</span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/bahasa.png') }}" alt="Study Tour" width="400">
                            <div class="layanan-overlay">
                                <span>Study Tour</span>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="layanan-card">
                            <img src="{{ asset('image/aduhsakit.jpg') }}" alt="Ausbildung">
                            <div class="layanan-overlay">
                                <span>Ausbildung</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="mitra">
            <div class="container">
                <h2>Mitra Kami</h2>
                <div class="row row-cols-1 row-cols-md-4 g-0 justify-content-center">
                    <div class="col d-flex justify-content-center">
                        <div class="logo-box">
                            <img src="{{ asset('image/mitra1.jpg') }}" alt="Mitra 1" width="245">
                        </div>
                    </div>
                    <div class="col d-flex justify-content-center">
                        <div class="logo-box">
                            <img src="{{ asset('image/mitra2.png') }}" alt="Mitra 2" width="245">
                        </div>
                    </div>
                    <div class="col d-flex justify-content-center">
                        <div class="logo-box">
                            <img src="{{ asset('image/mitra3.png') }}" alt="Mitra 3" width="245">
                        </div>
                    </div>
                    <div class="col d-flex justify-content-center">
                        <div class="logo-box">
                            <img src="{{ asset('image/mitra4.png') }}" alt="Mitra 4" width="245">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="konseling">
            <div class="container">
                <div class="konseling-banner">
                    <div class="konseling-text">
                        <h3>GRATIS KONSELING STUDI DI LUAR NEGERI</h3>
                        <p>Konsultasi Seputar Kuliah/Bekerja di Luar Negeri</p>
                    </div>
                    <a href="#" class="btn-konsultasi">
                        MULAI KONSELATASI <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <section id="artikel">
            <div class="container my-5">
                <h2 class="text-center mb-4">ARTIKEL TERBARU</h2>
                <div class="row g-2 justify-content-center">
                    <div class="col-md-6 col-lg-6">
                        <div class="artikel-card">
                            <img src="{{ asset('image/artikel1.png') }}" alt="5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman">
                        </div>
                        <p class="artikel-title">5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</p>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="artikel-card">
                            <img src="{{ asset('image/artikel2.png') }}" alt="Uni Eropa Menghadapi Virus Korona">
                        </div>
                        <p class="artikel-title">Uni Eropa Menghadapi Virus Korona</p>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="artikel-card">
                            <img src="{{ asset('image/artikel3.png') }}" alt="Belajar Bahasa Jerman Bersama Goethe Institut">
                        </div>
                        <p class="artikel-title">Belajar Bahasa Jerman Bersama Goethe Institut</p>
                    </div>
                    <div class="col-md-6 col-lg-6">
                        <div class="artikel-card">
                            <img src="{{ asset('image/artikel4.png') }}" alt="Apa Itu Gates Cambridge? Yuk Cari Tahu">
                        </div>
                        <p class="artikel-title">Apa Itu Gates Cambridge? Yuk Cari Tahu</p>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a href="{{ url('/artikel') }}" class="btn-lainnya">Artikel Lainnya</a>
                </div>
            </div>
        </section>

        <hr class="section-divider">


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
                    <a href="mailto:info@inaklug.co.id" class="btn-pesan">
                        KIRIM PESAN
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            Copyright © 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>