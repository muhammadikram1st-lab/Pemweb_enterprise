@extends('layouts.app')

@section('title', 'Hubungi Kami - Inaklug')

@section('content')
<style>
/* ===== HERO SECTION ===== */
#hero-image {
    position: relative;
    width: 100%;
    height: 650px;
    display: flex;
    align-items: flex-end;
    padding: 50px;
    overflow: hidden;
    background-color: #000;
    margin-top: -100px;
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
    z-index: -1;
}

#hero-image::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right, rgba(70, 7, 78, 1), rgba(25, 123, 208, 0.52), transparent);
    opacity: 50%;
    z-index: 0;
}

.hero-text-overlay {
    position: relative;
    z-index: 1;
    color: #fff;
    max-width: 1000px;
    margin-top: 250px;
    margin-left: 100px;
    font-size: 2.5rem;
    font-weight: 200px;
    line-height: 1.2;
}

/* ===== FORM SECTION ===== */
.form-section {
    background: #f9f9f9;
    padding: 80px 0;
}

.form-section h5 {
    font-weight: 700;
    color: #333;
    letter-spacing: 0.5px;
    margin-bottom: 2rem;
}

.form-label {
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
    font-size: 0.95rem;
}

.form-control {
    border: none;
    border-bottom: 1px solid #ddd;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
    padding-left: 0;
    font-size: 0.95rem;
}

.form-control:focus {
    border-color: #197BD0;
    box-shadow: none;
}

.form-control::placeholder {
    color: #bbb;
    font-size: 0.9rem;
}

/* ===== BUTTON ===== */
.btn-kirim {
    padding: 12px 40px;
    border-radius: 50px;
    font-weight: 600;
    color: #4b0082;
    background:
        linear-gradient(#fff, #fff) padding-box,
        linear-gradient(to right, #46074E, #197BD0) border-box;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.btn-kirim:hover {
    background: linear-gradient(to right, #46074E, #197BD0);
    color: #fff;
}

/* ===== CAPTCHA + BUTTON ===== */
.captcha-button-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 20px;
    margin-top: 30px;
}

.g-recaptcha {
    transform: scale(0.95);
    transform-origin: left center;
}

/* ===== LOKASI SECTION ===== */
.lokasi {
    padding: 60px 0;
}

.lokasi h5 {
    font-weight: 700;
    color: #333;
    margin-bottom: 2rem;
}

.lokasi .col-md-6 {
    text-align: left;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .captcha-button-wrapper {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }

    .btn-kirim {
        align-self: flex-start;
    }

    .lokasi h5 {
        text-align: left;
    }
}
</style>

<!-- ====== HERO IMAGE ====== -->
<section id="hero-image">
    <img src="{{ asset('image/bank.jpg') }}" alt="Tentang Kami Inaklug" class="hero-background-img">
    <div class="hero-text-overlay">HUBUNGI KAMI</div>
</section>

<!-- ====== FORM ====== -->
<section class="form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-start"> <!-- ubah dari col-md-10 ke col-md-6 -->
                <h5 class="text-uppercase mb-4">KIRIM PESAN</h5>

                <form method="POST" action="{{ route('hubungi.kirim') }}">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Nama*</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap Anda" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">E-Mail*</label>
                            <input type="email" name="email" class="form-control" placeholder="Alamat E-mail Anda" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Perusahaan / Organisasi</label>
                            <input type="text" name="perusahaan" class="form-control" placeholder="Nama Perusahaan / Organisasi">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" placeholder="Nomor telepon Anda">
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label">Isi Pesan*</label>
                            <textarea name="pesan" rows="4" class="form-control" placeholder="Isi pesan Anda ..." required></textarea>
                        </div>
                    </div>

                    <div class="captcha-button-wrapper">
                        <div class="g-recaptcha" data-sitekey="6LcdqP4rAAAAAISu_A9_YT2tvz51TkHU0Me7C9m_"></div>
                        <button type="submit" class="btn-kirim">KIRIM PESAN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ====== LOKASI ====== -->
<section class="lokasi">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-start"> <!-- sama lebarnya -->
                <h5 class="text-uppercase mb-4">LOKASI KAMI</h5>
                <h6 class="fw-bold">KANTOR PUSAT</h6>
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
                <p>Phone: (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
                <p>Hotline: +6281519040071 / +62811998167</p>
                <br>
                <h6 class="fw-bold">KANTOR CABANG</h6>
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
                <p>Phone: (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
                <p>Hotline: +6281519040071 / +62811998167</p>
            </div>
        </div>
    </div>
</section>


<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
