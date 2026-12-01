<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Ulang Kepesertaan | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        :root {
            --biru: #0878c9;
            --biru-tua: #07518a;
            --hijau: #27a65b;
            --kuning: #ffcf24;
            --teks: #263746;
            --abu: #f5f7f8;
            --putih: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--teks);
            background: var(--putih);
            line-height: 1.7;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1160px, 92%);
            margin: auto;
        }

        /* HEADER */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: white;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
        }

        .navbar {
            min-height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .brand-logo {
            width: 58px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text strong {
            display: block;
            color: var(--biru-tua);
            font-size: 19px;
            line-height: 1.3;
        }

        .brand-text span {
            display: block;
            color: #657582;
            font-size: 11px;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 21px;
        }

        nav a {
            font-size: 13px;
            font-weight: 600;
            color: #425361;
            transition: .2s;
        }

        nav a:hover {
            color: var(--hijau);
        }

        .nav-login {
            padding: 10px 16px;
            background: var(--hijau);
            color: white !important;
            border-radius: 7px;
        }

        .nav-login:hover {
            background: #208449;
        }

        /* HERO */
        .hero {
            position: relative;
            min-height: 510px;
            display: flex;
            align-items: center;
            color: white;
            background-color: #647b86;
            background-image:
                linear-gradient(
                    90deg,
                    rgba(12, 35, 43, .82) 0%,
                    rgba(12, 35, 43, .52) 48%,
                    rgba(12, 35, 43, .08) 100%
                ),
                url("https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1800&q=85");
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 690px;
            padding: 75px 0;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .45);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(32px, 4.3vw, 52px);
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -.7px;
        }

        .hero h1 span {
            color: var(--kuning);
        }

        .hero p {
            max-width: 610px;
            font-size: 16px;
            color: #f4f6f7;
            margin-bottom: 28px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 20px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 14px;
            transition: .2s;
        }

        .btn-green {
            background: var(--hijau);
            color: white;
        }

        .btn-green:hover {
            background: #208449;
            transform: translateY(-2px);
        }

        .btn-white {
            background: white;
            color: var(--biru-tua);
        }

        .btn-white:hover {
            background: #f0f4f6;
        }

        /* SECTION */
        section {
            padding: 55px 0;
            scroll-margin-top: 90px;
        }

        .section-heading {
            max-width: 720px;
            margin: 0 auto 28px;
            text-align: center;
        }

        .section-heading .eyebrow {
            display: inline-block;
            color: #21874a;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
        }

        .section-heading h2 {
            color: var(--biru-tua);
            font-size: clamp(26px, 3vw, 36px);
            line-height: 1.3;
            margin-bottom: 13px;
        }

        .section-heading p {
            color: #6b7a85;
            font-size: 15px;
        }

        /* LAYANAN */
        #layanan {
            background: #ffffff;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .service-card {
            padding: 30px;
            background: white;
            border: 1px solid #e8edef;
            border-top: 4px solid var(--hijau);
            border-radius: 11px;
            box-shadow: 0 3px 12px rgba(30, 60, 40, .04);
            transition: .25s;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(30, 60, 40, .09);
        }

        .service-icon {
            width: 57px;
            height: 57px;
            display: grid;
            place-items: center;
            background: #eaf6ed;
            border-radius: 13px;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .service-card h3 {
            color: var(--biru-tua);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .service-card p {
            font-size: 14px;
            color: #6b7a85;
            margin-bottom: 18px;
        }

        .text-link {
            color: #21874a;
            font-weight: bold;
            font-size: 13px;
        }

        /* CARA REGISTRASI */
        #informasi {
            background: #f7f9f7;
        }

        .steps {
            max-width: 850px;
            margin: auto;
        }

        .step {
            display: flex;
            align-items: flex-start;
            gap: 22px;
            padding: 24px 0;
            border-bottom: 1px solid #e1e8e3;
        }

        .step:last-child {
            border-bottom: none;
        }

        .step-number {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--hijau);
            color: white;
            border-radius: 50%;
            font-size: 18px;
            font-weight: bold;
        }

        .step h3 {
            color: var(--biru-tua);
            font-size: 17px;
            margin-bottom: 5px;
        }

        .step p {
            color: #6b7a85;
            font-size: 14px;
        }

        .notice {
            max-width: 850px;
            margin: 30px auto 0;
            padding: 18px 20px;
            border-left: 4px solid var(--kuning);
            border-radius: 5px;
            background: #fff9df;
            color: #66551b;
            font-size: 13px;
        }

        /* BANTUAN */
        #bantuan {
            background: #ffffff;
        }

        .faq-list {
            max-width: 850px;
            margin: auto;
        }

        .faq-item {
            background: #fff;
            padding: 23px 25px;
            margin-bottom: 14px;
            border: 1px solid #e6ebed;
            border-radius: 9px;
        }

        .faq-item h3 {
            font-size: 16px;
            color: var(--biru-tua);
            margin-bottom: 8px;
        }

        .faq-item p {
            font-size: 14px;
            color: #687984;
        }

        /* KONTAK */
        #kontak {
            background: #f4f7f5;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .contact-info {
            background: white;
            border-radius: 12px;
            padding: 32px;
            border: 1px solid #e6ece8;
        }

        .contact-info h3 {
            color: var(--biru-tua);
            font-size: 22px;
            margin-bottom: 15px;
        }

        .contact-info p {
            font-size: 14px;
            color: #687984;
            margin-bottom: 15px;
        }

        .contact-note {
            background: #edf6ee;
            padding: 15px;
            border-radius: 8px;
            color: #246a3d !important;
            font-size: 13px !important;
        }

        /* PENCARIAN PETA */
        .map-box {
            min-height: 350px;
            overflow: hidden;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid #dfe7e1;
        }

        .map-search {
            padding: 22px;
            background: #ffffff;
        }

        .map-search h3 {
            color: var(--biru-tua);
            font-size: 20px;
            margin-bottom: 5px;
        }

        .map-search p {
            color: #687984;
            font-size: 13px;
            margin-bottom: 15px;
        }

        #formCariLokasi {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        #inputLokasi {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #d8e0e3;
            border-radius: 7px;
            font-size: 14px;
            outline-color: var(--biru);
        }

        #formCariLokasi button,
        #tombolLokasiTerdekat {
            padding: 12px 15px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
        }

        #formCariLokasi button {
            background: var(--hijau);
            color: white;
        }

        #formCariLokasi button:hover {
            background: #208449;
        }

        #tombolLokasiTerdekat {
            background: #eaf6ed;
            color: #21874a;
        }

        #tombolLokasiTerdekat:hover {
            background: #d9efdf;
        }

        #tombolLokasiTerdekat:disabled {
            opacity: 0.7;
            cursor: wait;
        }

        /* GOOGLE MAPS */
        #petaLokasi {
            display: block;
            width: 100%;
            height: 350px;
            border: 0;
            background: #e5ece7;
        }

        #hasilKantorTerdekat {
            padding: 18px 20px;
            background: white;
        }

        #hasilKantorTerdekat h4 {
            color: var(--biru-tua);
            margin-bottom: 8px;
            font-size: 15px;
        }

        #hasilKantorTerdekat p {
            color: #687984;
            font-size: 13px;
        }

        .office-list {
            margin-top: 24px;
            display: grid;
            gap: 12px;
        }

        .office-list a {
            display: block;
            padding: 13px 15px;
            background: #f8faf8;
            border: 1px solid #e5ebe6;
            border-radius: 7px;
            font-size: 13px;
            color: var(--biru-tua);
            font-weight: bold;
        }

        .office-list a:hover {
            border-color: var(--hijau);
        }

        /* CTA */
        .cta {
            padding: 55px 0;
            background: #eaf5ed;
            border-top: 1px solid #dcecdf;
            border-bottom: 1px solid #dcecdf;
        }

        .cta-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .cta h2 {
            color: var(--biru-tua);
            font-size: 26px;
            margin-bottom: 6px;
        }

        .cta p {
            color: #607269;
            font-size: 14px;
        }

        /* FOOTER */
        footer {
            background: #183a49;
            color: #e5edf0;
            padding: 40px 0 20px;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
            padding-bottom: 25px;
        }

        .footer-brand strong {
            font-size: 19px;
            display: block;
            margin-bottom: 7px;
        }

        .footer-brand p {
            color: #c2d0d5;
            max-width: 450px;
            font-size: 13px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            align-items: center;
            font-size: 13px;
        }

        .footer-links a:hover {
            color: var(--kuning);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 18px;
            color: #c2d0d5;
            font-size: 12px;
            text-align: center;
        }

        /* POPUP SAMBUTAN */
        .popup-sambutan {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(12, 35, 43, .68);
            backdrop-filter: blur(5px);
        }

        .popup-sambutan.aktif {
            display: flex;
        }

        .popup-konten {
            position: relative;
            width: min(470px, 100%);
            padding: 35px 30px;
            overflow: hidden;
            text-align: center;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
            animation: popupMasuk .4s ease;
        }

        @keyframes popupMasuk {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .popup-ornamen {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .popup-konten h2 {
            color: var(--biru-tua);
            font-size: 27px;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .popup-tanggal {
            display: inline-block;
            padding: 9px 15px;
            margin: 8px 0 17px;
            border-radius: 8px;
            background: #f1f6f8;
            color: var(--biru-tua);
            font-size: 13px;
            font-weight: bold;
        }

        .popup-pesan {
            color: #687984;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .popup-tombol {
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 8px;
            background: var(--hijau);
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .popup-tombol:hover {
            background: #208449;
            transform: translateY(-2px);
        }

        .popup-sambutan.hari-spesial .popup-konten {
            border-top: 6px solid var(--kuning);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .navbar {
                padding: 15px 0;
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            nav {
                justify-content: flex-start;
                gap: 15px;
            }

            .service-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .hero {
                min-height: 470px;
                background-position: 60% center;
            }

            .hero-content {
                padding: 60px 0;
            }

            .hero p {
                font-size: 14px;
            }

            section {
                padding: 45px 0;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .step {
                gap: 15px;
            }

            .step-number {
                width: 39px;
                height: 39px;
            }

            .cta-inner {
                align-items: flex-start;
                flex-direction: column;
            }

            .brand-text strong {
                font-size: 17px;
            }

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 12px;
            }

            .contact-info {
                padding: 23px;
            }

            #formCariLokasi {
                flex-direction: column;
            }

            #formCariLokasi button,
            #tombolLokasiTerdekat {
                width: 100%;
            }

            .popup-konten {
                padding: 30px 22px;
            }

            .popup-konten h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- POPUP SAMBUTAN DAN HARI SPESIAL -->
<div class="popup-sambutan" id="popupSambutan">
    <div class="popup-konten">

        <div class="popup-ornamen" id="popupOrnamen">👋</div>

        <h2 id="popupJudul">Halo! Semoga Hari Anda Menyenangkan.</h2>

        <div class="popup-tanggal" id="popupTanggal">
            Memuat tanggal...
        </div>

        <p class="popup-pesan" id="popupPesan">
            Selamat beraktivitas dan semoga segala urusan Anda berjalan lancar.
        </p>

        <button type="button" class="popup-tombol" id="tutupPopup">
            Lanjutkan
        </button>

    </div>
</div>

<header>
    <div class="container navbar">
        <a href="<?= site_url('/') ?>" class="brand">
            <img
                src="https://www.bpjsketenagakerjaan.go.id/assets/uploads/news/27102023_091008_dorong_universal_coverage,_pemerintah_kaji_skema_pbi_jamsostek.png"
                alt="Logo BPJS Ketenagakerjaan"
                class="brand-logo"
                onerror="this.style.display='none';"
            >

            <div class="brand-text">
                <strong>BPJAMSOSTEK</strong>
                <span>Registrasi Ulang Kepesertaan</span>
            </div>
        </a>

        <nav>
            <a href="#beranda">Beranda</a>
            <a href="#layanan">Layanan</a>
            <a href="#informasi">Informasi</a>
            <a href="#bantuan">Bantuan</a>
            <a href="#kontak">Kontak</a>
            <a href="<?= site_url('login-pengelola') ?>" class="nav-login">Login</a>
        </nav>
    </div>
</header>

<main>

    <!-- BERANDA -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-content">
                <span class="hero-label">Layanan Registrasi Ulang Kepesertaan</span>

                <h1>
                    Pastikan Data Kepesertaan Anda
                    <span>Selalu Terbaru</span>
                </h1>

                <p>
                    Periksa dan perbarui informasi kepesertaan Anda melalui
                    layanan registrasi ulang. Pastikan data identitas, alamat,
                    nomor kontak, dan informasi pendukung lainnya sesuai dengan
                    kondisi terbaru.
                </p>

                <div class="hero-buttons">
                    <a href="#informasi" class="btn btn-white">
                        Lihat Cara Registrasi
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section id="layanan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Layanan Kepesertaan</span>
                <h2>Layanan Registrasi Ulang</h2>
                <p>
                    Melalui layanan ini, peserta dapat mengajukan pembaruan
                    informasi kepesertaan dan memantau proses pemeriksaannya.
                </p>
            </div>

            <div class="service-grid">
                <article class="service-card">
                    <div class="service-icon">📝</div>
                    <h3>Pembaruan Data Peserta</h3>
                    <p>
                        Ajukan perubahan informasi pribadi, seperti alamat,
                        nomor telepon, email, dan data identitas lainnya
                        apabila terdapat perubahan.
                    </p>
                    <a href="<?= site_url('login') ?>" class="text-link">
                        Masuk sebagai peserta →
                    </a>
                </article>

                <article class="service-card">
                    <div class="service-icon">👨‍👩‍👧</div>
                    <h3>Data Keluarga dan Kontak Darurat</h3>
                    <p>
                        Lengkapi atau perbarui informasi susunan keluarga
                        serta kontak darurat yang dapat dihubungi apabila
                        diperlukan.
                    </p>
                    <a href="<?= site_url('login') ?>" class="text-link">
                        Kelola data →
                    </a>
                </article>

                <article class="service-card">
                    <div class="service-icon">🔎</div>
                    <h3>Status Pengajuan</h3>
                    <p>
                        Lihat perkembangan pengajuan registrasi ulang,
                        hasil pemeriksaan petugas, serta catatan apabila
                        terdapat data yang perlu diperbaiki.
                    </p>
                    <a href="<?= site_url('login') ?>" class="text-link">
                        Periksa status →
                    </a>
                </article>
            </div>
        </div>
    </section>

    <!-- INFORMASI / PANDUAN -->
    <section id="informasi">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Panduan Peserta</span>
                <h2>Bagaimana Cara Melakukan Registrasi Ulang?</h2>
                <p>
                    Ikuti tahapan berikut untuk mengajukan pembaruan
                    informasi kepesertaan.
                </p>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div>
                        <h3>Daftar Akun atau Login</h3>
                        <p>
                            Jika belum memiliki akun, lakukan pendaftaran
                            terlebih dahulu. Jika sudah memiliki akun,
                            silakan login menggunakan NIK dan kata sandi.
                        </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div>
                        <h3>Periksa Data Kepesertaan</h3>
                        <p>
                            Setelah masuk ke akun, periksa informasi
                            kepesertaan yang ditampilkan. Pastikan data
                            yang tercantum sudah sesuai.
                        </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div>
                        <h3>Pilih Data yang Ingin Diperbarui</h3>
                        <p>
                            Pilih bagian informasi yang mengalami perubahan,
                            seperti data diri, susunan keluarga, kontak darurat,
                            pekerjaan, rekening, atau data kepesertaan.
                        </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">4</div>
                    <div>
                        <h3>Lengkapi Data dan Dokumen Pendukung</h3>
                        <p>
                            Isi informasi terbaru sesuai dengan kondisi
                            sebenarnya. Unggah dokumen pendukung yang
                            diperlukan agar pengajuan dapat diperiksa.
                        </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">5</div>
                    <div>
                        <h3>Kirim Pengajuan untuk Diperiksa</h3>
                        <p>
                            Periksa kembali seluruh informasi sebelum
                            mengirimkan pengajuan. Petugas akan melakukan
                            pemeriksaan terhadap data yang disampaikan.
                        </p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">6</div>
                    <div>
                        <h3>Pantau Status Pengajuan</h3>
                        <p>
                            Periksa perkembangan pengajuan melalui akun
                            peserta. Jika terdapat data yang perlu diperbaiki,
                            ikuti catatan yang diberikan oleh petugas.
                        </p>
                    </div>
                </div>
            </div>

            <div class="notice">
                <strong>Informasi penting:</strong>
                Pastikan data yang dimasukkan sesuai dengan identitas dan
                dokumen pendukung. Periksa kembali informasi sebelum
                mengirimkan pengajuan.
            </div>
        </div>
    </section>

    <!-- BANTUAN -->
    <section id="bantuan">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Pusat Bantuan</span>
                <h2>Pertanyaan yang Sering Diajukan</h2>
                <p>
                    Temukan jawaban atas pertanyaan seputar pendaftaran akun
                    dan proses registrasi ulang kepesertaan.
                </p>
            </div>

            <div class="faq-list">

                <article class="faq-item">
                    <h3>1. Bagaimana jika saya belum memiliki akun?</h3>
                    <p>
                        Jika belum memiliki akun, silakan melakukan
                        pendaftaran melalui halaman Daftar Akun.
                        Setelah pendaftaran berhasil, Anda dapat login
                        menggunakan NIK dan kata sandi yang telah dibuat.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>2. Bagaimana jika saya sudah memiliki akun?</h3>
                    <p>
                        Anda tidak perlu mendaftar kembali. Silakan login
                        menggunakan NIK dan kata sandi yang sudah terdaftar
                        untuk melanjutkan proses registrasi ulang.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>3. Data apa saja yang dapat diperbarui?</h3>
                    <p>
                        Peserta dapat memilih data yang ingin diperbarui,
                        seperti data diri, susunan keluarga, kontak darurat,
                        informasi pekerjaan, rekening, dan data kepesertaan
                        sesuai dengan kebutuhan.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>4. Apakah dokumen pendukung perlu diunggah?</h3>
                    <p>
                        Dokumen pendukung perlu diunggah sesuai dengan
                        jenis data yang diajukan. Pastikan dokumen dapat
                        dibaca dengan jelas dan sesuai dengan informasi
                        yang dimasukkan.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>5. Bagaimana jika pengajuan saya perlu diperbaiki?</h3>
                    <p>
                        Periksa catatan dari petugas pada halaman status
                        pengajuan. Perbaiki data atau dokumen sesuai arahan,
                        kemudian kirimkan kembali agar dapat diperiksa.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>6. Bagaimana cara mengetahui status pengajuan?</h3>
                    <p>
                        Anda dapat melihat perkembangan pengajuan melalui
                        menu Status dan Riwayat setelah login ke akun peserta.
                    </p>
                </article>

                <article class="faq-item">
                    <h3>7. Bagaimana jika saya lupa kata sandi?</h3>
                    <p>
                        Gunakan layanan pemulihan kata sandi melalui halaman
                        login apabila Anda tidak dapat mengakses akun.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- KONTAK DAN LOKASI -->
    <section id="kontak">
        <div class="container">
            <div class="section-heading">
                <span class="eyebrow">Lokasi dan Kontak</span>
                <h2>Informasi Kantor</h2>
                <p>
                    Gunakan peta berikut untuk mencari lokasi kantor
                    BPJS Ketenagakerjaan atau tempat yang ingin Anda tuju.
                </p>
            </div>

            <div class="contact-grid">

                <div class="contact-info">
                    <h3>Persiapkan Sebelum Mengajukan</h3>

                    <p>
                        Sebelum mengirimkan pengajuan registrasi ulang,
                        pastikan informasi dan dokumen yang diperlukan
                        sudah tersedia.
                    </p>

                    <p>✓ Data identitas peserta</p>
                    <p>✓ Nomor KPJ yang dimiliki</p>
                    <p>✓ Nomor HP dan email yang masih aktif</p>
                    <p>✓ Informasi susunan keluarga jika diperlukan</p>
                    <p>✓ Informasi kontak keluarga darurat jika diperlukan</p>
                    <p>✓ Dokumen pendukung sesuai data yang diperbarui</p>

                    <p class="contact-note">
                        Pastikan seluruh informasi yang disampaikan benar
                        dan sesuai dengan dokumen pendukung. Setiap pengajuan
                        akan melalui proses pemeriksaan dan verifikasi oleh
                        petugas sebelum pembaruan data dilakukan.
                    </p>

                    <div class="office-list">
                        <a href="https://www.google.com/maps/search/?api=1&query=Plaza+BPJAMSOSTEK+Jakarta"
                           target="_blank" rel="noopener noreferrer">
                            📍 Plaza BPJAMSOSTEK — lihat peta →
                        </a>

                        <a href="https://www.google.com/maps/search/?api=1&query=Grha+BPJAMSOSTEK"
                           target="_blank" rel="noopener noreferrer">
                            📍 Grha BPJAMSOSTEK — lihat peta →
                        </a>

                        <a href="https://www.google.com/maps/search/?api=1&query=BPJS+Ketenagakerjaan+Depok"
                           target="_blank" rel="noopener noreferrer">
                            📍 BPJS Ketenagakerjaan Depok — lihat peta →
                        </a>

                        <a href="https://www.google.com/maps/search/?api=1&query=BPJS+Ketenagakerjaan+Baubau"
                           target="_blank" rel="noopener noreferrer">
                            📍 BPJS Ketenagakerjaan Baubau — lihat peta →
                        </a>
                    </div>
                </div>

                <!-- PETA PENCARIAN GOOGLE MAPS -->
                <div class="map-box">

                    <div class="map-search">
                        <h3>🔎 Cari Kantor BPJS Ketenagakerjaan</h3>

                        <p>
                            Masukkan nama kota atau alamat untuk mencari kantor
                            BPJS Ketenagakerjaan. Anda juga dapat menggunakan
                            lokasi perangkat untuk menemukan kantor di sekitar Anda.
                        </p>

                        <form id="formCariLokasi">
                            <input
                                type="text"
                                id="inputLokasi"
                                placeholder="Contoh: Depok atau Jakarta..."
                                aria-label="Nama tempat atau kota yang ingin dicari"
                                required
                            >

                            <button type="submit">Cari</button>
                        </form>

                        <button type="button" id="tombolLokasiTerdekat">
                            📍 Gunakan Lokasi Saya
                        </button>
                    </div>

                    <iframe
                        id="petaLokasi"
                        src="https://www.google.com/maps?q=Kantor+BPJS+Ketenagakerjaan+Indonesia&output=embed"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta lokasi kantor BPJS Ketenagakerjaan">
                    </iframe>

                    <div id="hasilKantorTerdekat">
                        <h4>Informasi Pencarian</h4>
                        <p>
                            Masukkan nama kota atau tekan tombol Gunakan Lokasi Saya
                            untuk mencari kantor BPJS Ketenagakerjaan di sekitar Anda.
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- AJAKAN LOGIN -->
    <div class="cta">
        <div class="container cta-inner">
            <div>
                <h2>Yuk, Perbarui Data Kepesertaan Anda!</h2>
                <p>
                    Login ke akun peserta untuk memeriksa dan mengajukan
                    pembaruan informasi kepesertaan.
                </p>
            </div>

            <a href="<?= site_url('login') ?>" class="btn btn-green">
                Login Peserta →
            </a>
        </div>
    </div>

</main>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-top">

            <div class="footer-brand">
                <strong>BPJAMSOSTEK</strong>
                <p>
                    Layanan informasi registrasi ulang kepesertaan untuk
                    membantu peserta memeriksa, memperbarui, dan memantau
                    informasi kepesertaan BPJS Ketenagakerjaan.
                </p>
            </div>

            <div class="footer-links">
                <a href="#beranda">Beranda</a>
                <a href="#layanan">Layanan</a>
                <a href="#informasi">Informasi</a>
                <a href="#bantuan">Bantuan</a>
                <a href="#kontak">Kontak</a>
            </div>

        </div>

        <div class="footer-bottom">
            © <?= date('Y') ?> Sistem Informasi Registrasi Ulang Kepesertaan. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', async function () {

    // ==================================================
    // 1. TANGGAL DAN WAKTU INDONESIA (WIB)
    // ==================================================

    const sekarang = new Date();

    const bagianTanggal = new Intl.DateTimeFormat('en-US', {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    }).formatToParts(sekarang);

    const ambilBagian = jenis =>
        bagianTanggal.find(item => item.type === jenis)?.value;

    const tahunSekarang = Number(ambilBagian('year'));
    const bulanSekarang = ambilBagian('month');
    const hariSekarang = ambilBagian('day');

    const tanggalKunci = `${bulanSekarang}-${hariSekarang}`;
    const tanggalISO = `${tahunSekarang}-${bulanSekarang}-${hariSekarang}`;

    const tanggalLengkap = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(sekarang);

    const TAHUN_BERDIRI_BPJAMSOSTEK = 1977;

    // ==================================================
    // 2. ELEMEN POPUP
    // ==================================================

    const popup = document.getElementById('popupSambutan');
    const popupOrnamen = document.getElementById('popupOrnamen');
    const popupJudul = document.getElementById('popupJudul');
    const popupTanggal = document.getElementById('popupTanggal');
    const popupPesan = document.getElementById('popupPesan');
    const tutupPopup = document.getElementById('tutupPopup');

    let ucapan = {
        ornamen: '👋',
        judul: 'Halo! Semoga Hari Anda Menyenangkan.',
        pesan: 'Selamat beraktivitas dan semoga segala urusan Anda berjalan lancar.',
        spesial: false
    };

    // ==================================================
    // 3. DAFTAR HARI PERINGATAN TANGGAL TETAP
    // ==================================================

    const hariPeringatan = {

        // JANUARI
        '01-01': {
            ornamen: '🎆',
            judul: 'Selamat Tahun Baru!',
            pesan: `Selamat datang di tahun ${tahunSekarang}! Semoga tahun ini membawa kesehatan, kebahagiaan, kesuksesan, dan semangat baru bagi kita semua.`
        },
        '01-10': {
            ornamen: '🌳',
            judul: 'Hari Gerakan Satu Juta Pohon',
            pesan: 'Mari bersama menjaga kelestarian lingkungan dengan menanam dan merawat pohon demi masa depan bumi yang lebih hijau.'
        },
        '01-15': {
            ornamen: '⚓',
            judul: 'Hari Dharma Samudera',
            pesan: 'Mari mengenang jasa dan pengorbanan para pahlawan laut yang telah berjuang demi kedaulatan bangsa Indonesia.'
        },
        '01-25': {
            ornamen: '🥗',
            judul: 'Hari Gizi Nasional',
            pesan: 'Mari tingkatkan kesadaran tentang pentingnya gizi seimbang untuk mewujudkan masyarakat yang sehat dan produktif.'
        },
        '01-26': {
            ornamen: '🌐',
            judul: 'Hari Kepabeanan Internasional',
            pesan: 'Mari menghargai peran kepabeanan dalam mendukung perdagangan dan perekonomian dunia.'
        },

        // FEBRUARI
        '02-02': {
            ornamen: '🌿',
            judul: 'Hari Lahan Basah Sedunia',
            pesan: 'Mari menjaga ekosistem lahan basah sebagai bagian penting dari keseimbangan alam.'
        },
        '02-04': {
            ornamen: '🎗️',
            judul: 'Hari Kanker Sedunia',
            pesan: 'Mari tingkatkan kesadaran tentang pencegahan, deteksi dini, dan dukungan bagi para penyintas kanker.'
        },
        '02-09': {
            ornamen: '📰',
            judul: 'Hari Pers Nasional',
            pesan: 'Terima kasih kepada seluruh insan pers yang berperan menyampaikan informasi secara akurat dan bertanggung jawab.'
        },
        '02-13': {
            ornamen: '📻',
            judul: 'Hari Radio Sedunia',
            pesan: 'Mari menghargai peran radio dalam menyampaikan informasi, pendidikan, dan hiburan kepada masyarakat.'
        },
        '02-14': {
            ornamen: '❤️',
            judul: 'Hari Kasih Sayang',
            pesan: 'Mari sebarkan kasih sayang, kepedulian, dan kebaikan kepada keluarga, sahabat, serta sesama.'
        },
        '02-21': {
            ornamen: '📚',
            judul: 'Hari Bahasa Ibu Internasional',
            pesan: 'Mari lestarikan bahasa daerah dan keberagaman bahasa sebagai bagian dari kekayaan budaya.'
        },

        // MARET
        '03-01': {
            ornamen: '🇮🇩',
            judul: 'Hari Penegakan Kedaulatan Negara',
            pesan: 'Mari mengenang perjuangan bangsa dalam mempertahankan kedaulatan dan kemerdekaan Indonesia.'
        },
        '03-03': {
            ornamen: '🐘',
            judul: 'Hari Satwa Liar Sedunia',
            pesan: 'Mari lindungi satwa liar dan habitatnya demi menjaga keseimbangan ekosistem.'
        },
        '03-08': {
            ornamen: '🌷',
            judul: 'Hari Perempuan Internasional',
            pesan: 'Mari menghargai kontribusi perempuan serta mendukung kesetaraan kesempatan dalam berbagai bidang kehidupan.'
        },
        '03-20': {
            ornamen: '😊',
            judul: 'Hari Kebahagiaan Internasional',
            pesan: 'Mari menghargai kebahagiaan, kesehatan, dan hubungan baik dengan sesama.'
        },
        '03-21': {
            ornamen: '🌲',
            judul: 'Hari Hutan Internasional',
            pesan: 'Mari menjaga hutan sebagai sumber kehidupan dan bagian penting dari keseimbangan bumi.'
        },
        '03-21': {
            ornamen: '📝',
            judul: 'Hari Puisi Sedunia',
            pesan: 'Mari rayakan keindahan bahasa, kreativitas, dan karya sastra.'
        },
        '03-22': {
            ornamen: '💧',
            judul: 'Hari Air Sedunia',
            pesan: 'Mari gunakan air secara bijak dan menjaga ketersediaan air bersih bagi generasi mendatang.'
        },
        '03-24': {
            ornamen: '🎗️',
            judul: 'Hari Tuberkulosis Sedunia',
            pesan: 'Mari tingkatkan kesadaran tentang pencegahan, pemeriksaan, dan penanganan tuberkulosis.'
        },
        '03-30': {
            ornamen: '🎬',
            judul: 'Hari Film Nasional',
            pesan: 'Mari dukung perkembangan perfilman Indonesia dan apresiasi karya para insan perfilman tanah air.'
        },

        // APRIL
        '04-02': {
            ornamen: '🧩',
            judul: 'Hari Peduli Autisme Sedunia',
            pesan: 'Mari membangun lingkungan yang inklusif, menghargai perbedaan, dan memberikan kesempatan yang setara bagi semua.'
        },
        '04-07': {
            ornamen: '🏥',
            judul: 'Hari Kesehatan Sedunia',
            pesan: 'Kesehatan merupakan aset berharga. Mari menjaga kesehatan diri dan keluarga dengan menerapkan pola hidup sehat.'
        },
        '04-09': {
            ornamen: '✈️',
            judul: 'Hari TNI Angkatan Udara',
            pesan: 'Mari menghargai pengabdian dan dedikasi prajurit TNI Angkatan Udara dalam menjaga kedaulatan Indonesia.'
        },
        '04-21': {
            ornamen: '🌺',
            judul: 'Selamat Hari Kartini!',
            pesan: 'Mari lanjutkan semangat R.A. Kartini dalam memperjuangkan pendidikan, kesetaraan, dan kesempatan bagi perempuan Indonesia.'
        },
        '04-22': {
            ornamen: '🌎',
            judul: 'Hari Bumi Sedunia',
            pesan: 'Mari bersama menjaga bumi melalui tindakan sederhana seperti mengurangi sampah, menghemat energi, dan merawat lingkungan.'
        },
        '04-23': {
            ornamen: '📖',
            judul: 'Hari Buku Sedunia',
            pesan: 'Mari tingkatkan minat membaca dan menjadikan pengetahuan sebagai bekal untuk masa depan.'
        },
        '04-25': {
            ornamen: '🦟',
            judul: 'Hari Malaria Sedunia',
            pesan: 'Mari tingkatkan kesadaran tentang pencegahan dan penanganan malaria.'
        },
        '04-26': {
            ornamen: '💡',
            judul: 'Hari Kekayaan Intelektual Sedunia',
            pesan: 'Mari menghargai kreativitas, inovasi, dan karya intelektual.'
        },
        '04-29': {
            ornamen: '💃',
            judul: 'Hari Tari Internasional',
            pesan: 'Mari lestarikan seni tari sebagai bagian dari kekayaan budaya dan identitas bangsa.'
        },

        // MEI
        '05-01': {
            ornamen: '👷',
            judul: 'Selamat Hari Buruh Internasional!',
            pesan: 'Terima kasih kepada seluruh pekerja atas dedikasi dan kontribusinya. Mari terus mendukung lingkungan kerja yang aman, adil, dan sejahtera.'
        },
        '05-02': {
            ornamen: '🎓',
            judul: 'Selamat Hari Pendidikan Nasional!',
            pesan: 'Mari terus membangun semangat belajar dan meningkatkan kualitas pendidikan demi masa depan bangsa.'
        },
        '05-03': {
            ornamen: '📰',
            judul: 'Hari Kebebasan Pers Sedunia',
            pesan: 'Mari mendukung kebebasan pers yang bertanggung jawab serta penyampaian informasi yang akurat.'
        },
        '05-04': {
            ornamen: '🚒',
            judul: 'Hari Pemadam Kebakaran Internasional',
            pesan: 'Terima kasih kepada seluruh petugas pemadam kebakaran atas keberanian dan pengabdiannya dalam melindungi masyarakat.'
        },
        '05-08': {
            ornamen: '🩸',
            judul: 'Hari Palang Merah Sedunia',
            pesan: 'Mari tingkatkan semangat kemanusiaan dan kepedulian untuk membantu sesama.'
        },
        '05-15': {
            ornamen: '👨‍👩‍👧‍👦',
            judul: 'Hari Keluarga Internasional',
            pesan: 'Keluarga adalah tempat tumbuhnya kasih sayang dan dukungan. Mari jaga keharmonisan dan kesejahteraan keluarga.'
        },
        '05-17': {
            ornamen: '📚',
            judul: 'Hari Buku Nasional',
            pesan: 'Mari tingkatkan budaya membaca dan menjadikan buku sebagai jendela ilmu pengetahuan.'
        },
        '05-20': {
            ornamen: '🇮🇩',
            judul: 'Hari Kebangkitan Nasional',
            pesan: 'Mari kobarkan semangat persatuan, perjuangan, dan kemajuan bangsa Indonesia.'
        },
        '05-31': {
            ornamen: '🚭',
            judul: 'Hari Tanpa Tembakau Sedunia',
            pesan: 'Mari dukung gaya hidup sehat dan lingkungan yang lebih baik.'
        },

        // JUNI
        '06-01': {
            ornamen: '🇮🇩',
            judul: 'Hari Lahir Pancasila',
            pesan: 'Mari jadikan nilai-nilai Pancasila sebagai pedoman dalam kehidupan bermasyarakat, berbangsa, dan bernegara.'
        },
        '06-05': {
            ornamen: '🌱',
            judul: 'Hari Lingkungan Hidup Sedunia',
            pesan: 'Mari bersama menjaga kelestarian lingkungan untuk kehidupan yang lebih baik.'
        },
        '06-08': {
            ornamen: '🌊',
            judul: 'Hari Laut Sedunia',
            pesan: 'Mari menjaga kebersihan laut dan melindungi kehidupan biota laut.'
        },
        '06-14': {
            ornamen: '🩸',
            judul: 'Hari Donor Darah Sedunia',
            pesan: 'Setetes darah dapat menyelamatkan nyawa. Mari tumbuhkan semangat berbagi melalui donor darah.'
        },
        '06-21': {
            ornamen: '🎵',
            judul: 'Hari Musik Sedunia',
            pesan: 'Mari rayakan musik sebagai bahasa universal yang menyatukan dan menginspirasi.'
        },
        '06-26': {
            ornamen: '🤝',
            judul: 'Hari Anti Narkoba Internasional',
            pesan: 'Mari bersama menciptakan lingkungan yang sehat dan bebas dari penyalahgunaan narkoba.'
        },

        // JULI
        '07-01': {
            ornamen: '👮',
            judul: 'Hari Bhayangkara',
            pesan: 'Terima kasih kepada seluruh anggota Kepolisian Republik Indonesia atas pengabdian dalam menjaga keamanan masyarakat.'
        },
        '07-12': {
            ornamen: '🤝',
            judul: 'Hari Koperasi Indonesia',
            pesan: 'Mari mendukung semangat gotong royong dan kemandirian ekonomi melalui koperasi.'
        },
        '07-23': {
            ornamen: '🧒',
            judul: 'Selamat Hari Anak Nasional!',
            pesan: 'Setiap anak berhak mendapatkan kasih sayang, perlindungan, pendidikan, dan kesempatan untuk meraih masa depan yang lebih baik.'
        },
        '07-29': {
            ornamen: '✈️',
            judul: 'Hari Bhakti TNI Angkatan Udara',
            pesan: 'Mari menghargai pengabdian prajurit TNI Angkatan Udara dalam menjaga kedaulatan negara.'
        },

        // AGUSTUS
        '08-10': {
            ornamen: '🇮🇩',
            judul: 'Hari Veteran Nasional',
            pesan: 'Mari mengenang dan menghargai jasa para veteran yang telah berjuang demi kemerdekaan dan keutuhan bangsa.'
        },
        '08-12': {
            ornamen: '🌍',
            judul: 'Hari Pemuda Internasional',
            pesan: 'Mari dukung kreativitas, potensi, dan peran generasi muda dalam membangun masa depan.'
        },
        '08-14': {
            ornamen: '⚜️',
            judul: 'Hari Pramuka',
            pesan: 'Salam Pramuka! Mari tanamkan semangat disiplin, mandiri, peduli, dan cinta tanah air.'
        },
        '08-17': {
            ornamen: '🇮🇩',
            judul: 'Dirgahayu Republik Indonesia!',
            pesan: 'Selamat memperingati Hari Kemerdekaan Republik Indonesia. Mari terus menjaga persatuan dan mengisi kemerdekaan dengan karya serta kontribusi terbaik.'
        },
        '08-19': {
            ornamen: '🤲',
            judul: 'Hari Kemanusiaan Sedunia',
            pesan: 'Mari menghargai para pekerja kemanusiaan dan terus menumbuhkan kepedulian terhadap sesama.'
        },

        // SEPTEMBER
        '09-08': {
            ornamen: '📖',
            judul: 'Hari Aksara Internasional',
            pesan: 'Mari dukung peningkatan kemampuan membaca dan menulis bagi seluruh masyarakat.'
        },
        '09-09': {
            ornamen: '🏃',
            judul: 'Hari Olahraga Nasional',
            pesan: 'Mari jadikan olahraga sebagai bagian dari gaya hidup sehat untuk tubuh yang kuat dan produktif.'
        },
        '09-16': {
            ornamen: '🌎',
            judul: 'Hari Perlindungan Lapisan Ozon Sedunia',
            pesan: 'Mari menjaga lingkungan dan mendukung upaya perlindungan lapisan ozon.'
        },
        '09-17': {
            ornamen: '🚆',
            judul: 'Hari Perhubungan Nasional',
            pesan: 'Mari mendukung transportasi yang aman, nyaman, dan terintegrasi bagi masyarakat.'
        },
        '09-21': {
            ornamen: '🕊️',
            judul: 'Hari Perdamaian Internasional',
            pesan: 'Mari menjaga kerukunan, menghargai perbedaan, dan menyebarkan perdamaian.'
        },
        '09-24': {
            ornamen: '🌾',
            judul: 'Hari Tani Nasional',
            pesan: 'Terima kasih kepada seluruh petani yang berperan penting dalam menjaga ketahanan pangan Indonesia.'
        },
        '09-27': {
            ornamen: '✈️',
            judul: 'Hari Pariwisata Sedunia',
            pesan: 'Mari dukung pariwisata berkelanjutan dan kenalkan kekayaan alam serta budaya Indonesia.'
        },
        '09-29': {
            ornamen: '❤️',
            judul: 'Hari Jantung Sedunia',
            pesan: 'Mari menjaga kesehatan jantung dengan pola hidup sehat, aktivitas fisik, dan pemeriksaan kesehatan.'
        },

        // OKTOBER
        '10-01': {
            ornamen: '🇮🇩',
            judul: 'Hari Kesaktian Pancasila',
            pesan: 'Mari memperkuat persatuan dan menjaga nilai-nilai Pancasila sebagai dasar kehidupan berbangsa.'
        },
        '10-02': {
            ornamen: '👘',
            judul: 'Hari Batik Nasional',
            pesan: 'Mari bangga menggunakan dan melestarikan batik sebagai warisan budaya Indonesia.'
        },
        '10-05': {
            ornamen: '🎖️',
            judul: 'Hari Tentara Nasional Indonesia',
            pesan: 'Terima kasih kepada seluruh prajurit TNI atas pengabdian dalam menjaga kedaulatan dan keutuhan Negara Kesatuan Republik Indonesia.'
        },
        '10-09': {
            ornamen: '📮',
            judul: 'Hari Pos Sedunia',
            pesan: 'Mari menghargai peran layanan pos dalam menghubungkan masyarakat dan mendukung komunikasi.'
        },
        '10-10': {
            ornamen: '🧠',
            judul: 'Hari Kesehatan Mental Sedunia',
            pesan: 'Kesehatan mental sama pentingnya dengan kesehatan fisik. Mari saling peduli dan menciptakan lingkungan yang mendukung.'
        },
        '10-16': {
            ornamen: '🌾',
            judul: 'Hari Pangan Sedunia',
            pesan: 'Mari mendukung ketahanan pangan dan mengurangi pemborosan makanan.'
        },
        '10-24': {
            ornamen: '🌐',
            judul: 'Hari Perserikatan Bangsa-Bangsa',
            pesan: 'Mari mendukung kerja sama internasional demi perdamaian dan kesejahteraan dunia.'
        },
        '10-27': {
            ornamen: '📺',
            judul: 'Hari Penerbangan Nasional',
            pesan: 'Mari menghargai perkembangan dunia penerbangan dan kontribusinya bagi konektivitas Indonesia.'
        },
        '10-28': {
            ornamen: '🇮🇩',
            judul: 'Hari Sumpah Pemuda',
            pesan: 'Satu tanah air, satu bangsa, satu bahasa: Indonesia. Mari terus menjaga semangat persatuan pemuda.'
        },

        // NOVEMBER
        '11-10': {
            ornamen: '🎖️',
            judul: 'Hari Pahlawan',
            pesan: 'Mari mengenang jasa para pahlawan dan melanjutkan perjuangan mereka melalui karya, pengabdian, dan kontribusi positif.'
        },
        '11-12': {
            ornamen: '👨‍👧',
            judul: 'Selamat Hari Ayah Nasional!',
            pesan: 'Terima kasih kepada seluruh ayah atas kasih sayang, perjuangan, tanggung jawab, dan pengorbanannya bagi keluarga.'
        },
        '11-14': {
            ornamen: '💙',
            judul: 'Hari Diabetes Sedunia',
            pesan: 'Mari tingkatkan kesadaran tentang pencegahan, deteksi dini, dan pengelolaan diabetes.'
        },
        '11-16': {
            ornamen: '🤝',
            judul: 'Hari Toleransi Internasional',
            pesan: 'Mari saling menghargai perbedaan dan membangun kehidupan yang damai serta harmonis.'
        },
        '11-19': {
            ornamen: '👨',
            judul: 'Hari Pria Internasional',
            pesan: 'Mari mendukung kesehatan, kesejahteraan, dan kontribusi positif pria dalam keluarga serta masyarakat.'
        },
        '11-20': {
            ornamen: '🌍',
            judul: 'Hari Anak Sedunia',
            pesan: 'Mari menghormati hak-hak anak dan mendukung setiap anak agar tumbuh dengan sehat, aman, serta bahagia.'
        },
        '11-21': {
            ornamen: '📺',
            judul: 'Hari Televisi Sedunia',
            pesan: 'Mari mendukung penyebaran informasi dan edukasi melalui media yang bertanggung jawab.'
        },
        '11-25': {
            ornamen: '👩‍🏫',
            judul: 'Selamat Hari Guru Nasional!',
            pesan: 'Terima kasih kepada seluruh guru atas dedikasi, ilmu, kesabaran, dan pengabdiannya dalam mendidik generasi penerus bangsa.'
        },

        // DESEMBER
        '12-01': {
            ornamen: '🎗️',
            judul: 'Hari AIDS Sedunia',
            pesan: 'Mari tingkatkan kesadaran, kepedulian, dan dukungan terhadap upaya pencegahan HIV dan AIDS.'
        },
        '12-03': {
            ornamen: '♿',
            judul: 'Hari Disabilitas Internasional',
            pesan: 'Mari ciptakan lingkungan yang inklusif, ramah, dan memberikan kesempatan setara bagi penyandang disabilitas.'
        },
        '12-09': {
            ornamen: '⚖️',
            judul: 'Hari Antikorupsi Sedunia',
            pesan: 'Mari membangun budaya jujur, transparan, dan bertanggung jawab dalam kehidupan sehari-hari.'
        },
        '12-10': {
            ornamen: '🕊️',
            judul: 'Hari Hak Asasi Manusia Sedunia',
            pesan: 'Mari menghormati hak asasi manusia dan menjunjung tinggi keadilan serta kesetaraan.'
        },
        '12-12': {
            ornamen: '🚚',
            judul: 'Hari Transmigrasi',
            pesan: 'Mari menghargai kontribusi program transmigrasi dalam mendukung pembangunan dan pemerataan wilayah Indonesia.'
        },
        '12-13': {
            ornamen: '🌊',
            judul: 'Hari Nusantara',
            pesan: 'Mari menjaga persatuan dan menghargai Indonesia sebagai negara kepulauan yang kaya akan budaya dan sumber daya.'
        },
        '12-15': {
            ornamen: '🎖️',
            judul: 'Hari Juang Kartika',
            pesan: 'Mari menghargai perjuangan dan pengabdian prajurit TNI Angkatan Darat.'
        },
        '12-19': {
            ornamen: '🇮🇩',
            judul: 'Hari Bela Negara',
            pesan: 'Mari wujudkan semangat bela negara melalui sikap disiplin, tanggung jawab, persatuan, dan kontribusi positif.'
        },
        '12-20': {
            ornamen: '🤝',
            judul: 'Hari Kesetiakawanan Sosial Nasional',
            pesan: 'Mari tumbuhkan kepedulian, gotong royong, dan semangat saling membantu dalam kehidupan bermasyarakat.'
        },
        '12-22': {
            ornamen: '🌷',
            judul: 'Selamat Hari Ibu!',
            pesan: 'Terima kasih kepada seluruh ibu atas kasih sayang, ketulusan, dan pengorbanannya. Semoga setiap ibu senantiasa diberikan kesehatan dan kebahagiaan.'
        },
        '12-31': {
            ornamen: '🎆',
            judul: 'Selamat Menyambut Tahun Baru!',
            pesan: `Terima kasih telah menjadi bagian dari perjalanan tahun ${tahunSekarang}. Semoga tahun berikutnya membawa harapan, kesehatan, dan keberhasilan yang lebih baik.`
        }

    };

    // Tampilkan ucapan tanggal tetap jika ada
    if (hariPeringatan[tanggalKunci]) {
        ucapan = {
            ...hariPeringatan[tanggalKunci],
            spesial: true
        };
    }

    // ==================================================
    // 4. MENGHITUNG TANGGAL PASKAH SETIAP TAHUN
    // ==================================================

    function hitungTanggalPaskah(tahun) {

        const a = tahun % 19;
        const b = Math.floor(tahun / 100);
        const c = tahun % 100;
        const d = Math.floor(b / 4);
        const e = b % 4;
        const f = Math.floor((b + 8) / 25);
        const g = Math.floor((b - f + 1) / 3);
        const h = (19 * a + b - d - g + 15) % 30;
        const i = Math.floor(c / 4);
        const k = c % 4;
        const l = (32 + 2 * e + 2 * i - h - k) % 7;
        const m = Math.floor((a + 11 * h + 22 * l) / 451);

        const bulan = Math.floor((h + l - 7 * m + 114) / 31);
        const hari = ((h + l - 7 * m + 114) % 31) + 1;

        return `${String(bulan).padStart(2, '0')}-${String(hari).padStart(2, '0')}`;
    }

    const tanggalPaskah = hitungTanggalPaskah(tahunSekarang);

    if (tanggalKunci === tanggalPaskah) {
        ucapan = {
            ornamen: '✝️',
            judul: 'Selamat Hari Paskah!',
            pesan: 'Selamat Hari Paskah bagi umat Kristen dan Katolik yang merayakan. Semoga Paskah membawa harapan baru, sukacita, kedamaian, dan kasih dalam kehidupan.',
            spesial: true
        };
    }

    // ==================================================
    // 5. MENGAMBIL KALENDER LIBUR NASIONAL DINAMIS
    // ==================================================

    async function ambilHariLiburResmi() {

        const alamatAPI =
            'https://api.glianalabs.com/v1/tools/hari-libur?date=' +
            encodeURIComponent(tanggalISO);

        const controller = new AbortController();

        const batasWaktu = setTimeout(function () {
            controller.abort();
        }, 7000);

        try {

            const response = await fetch(alamatAPI, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Kalender tidak dapat diakses.');
            }

            const data = await response.json();

            // Pastikan tanggal yang diterima sesuai dengan hari ini
            if (data.tanggal !== tanggalISO) {
                throw new Error('Tanggal kalender tidak sesuai.');
            }

            // Tidak ada libur nasional maupun cuti bersama
            if (data.libur !== true && data.cuti_bersama !== true) {
                return;
            }

            const keterangan = String(data.keterangan || '').trim();
            const nama = keterangan.toLowerCase();

            let ucapanResmi = null;

            // IDULFITRI
            if (
                nama.includes('idulfitri') ||
                nama.includes('idul fitri') ||
                nama.includes('lebaran')
            ) {
                ucapanResmi = {
                    ornamen: '🌙',
                    judul: 'Selamat Hari Raya Idulfitri!',
                    pesan: 'Mohon maaf lahir dan batin. Selamat merayakan hari kemenangan bagi umat Islam yang merayakan. Semoga kebahagiaan, kedamaian, dan keberkahan menyertai kita semua.'
                };
            }

            // IDULADHA
            else if (
                nama.includes('iduladha') ||
                nama.includes('idul adha')
            ) {
                ucapanResmi = {
                    ornamen: '🕌',
                    judul: 'Selamat Hari Raya Iduladha!',
                    pesan: 'Selamat Hari Raya Iduladha bagi umat Islam yang merayakan. Semoga semangat berkurban mengajarkan keikhlasan, kepedulian, dan berbagi kepada sesama.'
                };
            }

            // TAHUN BARU ISLAM
            else if (
                nama.includes('muharam') ||
                nama.includes('tahun baru islam')
            ) {
                ucapanResmi = {
                    ornamen: '🌙',
                    judul: 'Selamat Tahun Baru Islam!',
                    pesan: 'Semoga tahun baru Hijriah membawa semangat baru untuk menjadi pribadi yang lebih baik.'
                };
            }

            // ISRA MIKRAJ
            else if (
                nama.includes('isra') ||
                nama.includes('mikraj') ||
                nama.includes('miraj')
            ) {
                ucapanResmi = {
                    ornamen: '🌙',
                    judul: 'Selamat Memperingati Isra Mikraj!',
                    pesan: 'Semoga peringatan Isra Mikraj membawa inspirasi untuk meningkatkan keimanan, kebaikan, dan kepedulian dalam kehidupan.'
                };
            }

            // MAULID NABI
            else if (nama.includes('maulid')) {
                ucapanResmi = {
                    ornamen: '🌙',
                    judul: 'Selamat Memperingati Maulid Nabi Muhammad SAW!',
                    pesan: 'Mari meneladani akhlak mulia, kesabaran, kejujuran, dan kasih sayang Rasulullah SAW dalam kehidupan sehari-hari.'
                };
            }

            // IMLEK
            else if (
                nama.includes('imlek') ||
                nama.includes('tahun baru cina') ||
                nama.includes('chinese new year')
            ) {
                ucapanResmi = {
                    ornamen: '🏮',
                    judul: 'Selamat Tahun Baru Imlek!',
                    pesan: 'Selamat Tahun Baru Imlek bagi masyarakat yang merayakan. Semoga tahun yang baru membawa kesehatan, kebahagiaan, kedamaian, dan kesejahteraan.'
                };
            }

            // NYEPI
            else if (nama.includes('nyepi')) {
                ucapanResmi = {
                    ornamen: '🕉️',
                    judul: 'Selamat Hari Raya Nyepi!',
                    pesan: 'Selamat Hari Raya Nyepi bagi umat Hindu yang merayakan. Semoga keheningan membawa kedamaian, introspeksi, keseimbangan, dan keharmonisan dalam kehidupan.'
                };
            }

            // WAISAK
            else if (nama.includes('waisak')) {
                ucapanResmi = {
                    ornamen: '🪷',
                    judul: 'Selamat Hari Raya Waisak!',
                    pesan: 'Selamat Hari Raya Waisak bagi umat Buddha yang merayakan. Semoga kebijaksanaan, kedamaian, cinta kasih, dan welas asih senantiasa menyertai kehidupan.'
                };
            }

            // NATAL
            else if (
                nama.includes('natal') ||
                nama.includes('kelahiran yesus')
            ) {
                ucapanResmi = {
                    ornamen: '🎄',
                    judul: 'Selamat Hari Natal!',
                    pesan: 'Selamat Hari Natal bagi umat Kristiani yang merayakan. Semoga damai, kasih, sukacita, dan harapan senantiasa menyertai kita semua.'
                };
            }

            // WAFAT YESUS / JUMAT AGUNG
            else if (
                nama.includes('wafat yesus') ||
                nama.includes('jumat agung') ||
                nama.includes('wafat isa')
            ) {
                ucapanResmi = {
                    ornamen: '✝️',
                    judul: 'Memperingati Jumat Agung',
                    pesan: 'Semoga peringatan Jumat Agung membawa kedamaian, kasih, dan pengharapan bagi umat Kristiani yang memperingati.'
                };
            }

            // KENAIKAN YESUS KRISTUS
            else if (nama.includes('kenaikan')) {
                ucapanResmi = {
                    ornamen: '✝️',
                    judul: 'Selamat Memperingati Kenaikan Yesus Kristus!',
                    pesan: 'Semoga hari peringatan ini membawa kedamaian, harapan, dan sukacita bagi umat Kristiani yang merayakan.'
                };
            }

            // CUTI BERSAMA
            else if (data.cuti_bersama === true) {
                ucapanResmi = {
                    ornamen: '📅',
                    judul: 'Selamat Menikmati Cuti Bersama!',
                    pesan: keterangan
                        ? `Hari ini merupakan cuti bersama dalam rangka ${keterangan}. Semoga waktu libur dapat dimanfaatkan untuk beristirahat dan berkumpul bersama keluarga.`
                        : 'Selamat menikmati waktu cuti bersama. Semoga waktu libur dapat dimanfaatkan untuk beristirahat dan berkumpul bersama keluarga.'
                };
            }

            // HARI LIBUR NASIONAL LAINNYA
            else if (keterangan) {
                ucapanResmi = {
                    ornamen: '📅',
                    judul: `Selamat Memperingati ${keterangan}!`,
                    pesan: `Hari ini merupakan hari libur nasional dalam rangka ${keterangan}. Semoga hari ini membawa kedamaian dan kebahagiaan bagi kita semua.`
                };
            }

            if (ucapanResmi) {
                ucapan = {
                    ...ucapanResmi,
                    spesial: true
                };
            }

        } catch (error) {

            console.warn(
                'Data kalender belum dapat diakses. Menggunakan daftar peringatan bawaan.',
                error
            );

        } finally {
            clearTimeout(batasWaktu);
        }
    }

    // Tunggu data kalender selesai diperiksa
    await ambilHariLiburResmi();

    // ==================================================
    // 6. ULANG TAHUN BPJAMSOSTEK
    // PRIORITAS TERTINGGI SETIAP 5 DESEMBER
    // ==================================================

    if (tanggalKunci === '12-05') {

        const usiaBPJAMSOSTEK =
            tahunSekarang - TAHUN_BERDIRI_BPJAMSOSTEK;

        ucapan = {
            ornamen: '🎉',
            judul: `Selamat Ulang Tahun ke-${usiaBPJAMSOSTEK} BPJS Ketenagakerjaan!`,
            pesan: `Terus berkomitmen memberikan perlindungan dan pelayanan terbaik bagi seluruh pekerja Indonesia. Semoga BPJS Ketenagakerjaan semakin maju, terpercaya, dan senantiasa memberikan manfaat bagi masyarakat. Berdiri sejak 5 Desember 1977.`,
            spesial: true
        };
    }

    // ==================================================
    // 7. MENAMPILKAN POPUP
    // ==================================================

    popupOrnamen.textContent = ucapan.ornamen;
    popupJudul.textContent = ucapan.judul;
    popupTanggal.textContent = tanggalLengkap;
    popupPesan.textContent = ucapan.pesan;

    if (ucapan.spesial) {
        popup.classList.add('hari-spesial');
    }

    popup.classList.add('aktif');

    tutupPopup.addEventListener('click', function () {
        popup.classList.remove('aktif');
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            popup.classList.remove('aktif');
        }
    });

    // ==================================================
    // 8. PENCARIAN GOOGLE MAPS
    // ==================================================

    const formCari = document.getElementById('formCariLokasi');
    const inputLokasi = document.getElementById('inputLokasi');
    const tombolLokasi = document.getElementById('tombolLokasiTerdekat');
    const hasilKantor = document.getElementById('hasilKantorTerdekat');
    const petaLokasi = document.getElementById('petaLokasi');

    function buatUrlGoogleMaps(kataKunci) {
        return 'https://www.google.com/maps?q=' +
            encodeURIComponent(kataKunci) +
            '&output=embed';
    }

    function perbaruiPeta(kataKunci) {
        petaLokasi.src = buatUrlGoogleMaps(kataKunci);
    }

    function tampilkanInformasi(judul, pesan) {

        hasilKantor.innerHTML = '';

        const heading = document.createElement('h4');
        heading.textContent = judul;

        const paragraf = document.createElement('p');
        paragraf.textContent = pesan;

        hasilKantor.appendChild(heading);
        hasilKantor.appendChild(paragraf);
    }

    // PENCARIAN KOTA ATAU ALAMAT
    formCari.addEventListener('submit', function (event) {

        event.preventDefault();

        const lokasi = inputLokasi.value.trim();

        if (!lokasi) {
            tampilkanInformasi(
                'Lokasi Belum Diisi',
                'Silakan masukkan nama kota atau alamat terlebih dahulu.'
            );
            return;
        }

        const kataKunci = 'Kantor BPJS Ketenagakerjaan di ' + lokasi;

        tampilkanInformasi(
            'Pencarian Lokasi',
            'Menampilkan hasil pencarian kantor BPJS Ketenagakerjaan untuk lokasi: ' + lokasi
        );

        perbaruiPeta(kataKunci);
    });

    // PENCARIAN MENGGUNAKAN GPS
    tombolLokasi.addEventListener('click', function () {

        if (!navigator.geolocation) {

            tampilkanInformasi(
                'Fitur Lokasi Tidak Didukung',
                'Browser yang digunakan tidak mendukung fitur lokasi perangkat.'
            );

            return;
        }

        tombolLokasi.disabled = true;
        tombolLokasi.textContent = 'Sedang mengambil lokasi...';

        tampilkanInformasi(
            'Mengambil Lokasi',
            'Mohon tunggu. Browser sedang meminta dan mengambil lokasi perangkat Anda.'
        );

        navigator.geolocation.getCurrentPosition(

            function (posisi) {

                const latitude = posisi.coords.latitude;
                const longitude = posisi.coords.longitude;

                const koordinat = latitude + ',' + longitude;

                const kataKunci =
                    'Kantor BPJS Ketenagakerjaan near ' + koordinat;

                perbaruiPeta(kataKunci);

                tampilkanInformasi(
                    'Lokasi Berhasil Ditemukan',
                    'Koordinat perangkat Anda: ' +
                    latitude.toFixed(6) + ', ' +
                    longitude.toFixed(6) +
                    '. Peta menampilkan pencarian kantor BPJS Ketenagakerjaan di sekitar lokasi tersebut.'
                );

                tombolLokasi.disabled = false;
                tombolLokasi.textContent = '📍 Gunakan Lokasi Saya';
            },

            function (error) {

                let pesan = 'Lokasi perangkat tidak dapat diakses.';

                if (error.code === 1) {
                    pesan =
                        'Izin lokasi ditolak. Silakan izinkan akses lokasi melalui pengaturan browser.';
                } else if (error.code === 2) {
                    pesan =
                        'Informasi lokasi tidak tersedia. Periksa GPS atau koneksi perangkat Anda.';
                } else if (error.code === 3) {
                    pesan =
                        'Waktu pengambilan lokasi habis. Silakan coba kembali.';
                }

                tampilkanInformasi(
                    'Lokasi Tidak Berhasil Diambil',
                    pesan
                );

                tombolLokasi.disabled = false;
                tombolLokasi.textContent = '📍 Gunakan Lokasi Saya';
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });

});
</script>

</body>
</html>