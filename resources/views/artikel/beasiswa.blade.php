@extends('layouts.app')

@section('content')

<style>
    body {
        background-color: #fff;
        color: #222;
    }

    /* === ARTICLE CONTAINER === */
    .article-container {
        max-width: 720px;
        margin: 60px auto 40px auto;
        padding: 0 10px;
    }

    .article-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 25px;
        line-height: 1.3;
    }

    .article-meta {
        color: #777;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    /* === HERO WRAPPER (biar semi-lebar) === */
    .article-hero-wrapper {
        max-width: 1100px; /* ⬅️ batas luar gambar */
        margin: 0 auto 40px auto;
    }

    .article-hero {
        width: 100%;
        height: auto;
        object-fit:contain;
        display: block;
    }

    .article-container p {
        line-height: 1.8;
        font-size: 0.98rem;
        color: #333;
        margin-bottom: 15px;
        text-align: justify;
    }

    .article-container strong {
        color: #000;
    }

    /* === RELATED ARTICLES === */
    .related-articles {
        margin-top: 50px;
    }

    .related-articles h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #000;
        padding-bottom: 8px;
        margin-bottom: 18px;
    }

    .related-list {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .related-item {
        width: calc(50% - 10px);
        background: #fff;
        overflow: hidden;
        transition: 0.3s;
    }

    .related-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }

    .related-item p {
        padding: 10px 12px 15px 12px;
        color: #000;
        font-size: 0.9rem;
        font-weight: 500;
        margin: 0;
    }

    .related-item:hover p {
        color: #197BD0;
    }

    @media (max-width: 768px) {
        .article-container {
            max-width: 90%;
        }
        .article-hero-wrapper {
            max-width: 95%;
        }
        .related-item {
            width: 100%;
        }
    }
</style>

<div class="article-container">
    <h1 class="article-title">Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h1>
    <div class="article-meta">Selasa, 18 Feb 2020 12:01 WIB</div>
</div>

{{-- HERO IMAGE (semi lebar) --}}
<div class="article-hero-wrapper">
    <img src="{{ asset('image/artikelbg.jpg') }}" alt="Beasiswa Luar Negeri" class="article-hero">
</div>

{{-- KONTEN --}}
<div class="article-container">
    <p>Saat ini mahasiswa Indonesia sudah sangat banyak yang kuliah di luar negeri. Bahkan sebelum adanya beasiswa dari Lembaga Pengelola Dana Pendidikan (LPDP), sudah tidak terhitung warga Negara Indonesia yang berkuliah di luar negeri.</p>

    <p>Lembaga Pengelola Dana Pendidikan atau LPDP adalah Beasiswa pemerintah Indonesia yang berada di bawah Kementerian Keuangan yang mengelola dana pendidikan sebagaimana amanat PMK Nomor 252 Tahun 2010.</p>

    <p>LPDP kemudian ditetapkan sebagai sebuah lembaga berbentuk Badan Layanan Umum pada 30 Januari 2012 setelah disahkannya KMK Nomor 18 tahun 2012. Dengan adanya LPDP minat masyarakat Indonesia untuk melanjutkan studi ke luar negeri semakin tinggi.</p>

    <p>Selain beasiswa dari pemerintah Indonesia, sebenarnya lembaga-lembaga swasta maupun dari Negara luar juga banyak yang menawarkan beasiswa untuk pelajar Indonesia. Bahkan perusahaan-perusahaan juga beberapa kali menyediakan beasiswa full untuk pelajar Indonesia.</p>

    <p>Berikut ada beberapa tahapan yang harus kita siapkan untuk menempuh studi di luar negeri, syukur-syukur bisa mendapatkan beasiswa full.</p>

    <p>Pertama, Motivasi yang Kuat. Ada banyak sekali orang yang pada akhirnya memutuskan untuk kuliah ke luar negeri. Tak bisa dipungkiri jika minat untuk kuliah di luar negeri memang terbilang tinggi, namun hal ini tentu tidak cukup untuk dijadikan alasan melakukan hal yang sama.</p>

    <p>Sangat penting untuk memiliki alasan yang kuat, sebelum akhirnya memutuskan untuk kuliah di luar negeri. Selain itu, proses penyesuaian diri dan juga belajar di sana bisa saja tidak mudah, sehingga perlu juga memiliki motivasi yang kuat. </p>

    <p>Kedua, Rencana yang Matang. Jika akhirnya kita memiliki keinginan yang kuat untuk kuliah di luar negeri, maka secara otomatis kita harus mengatur segala sesuatunya juga menjadi lebih besar. Seperti misalnya menentukan negara tujuan, jurusan yang akan diambil, melihat biaya hidup di sana, dan berbagai hal lainnya perlu diketahui sejak awal. Cara yang paling efektif adalah dengan mengumpulkan informasi-informasi yang akurat, sehingga memiliki gambaran yang lebih jelas terkait dengan studi kita. </p>

    <p>Ketiga, Mengupayakan Beasiswa. Biaya kuliah di luar negeri tentu tidak murah, apalagi jika ditambah dengan biaya hidupnya yang rata-rata jauh lebih tinggi dari biaya hidup di Indonesia. Untuk mengatasi masalah biaya ini, kita bisa mengupayakan untuk mendapatkan program beasiswa yang kini sudah lebih mudah diakses, terutama untuk orang yang memiliki prestasi belajar yang baik.</p>

    <p>Ada banyak program beasiswa yang bisa dijadikan pertimbangan, baik itu yang diberikan oleh pihak swasta ataupun yang disediakan oleh pihak pemerintah. Cari dan ikutlahi selesksinya sejak awal, agar bisa memangkas biaya kuliah.</p>

    <p>Keempat, Belajar dan Tes Bahasa. Menguasai bahasa yang digunakan di negara tujuan dan juga Bahasa Inggris merupakan poin yang sangat wajib serta tak boleh ditinggalkan. Mulailah untuk mempersiapkan diri dan belajar bahasa ini sejak sekarang, agar kelak kita tidak terkendala dalam berkomunikasi dan juga belajar. Ikuti juga tes TOEFL untuk mengetahui kemampuan Bahasa inggris yang kita miliki.</p>
    {{-- Artikel Terkait --}}
    <div class="related-articles">
        <h4>ARTIKEL TERKAIT</h4>
        <div class="related-list">
            <div class="related-item">
                <img src="{{ asset('image/tupai.png') }}" alt="Artikel Terkait 1">
                <p>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</p>
            </div>
            <div class="related-item">
                <img src="{{ asset('image/becak.jpg') }}" alt="Artikel Terkait 2">
                <p>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</p>
            </div>
        </div>
    </div>
</div>

@endsection
