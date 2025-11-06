@extends('layouts.app')

@section('title', 'Tentang Kami - Inaklug')

@section('content')
<style>
    /* === STYLE KHUSUS HALAMAN INI === */

    /* HERO SECTION */
    #hero-image {
        position: relative;
        width: 100%;
        height: 650px;
        display: flex;
        align-items: flex-end;
        padding: 50px;
        overflow: hidden;
        background-color: #000;
        margin-top: -100px; /* biar auto mulai dari paling atas */
        z-index: 1;
    }

    .hero-background-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.7);
    z-index: -1; /* geser ke belakang overlay */
}


    /* Efek gradasi ungu di atas gambar hero */
#hero-image::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(70, 7, 78, 1),rgba(25, 123, 208, 0.52) ,transparent);
    opacity: 50%;
    z-index: 0; /* di bawah tulisan */
}


    .hero-text-overlay {
        position: relative;
    z-index: 1;
    color: #fff;
    max-width: 1000px;
    margin-top: 250px; /* opsional: biar teks gak nabrak navbar */
    margin-left:100px;
    font-size: 2.5rem;
    font-weight: 200px;
    line-height: 1.2;
    }
/* === LAYANAN KAMI SECTION === */
#layanan {
    padding: 60px 0 100px 0;
    background-color: #fff;
}

#layanan .container {
    max-width: 1100px;
}

.layanan-card {
    position: relative;
    height: 220px; /* 🔥 proporsional */
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    margin-bottom: 1.0rem;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.layanan-card:hover {
    transform: translateY(-4px);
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

/* Gradasi ungu halus kayak desain MarvelApp */
.layanan-overlay {
    position: absolute;
    inset: 0;
    padding: 15px 20px;
    background: linear-gradient(to right, rgba(70, 7, 78, 0.85), rgba(25, 123, 208, 0.4), transparent 70%);
    color: #fff;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: flex-end;
    border-radius: 10px;
}

.layanan-overlay span {
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
    padding-bottom: 10px;
    width: 100%;
}



</style>

<!-- ====== HERO IMAGE ====== -->
<section id="hero-image">
    <img src="{{ asset('image/medical.jpg') }}" alt="Tentang Kami Inaklug" class="hero-background-img">
    <div class="hero-text-overlay">LAYANAN KAMI</div>
</section>

<!-- ====== layanan ====== -->
<section id="layanan">
            <div class="container">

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


@endsection
