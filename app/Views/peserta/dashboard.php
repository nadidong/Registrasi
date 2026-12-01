<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --blue: #0877bd;
            --dark-blue: #07518a;
            --light-blue: #eaf6ff;
            --green: #27a65b;
            --yellow: #ffcf24;
            --text: #263746;
            --muted: #718096;
            --border: #e0ebf4;
            --bg: #f3f8fd;
        }

        html, body {
            height: 100%;
            overflow: hidden;
        }

        body {
            background:
                radial-gradient(ellipse at 10% 5%, #e0f2ff 0%, transparent 35%),
                radial-gradient(ellipse at 95% 45%, #e8f5ff 0%, transparent 32%),
                var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .layout {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            padding: 24px 17px;
            background: #fff;
            border-right: 1px solid var(--border);
            box-shadow: 4px 0 15px rgba(20, 70, 110, .04);
            overflow: hidden;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 4px 25px;
            color: var(--dark-blue);
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand h2 {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
        }

        .sidebar-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 10px;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #cbddeb;
            border-radius: 10px;
        }

        .menu-label {
            margin: 25px 8px 12px;
            color: #91a2b2;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            color: #617487;
            font-size: 12px;
            font-weight: 600;
            border-radius: 9px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            color: var(--blue);
            background: #eaf6ff;
        }

        .menu-icon {
            width: 23px;
            text-align: center;
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .help-box {
            padding: 15px;
            background: #f0f8ff;
            border: 1px solid #d9ebfa;
            border-radius: 11px;
        }

        .help-box h4 {
            margin-bottom: 8px;
            color: var(--dark-blue);
            font-size: 12px;
        }

        .help-box p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        .logout {
            display: block;
            margin-top: 15px;
            padding: 12px;
            color: #d94b4b;
            background: #fff5f5;
            border-radius: 9px;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
        }

        .logout:hover {
            background: #ffe8e8;
        }

        /* AREA UTAMA */
        .main-area {
            flex: 1;
            min-width: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .topbar {
            min-height: 78px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 32px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 10;
        }

        .breadcrumb {
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 11px;
        }

        .topbar h3 {
            color: var(--dark-blue);
            font-size: 17px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--blue);
            background: linear-gradient(145deg, #eaf6ff, #cce8fc);
            border: 2px solid #c5e4fa;
            border-radius: 50%;
            font-size: 20px;
        }

        .profile-info strong {
            display: block;
            max-width: 180px;
            overflow-wrap: anywhere;
            font-size: 12px;
        }

        .profile-info span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        .content-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .content {
            width: 100%;
            max-width: 1450px;
            margin: auto;
            padding: 30px 32px;
        }

        /* SAPAAN */
        .welcome {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            min-height: 210px;
            padding: 32px;
            color: #fff;
            background: linear-gradient(115deg, #0877bd, #07518a);
            border-radius: 17px;
            box-shadow: 0 8px 22px rgba(8, 119, 189, .15);
        }

        .welcome::before,
        .welcome::after {
            content: "";
            position: absolute;
            border: 30px solid rgba(255,255,255,.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome::before {
            width: 230px;
            height: 230px;
            right: -65px;
            top: -120px;
        }

        .welcome::after {
            width: 110px;
            height: 110px;
            right: 110px;
            bottom: -100px;
        }

        .welcome-text {
            position: relative;
            z-index: 1;
            max-width: 700px;
        }

        .welcome-label {
            display: inline-block;
            margin-bottom: 14px;
            padding: 7px 11px;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            font-size: 10px;
            letter-spacing: .5px;
        }

        .welcome h1 {
            margin-bottom: 10px;
            font-size: 27px;
            line-height: 1.4;
        }

        .welcome p {
            max-width: 590px;
            color: #e5f4ff;
            font-size: 12px;
            line-height: 1.8;
        }

        /* JUDUL BAGIAN */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 30px 0 17px;
        }

        .section-heading h2 {
            margin-bottom: 6px;
            color: var(--dark-blue);
            font-size: 18px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .section-tag {
            padding: 8px 11px;
            color: var(--muted);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 10px;
        }

        /* RINGKASAN */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            min-width: 0;
            padding: 22px;
            background: linear-gradient(145deg, #fff, #fafdff);
            border: 1px solid #d6eaff;
            border-radius: 17px;
            box-shadow: 0 7px 18px rgba(8, 119, 189, .06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 17px;
        }

        .stat-icon {
            width: 41px;
            height: 41px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            background: var(--light-blue);
            border-radius: 11px;
            font-size: 19px;
        }

        .stat-status {
            padding: 6px 9px;
            color: #8a6500;
            background: #fff5d8;
            border-radius: 20px;
            font-size: 10px;
        }

        .stat-card h3 {
            margin-bottom: 8px;
            color: #667788;
            font-size: 12px;
            font-weight: normal;
        }

        .stat-value {
            color: var(--dark-blue);
            font-size: 18px;
            font-weight: bold;
        }

        .stat-description {
            margin-top: 8px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        /* LAYANAN */
        .services {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
        }

        .service-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-width: 0;
            padding: 24px;
            background: linear-gradient(145deg, #fff, #f5fbff);
            border: 1px solid #d3e8fa;
            border-radius: 19px;
            box-shadow: 0 8px 20px rgba(7, 81, 138, .07);
            transition: transform .2s, box-shadow .2s;
        }

        .service-card::before {
            content: "";
            position: absolute;
            top: -48px;
            right: -36px;
            width: 105px;
            height: 105px;
            background: rgba(8, 119, 189, .05);
            border-radius: 50%;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 13px 26px rgba(7, 81, 138, .12);
        }

        .service-icon {
            position: relative;
            z-index: 1;
            width: 47px;
            height: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
            color: var(--blue);
            background: var(--light-blue);
            border-radius: 12px;
            font-size: 22px;
        }

        .service-card h3 {
            position: relative;
            z-index: 1;
            margin-bottom: 9px;
            color: var(--dark-blue);
            font-size: 15px;
        }

        .service-card p {
            position: relative;
            z-index: 1;
            flex: 1;
            margin-bottom: 19px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .service-link {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            color: #fff;
            background: linear-gradient(135deg, #1198e0, #075da8);
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .service-link:hover {
            background: linear-gradient(135deg, #0877bd, #06477f);
            transform: translateY(-2px);
        }

        /* PANDUAN */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 17px;
            margin-top: 24px;
        }

        .panel {
            padding: 24px;
            background: linear-gradient(145deg, #fff, #fafdff);
            border: 1px solid #d6eaff;
            border-radius: 17px;
            box-shadow: 0 7px 19px rgba(7, 81, 138, .06);
        }

        .panel h3 {
            margin-bottom: 19px;
            color: var(--dark-blue);
            font-size: 15px;
        }

        .step {
            display: flex;
            gap: 12px;
            margin-bottom: 17px;
        }

        .step:last-child {
            margin-bottom: 0;
        }

        .step-number {
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--blue);
            background: var(--light-blue);
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
        }

        .step h4 {
            margin-bottom: 5px;
            font-size: 12px;
        }

        .step p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .notice {
            margin-bottom: 15px;
            padding: 14px;
            background: #fff9e9;
            border: 1px solid #f6e5ad;
            border-radius: 10px;
        }

        .notice strong {
            display: block;
            margin-bottom: 7px;
            color: #8b6710;
            font-size: 12px;
        }

        .notice p {
            color: #7c6a3d;
            font-size: 11px;
            line-height: 1.8;
        }

        .contact-info {
            color: var(--muted);
            font-size: 12px;
            line-height: 2;
        }

        .contact-info strong {
            color: var(--text);
        }

        footer {
            margin-top: 15px;
            padding: 22px 30px;
            color: var(--muted);
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 11px;
            line-height: 1.8;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
            }

            .content {
                padding: 25px 22px;
            }

            .topbar {
                padding: 16px 22px;
            }

            .stats,
            .services {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .welcome {
                padding: 27px;
            }
        }

        @media (max-width: 760px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                padding: 12px 15px;
            }

            .brand {
                padding-bottom: 13px;
            }

            .menu-label,
            .sidebar-bottom {
                display: none;
            }

            .menu {
                flex-direction: row;
                overflow-x: auto;
                padding-top: 12px;
            }

            .menu a {
                flex-shrink: 0;
                padding: 10px;
                font-size: 11px;
            }

            .topbar {
                min-height: 65px;
                padding: 13px 18px;
            }

            .profile-info {
                display: none;
            }

            .main-area {
                height: 0;
                flex: 1;
                min-height: 0;
            }

            .content {
                padding: 20px 15px;
            }

            .welcome {
                min-height: auto;
                padding: 24px 20px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .stats,
            .services,
            .bottom-grid {
                grid-template-columns: 1fr;
            }

            .section-heading {
                align-items: flex-start;
            }

            footer {
                padding: 20px 15px;
            }
        }

        @media (max-width: 420px) {
            .section-tag {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="<?= site_url('/') ?>" class="brand">
            <img
                class="brand-logo"
                src="https://www.bpjsketenagakerjaan.go.id/assets/uploads/news/27102023_091008_dorong_universal_coverage,_pemerintah_kaji_skema_pbi_jamsostek.png"
                alt="Logo BPJS Ketenagakerjaan"
            >

            <div>
                <h2>BPJAMSOSTEK</h2>
                <p>Portal Peserta</p>
            </div>
        </a>

        <div class="sidebar-scroll">

            <p class="menu-label">MENU UTAMA</p>

            <nav class="menu">
                <a href="<?= site_url('peserta/dashboard') ?>" class="active">
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="<?= site_url('peserta/registrasi-ulang') ?>">
                    <span class="menu-icon">📝</span>
                    Registrasi Ulang
                </a>

                <a href="<?= site_url('peserta/data-kepesertaan') ?>">
                    <span class="menu-icon">👤</span>
                    Data Kepesertaan
                </a>

                <a href="<?= site_url('peserta/status-verifikasi') ?>">
                    <span class="menu-icon">✓</span>
                    Status &amp; Riwayat
                </a>

                <a href="#panduan">
                    <span class="menu-icon">ⓘ</span>
                    Bantuan
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="help-box">
                    <h4>Butuh Bantuan?</h4>
                    <p>
                        Baca panduan registrasi ulang untuk mengetahui
                        tahapan pengajuan dan pemeriksaan data.
                    </p>
                </div>

                <a href="<?= site_url('logout') ?>" class="logout">
                    ↪ &nbsp; Keluar dari Akun
                </a>
            </div>

        </div>
    </aside>

    <!-- AREA UTAMA -->
    <div class="main-area">

        <header class="topbar">
            <div>
                <p class="breadcrumb">Portal Peserta / Dashboard</p>
                <h3>Dashboard Peserta</h3>
            </div>

            <div class="profile">
                <div class="avatar" aria-hidden="true">👤</div>

                <div class="profile-info">
                    <strong>
                        <?= esc(session()->get('nama') ?? 'Peserta') ?>
                    </strong>
                    <span>Peserta BPJS Ketenagakerjaan</span>
                </div>
            </div>
        </header>

        <div class="content-scroll">

            <main class="content">

                <!-- SAPAAN -->
                <section class="welcome">
                    <div class="welcome-text">
                        <span class="welcome-label">
                            PORTAL REGISTRASI ULANG
                        </span>

                        <h1>
                            Selamat datang,<br>
                            <?= esc(session()->get('nama') ?? 'Peserta') ?>
                        </h1>

                        <p>
                            Kelola informasi kepesertaanmu melalui satu tempat.
                            Ajukan perubahan data yang diperlukan, unggah dokumen
                            pendukung, dan pantau hasil pemeriksaan petugas.
                        </p>
                    </div>
                </section>

                <!-- RINGKASAN -->
                <div class="section-heading">
                    <div>
                        <h2>Ringkasan Pengajuan</h2>
                        <p>Informasi singkat mengenai perkembangan pengajuanmu.</p>
                    </div>

                    <span class="section-tag">Rekap Pengajuan</span>
                </div>

                <?php
                $jumlahDiajukan = $jumlahDiajukan ?? 0;
                $jumlahDiverifikasi = $jumlahDiverifikasi ?? 0;
                $jumlahDisetujui = $jumlahDisetujui ?? 0;
                ?>

                <section class="stats">

                    <!-- DIAJUKAN -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">📝</div>
                            <span class="stat-status">Total Pengajuan</span>
                        </div>

                        <h3>Diajukan</h3>

                        <div class="stat-value">
                            <?= esc($jumlahDiajukan) ?>
                        </div>

                        <p class="stat-description">
                            Jumlah seluruh pengajuan yang pernah kamu kirim,
                            termasuk yang masih diproses, sudah disetujui, atau ditolak.
                        </p>
                    </div>

                    <!-- DIVERIFIKASI -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">🔍</div>
                            <span class="stat-status">Pemeriksaan</span>
                        </div>

                        <h3>Diverifikasi</h3>

                        <div class="stat-value">
                            <?= esc($jumlahDiverifikasi) ?>
                        </div>

                        <p class="stat-description">
                            Jumlah pengajuan yang sedang berada pada tahap
                            menunggu persetujuan atau telah selesai diverifikasi
                            oleh petugas.
                        </p>
                    </div>

                    <!-- DISETUJUI -->
                    <div class="stat-card">
                        <div class="stat-top">
                            <div class="stat-icon">✓</div>
                            <span class="stat-status">Disetujui</span>
                        </div>

                        <h3>Disetujui</h3>

                        <div class="stat-value">
                            <?= esc($jumlahDisetujui) ?>
                        </div>

                        <p class="stat-description">
                            Jumlah pengajuan yang telah diterima dan disetujui
                            oleh petugas.
                        </p>
                    </div>

                </section>

                <!-- LAYANAN UTAMA -->
                <div class="section-heading" id="layanan">
                    <div>
                        <h2>Layanan Peserta</h2>
                        <p>
                            Akses layanan untuk mengelola dan memantau
                            informasi kepesertaanmu.
                        </p>
                    </div>
                </div>

                <section class="services">

                    <article class="service-card">
                        <div class="service-icon">📝</div>

                        <h3>Registrasi Ulang</h3>

                        <p>
                            Pilih data yang ingin diperbarui, mulai dari data diri,
                            susunan keluarga, kontak darurat, pekerjaan,
                            hingga rekening bank. Sertakan dokumen pendukung
                            sesuai kategori pengajuan.
                        </p>

                        <a
                            href="<?= site_url('peserta/registrasi-ulang') ?>"
                            class="service-link"
                        >
                            Mulai Pengajuan &nbsp; →
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon">👤</div>

                        <h3>Data Kepesertaan</h3>

                        <p>
                            Lihat informasi kepesertaan dan data peserta
                            yang tersimpan pada sistem.
                        </p>

                        <a
                            href="<?= site_url('peserta/data-kepesertaan') ?>"
                            class="service-link"
                        >
                            Lihat Data &nbsp; →
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon">✓</div>

                        <h3>Status &amp; Riwayat</h3>

                        <p>
                            Pantau perkembangan pengajuan, lihat tanggal
                            pengiriman, serta baca catatan perbaikan
                            dari petugas jika ada.
                        </p>

                        <a
                            href="<?= site_url('peserta/status-verifikasi') ?>"
                            class="service-link"
                        >
                            Lihat Status &nbsp; →
                        </a>
                    </article>

                </section>

                <!-- PANDUAN DAN INFORMASI -->
                <section class="bottom-grid" id="panduan">

                    <div class="panel">
                        <h3>Alur Registrasi Ulang</h3>

                        <div class="step">
                            <div class="step-number">1</div>
                            <div>
                                <h4>Pilih Data yang Akan Diperbarui</h4>
                                <p>
                                    Pilih kategori Data Diri, Susunan Keluarga,
                                    Kontak Darurat, Pekerjaan, atau Rekening Bank.
                                </p>
                            </div>
                        </div>

                        <div class="step">
                            <div class="step-number">2</div>
                            <div>
                                <h4>Lengkapi Formulir</h4>
                                <p>
                                    Isi informasi sesuai kategori yang dipilih
                                    dan pastikan data sudah benar.
                                </p>
                            </div>
                        </div>

                        <div class="step">
                            <div class="step-number">3</div>
                            <div>
                                <h4>Unggah Dokumen Pendukung</h4>
                                <p>
                                    Lampirkan dokumen yang diperlukan
                                    sesuai jenis perubahan data.
                                </p>
                            </div>
                        </div>

                        <div class="step">
                            <div class="step-number">4</div>
                            <div>
                                <h4>Pemeriksaan Petugas</h4>
                                <p>
                                    Petugas akan memeriksa pengajuan.
                                    Pantau hasilnya melalui menu Status &amp; Riwayat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="panel">
                        <h3>Informasi Penting</h3>

                        <div class="notice">
                            <strong>ⓘ Periksa Data Sebelum Mengirim</strong>
                            <p>
                                Pastikan informasi yang dimasukkan benar
                                dan dokumen pendukung dapat dibaca dengan jelas.
                                Jika petugas meminta perbaikan, ikuti catatan
                                yang diberikan pada pengajuan.
                            </p>
                        </div>

                        <div class="contact-info">
                            <strong>Kategori perubahan data:</strong><br>
                            ✓ Data diri<br>
                            ✓ Susunan keluarga<br>
                            ✓ Kontak darurat<br>
                            ✓ Data pekerjaan<br>
                            ✓ Rekening bank
                        </div>
                    </div>

                </section>

            </main>

            <footer>
                Simulasi Registrasi Ulang Kepesertaan — BPJAMSOSTEK<br>
                Proyek pembelajaran, bukan layanan resmi BPJS Ketenagakerjaan.
            </footer>

        </div>
    </div>
</div>
</body>
</html>
