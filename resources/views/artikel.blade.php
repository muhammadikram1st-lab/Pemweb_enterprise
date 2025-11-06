@extends('layouts.app') {{-- atau nama layout utama kamu --}}

@section('content')


<style>
/* === HERO SECTION === */
#hero-image {
    position: relative;
    top: 0;
    left: 0;
    width: 100%;
    height: 650px;
    display: flex;
    align-items: center;
    padding-left: 80px;
    background-color: #000;
    overflow: hidden;
    z-index: 1;
    margin-top: -100px; /* 🟣 ini penting: dorong hero ke atas nembus navbar */
}

.hero-background-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.7);
    z-index: -1;
}

#hero-image::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(70, 7, 78, 0.95), rgba(25, 123, 208, 0.5), transparent);
    opacity: 0.8;
    z-index: 0;
}

.hero-text-overlay {
    position: relative;
    z-index: 1;
    color: #fff;
    max-width: 1000px;
    margin-top: 250px; /* opsional: biar teks gak nabrak navbar */
    margin-left:100px;
}

.hero-text-overlay h1:first-child {
    font-size: 2.0rem;
    font-weight: 500;
    letter-spacing: 1px;
    margin-bottom: 25px;
}

.hero-text-overlay h1:last-child {
    font-size: 2.5rem;
    font-weight: 200px;
    line-height: 1.2;
}

#daftar-artikel {
    background-color: #fff;
    color: #000;
}

.artikel-link {
    color: white;
    text-decoration: none; /* hilangin garis bawah */
}

.featured-article {
    border: none;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
}

.featured-article img {
    width: 100%;
    height: 230px;
    object-fit: cover;
}

.featured-article:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.latest-article-item:hover h6 {
    color: #197BD0;
}

.pagination .page-item {
    margin: 0 5px;
}

.pagination .page-link {
    border-radius: 50% !important;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #555;
    border: 1px solid #ccc;
    background-color: #fff;
    transition: all 0.3s;
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #46074E, #197BD0);
    color: #fff;
    border: none;
}

/* === ARTIKEL TERBARU === */
.latest-article-item {
    width: 100%; /* center di tengah */
    margin: 0 auto 30px auto; /* biar rata tengah */
    display: flex;
    align-items: center;
}

.latest-article-item img {
    width: 320px; /* 🟣 gambar diperbesar */
    height: 200px;
    object-fit: cover;
    border-radius: 0px;
    flex-shrink: 0;
}

.latest-article-item h6 {
    font-weight: 600;
    font-size: 1rem;
    color: #000;
    margin-bottom: 5px;
}

.latest-article-item p {
    color: #777;
    font-size: 0.8rem;
}

/* biar teks gak terlalu nempel ke gambar */
.latest-article-item > div {
    padding-left: 20px;
}

/* responsive biar tetap cakep di HP */
@media (max-width: 768px) {
    .latest-article-item {
        flex-direction: column;
        text-align: center;
        width: 100%;
    }

    .latest-article-item img {
        width: 100%;
        height: 200px;
        margin-bottom: 10px;
    }

    .latest-article-item > div {
        padding-left: 0;
    }
}
</style>

<!-- ====== HERO IMAGE ====== -->
<section id="hero-image">
    <img src="{{ asset('image/artikelbg.jpg') }}" alt="Tentang Kami Inaklug" class="hero-background-img">
    <div class="hero-text-overlay">
        <h1>TIPS</h1>
        <h1>
            <a href="{{ url('/artikel/beasiswa') }}" class="artikel-link">
                Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
            </a>
        </h1>
    </div>
</section>


<!-- ====== ARTIKEL SECTION ====== -->
<section id="daftar-artikel" class="py-5">
    <div class="container" style="max-width: 1100px;">
        <!-- === FEATURED ARTICLES (2 KOLOM) === -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="card featured-article h-100">
                    <img src="{{ asset('image/tupai.png') }}" class="card-img-top" alt="Artikel Featured 1">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-0">
                            Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                        </h6>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card featured-article h-100">
                    <img src="{{ asset('image/becak.jpg') }}" class="card-img-top" alt="Artikel Featured 2">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-0">
                            5 Langkah Persiapan Penting Sebelum Mendaftar Beasiswa Luar Negeri
                        </h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- === GARIS PEMISAH + JUDUL === -->
        <hr class="mb-4" style="border-top: 1px solid #ddd;">
        <h6 class="fw-bold mb-4 text-uppercase" style="letter-spacing: 1px; color: #444;">Artikel Terbaru</h6>

        <!-- === LIST ARTIKEL TERBARU === -->
<div class="row justify-content-center">
    <div class="col-12">
        @for ($i = 1; $i <= 5; $i++)
            <a href="#" class="text-decoration-none text-dark">
                <div class="latest-article-item">
                    <img src="{{ asset('image/artikel-' . $i . '.png') }}"
                         alt="Artikel {{ $i }}">
                    <div>
                        <h6 class="fw-bold mb-1">
                            Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                        </h6>
                        <p class="text-muted mb-0">
                            Selasa, 18 Feb 2020 12:01 WIB
                        </p>
                    </div>
                </div>
            </a>
        @endfor
    </div>
</div>
        <!-- === PAGINATION === -->
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item disabled"><a class="page-link" href="#">&larr;</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                    <li class="page-item"><a class="page-link" href="#">&rarr;</a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

@endsection
