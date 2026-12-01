
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        :root {
            --blue: #0878c9;
            --dark-blue: #07518a;
            --light-blue: #eaf5ff;
            --green: #27a65b;
            --yellow: #ffcf24;
            --text: #263746;
            --muted: #718096;
            --border: #dfebf5;
            --bg: #f3f8fd;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            height: 100%;
            overflow: hidden;
        }

        body {
            color: var(--text);
            background: var(--bg);
        }

        a {
            text-decoration: none;
        }

        /* LAYOUT UTAMA */
        .layout {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            background: white;
            border-right: 1px solid var(--border);
            overflow: hidden;
        }

        /* LOGO BPJAMSOSTEK */
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            padding: 24px 20px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            object-fit: contain;
        }

        .brand h2 {
            color: var(--blue);
            font-size: 16px;
        }

        .brand p {
            margin-top: 5px;
            color: var(--muted);
            font-size: 10px;
        }

        /* MENU SIDEBAR */
        .sidebar-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 10px 16px 20px;
            scrollbar-width: thin;
            scrollbar-color: #b8d5eb #f3f8fd;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-scroll::-webkit-scrollbar-track {
            background: #f3f8fd;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #b8d5eb;
            border-radius: 10px;
        }

        .menu-label {
            margin: 20px 10px 12px;
            color: #9aa8b5;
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
            gap: 11px;
            padding: 12px;
            color: #667788;
            border-radius: 9px;
            font-size: 12px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            color: var(--blue);
            background: var(--light-blue);
            font-weight: bold;
        }

        .menu-icon {
            width: 23px;
            flex-shrink: 0;
            text-align: center;
            font-size: 17px;
        }

        /* INFORMASI DAN LOGOUT */
        .sidebar-bottom {
            margin-top: 30px;
            padding-bottom: 5px;
        }

        .sidebar-note {
            padding: 14px;
            background: #f0f8ff;
            border: 1px solid #d9edfb;
            border-radius: 12px;
        }

        .sidebar-note h4 {
            margin-bottom: 7px;
            color: var(--dark-blue);
            font-size: 12px;
        }

        .sidebar-note p {
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        .logout {
            display: block;
            margin-top: 10px;
            padding: 12px;
            color: #bd3e35;
            border-radius: 8px;
            font-size: 12px;
        }

        .logout:hover {
            background: #fff1f0;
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

        /* HEADER */
        .topbar {
            min-height: 76px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 30px;
            background: white;
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 10;
        }

        .breadcrumb {
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        .topbar h3 {
            color: var(--dark-blue);
            font-size: 17px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--light-blue);
            border: 1px solid #cce6fa;
            border-radius: 50%;
            font-size: 20px;
        }

        .user-text strong {
            display: block;
            max-width: 200px;
            overflow-wrap: anywhere;
            color: var(--dark-blue);
            font-size: 12px;
        }

        .user-text span {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
        }

        /* AREA KONTEN */
        .content-scroll {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #b8d5eb #f3f8fd;
        }

        .content-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .content-scroll::-webkit-scrollbar-track {
            background: #f3f8fd;
        }

        .content-scroll::-webkit-scrollbar-thumb {
            background: #b8d5eb;
            border-radius: 10px;
        }

        .content {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 28px 30px;
        }

        /* WELCOME */
        .welcome {
            position: relative;
            overflow: hidden;
            padding: 30px;
            color: white;
            background: linear-gradient(115deg, #0878c9, #07518a);
            border-radius: 18px;
            box-shadow: 0 9px 24px rgba(7, 81, 138, .14);
        }

        .welcome::before,
        .welcome::after {
            content: "";
            position: absolute;
            border: 28px solid rgba(255,255,255,.07);
            border-radius: 50%;
            pointer-events: none;
        }

        .welcome::before {
            width: 210px;
            height: 210px;
            right: -55px;
            top: -120px;
        }

        .welcome::after {
            width: 105px;
            height: 105px;
            right: 130px;
            bottom: -100px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .welcome-label {
            display: inline-block;
            margin-bottom: 13px;
            padding: 7px 11px;
            color: white;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .welcome h1 {
            margin-bottom: 10px;
            font-size: 26px;
            line-height: 1.4;
        }

        .welcome p {
            max-width: 650px;
            color: #e5f4ff;
            font-size: 12px;
            line-height: 1.9;
        }

        /* JUDUL BAGIAN */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin: 28px 0 16px;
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
            color: var(--blue);
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 10px;
            white-space: nowrap;
        }

        /* KARTU STATISTIK */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .summary-card {
            padding: 21px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 6px 17px rgba(7, 81, 138, .045);
            transition: .2s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(7, 81, 138, .09);
        }

        .summary-top {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 16px;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            background: var(--light-blue);
            border-radius: 11px;
            font-size: 19px;
        }

        .summary-card h3 {
            color: var(--muted);
            font-size: 11px;
            font-weight: normal;
        }

        .summary-value {
            color: var(--dark-blue);
            font-size: 30px;
            font-weight: bold;
            line-height: 1.5;
        }

        .summary-card p {
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .summary-card.green .summary-icon {
            color: var(--green);
            background: #e8f8ee;
        }

        .summary-card.yellow .summary-icon {
            color: #9b7600;
            background: #fff7df;
        }

        .summary-card.red .summary-icon {
            color: #bd3e35;
            background: #fff0ef;
        }

        /* MENU PETUGAS */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .menu-card {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 25px;
            background: linear-gradient(145deg, white, #f7fbff);
            border: 1px solid #d7e9f8;
            border-radius: 17px;
            box-shadow: 0 7px 19px rgba(7, 81, 138, .06);
            transition: .2s;
        }

        .menu-card::after {
            content: "";
            position: absolute;
            width: 110px;
            height: 110px;
            top: -60px;
            right: -45px;
            background: rgba(8, 120, 201, .05);
            border-radius: 50%;
        }

        .menu-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(7, 81, 138, .10);
        }

        .menu-card .menu-icon {
            position: relative;
            z-index: 1;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
            color: var(--blue);
            background: var(--light-blue);
            border-radius: 13px;
            font-size: 22px;
        }

        .menu-card h3 {
            position: relative;
            z-index: 1;
            margin-bottom: 9px;
            color: var(--dark-blue);
            font-size: 15px;
        }

        .menu-card p {
            position: relative;
            z-index: 1;
            flex: 1;
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .menu-link {
            position: relative;
            z-index: 1;
            display: inline-block;
            padding: 11px 17px;
            color: white;
            background: linear-gradient(120deg, #1195dc, #0870b9);
            border-radius: 30px;
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .menu-link:hover {
            background: linear-gradient(120deg, #0877bd, #07518a);
        }

        /* ALUR PEMERIKSAAN */
        .workflow {
            margin-top: 23px;
            padding: 23px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .workflow h3 {
            margin-bottom: 18px;
            color: var(--dark-blue);
            font-size: 15px;
        }

        .workflow-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .workflow-item {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .workflow-number {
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

        .workflow-item strong {
            display: block;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 12px;
        }

        .workflow-item p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .note {
            margin-top: 18px;
            padding: 13px 15px;
            color: #7c641b;
            background: #fff9e9;
            border: 1px solid #f4e5b5;
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.8;
        }

        footer {
            padding: 24px 15px;
            color: var(--muted);
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 10px;
            line-height: 1.8;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1000px) {
            .sidebar {
                width: 215px;
            }

            .content {
                padding: 23px 20px;
            }

            .topbar {
                padding: 15px 20px;
            }
        }

        @media (max-width: 680px) {
            html, body {
                height: auto;
                min-height: 100%;
                overflow: auto;
            }

            .layout {
                display: block;
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            .sidebar {
                width: 100%;
                height: auto;
                overflow: visible;
            }

            .brand {
                padding: 15px;
            }

            .sidebar-scroll {
                overflow: visible;
                padding: 0 15px 15px;
            }

            .menu-label {
                margin-top: 15px;
            }

            .menu {
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .menu a {
                flex-shrink: 0;
                padding: 10px;
                font-size: 11px;
            }

            .sidebar-bottom {
                margin-top: 15px;
            }

            .main-area {
                height: auto;
                min-height: 100vh;
                overflow: visible;
            }

            .topbar {
                padding: 14px 16px;
            }

            .user-text {
                display: none;
            }

            .content-scroll {
                overflow: visible;
            }

            .content {
                padding: 19px 14px;
            }

            .welcome {
                padding: 23px 19px;
            }

            .welcome h1 {
                font-size: 22px;
            }

            .summary-grid,
            .menu-grid,
            .workflow-list {
                grid-template-columns: 1fr;
            }

            .section-heading {
                align-items: flex-start;
            }

            .workflow {
                padding: 19px;
            }

            footer {
                padding: 20px 14px;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="<?= site_url('petugas/dashboard') ?>" class="brand">
            <img
                class="brand-logo"
                src="https://www.bpjsketenagakerjaan.go.id/assets/uploads/news/27102023_091008_dorong_universal_coverage,_pemerintah_kaji_skema_pbi_jamsostek.png"
                alt="Logo BPJS Ketenagakerjaan"
            >

            <div>
                <h2>BPJAMSOSTEK</h2>
                <p>Panel Petugas</p>
            </div>
        </a>

        <div class="sidebar-scroll">

            <p class="menu-label">MENU UTAMA</p>

            <nav class="menu">
                <a href="<?= site_url('petugas/dashboard') ?>" class="active">
                    <span class="menu-icon">▦</span>
                    Dashboard
                </a>

                <a href="<?= site_url('petugas/data-peserta') ?>">
                    <span class="menu-icon">♙</span>
                    Data Peserta
                </a>

                <a href="<?= site_url('petugas/pengajuan') ?>">
                    <span class="menu-icon">▤</span>
                    Daftar Pengajuan
                </a>

                <a href="<?= site_url('petugas/approval') ?>">
                    <span class="menu-icon">✓</span>
                    Approval Pengajuan
                </a>
            </nav>

            <div class="sidebar-bottom">

                <div class="sidebar-note">
                    <h4>Informasi Petugas</h4>
                    <p>
                        Periksa data peserta dengan teliti dan berikan
                        catatan yang jelas apabila diperlukan perbaikan.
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

        <!-- HEADER -->
        <header class="topbar">
            <div>
                <p class="breadcrumb">Panel Petugas / Dashboard</p>
                <h3>Dashboard Petugas</h3>
            </div>

            <div class="user-info">
                <div class="avatar" aria-hidden="true">👤</div>

                <div class="user-text">
                    <strong><?= esc($namaPetugas ?? 'Petugas') ?></strong>
                    <span>Petugas Registrasi Ulang</span>
                </div>
            </div>
        </header>

        <!-- KONTEN -->
        <div class="content-scroll">
            <main class="content">

                <!-- WELCOME -->
                <section class="welcome">
                    <div class="welcome-content">

                        <span class="welcome-label">
                            AREA KHUSUS PETUGAS
                        </span>

                        <h1>
                            Selamat Datang,<br>
                            <?= esc($namaPetugas ?? 'Petugas') ?>!
                        </h1>

                        <p>
                            Kelola pemeriksaan registrasi ulang kepesertaan
                            melalui satu tempat. Tinjau data yang dikirim,
                            tentukan hasil pemeriksaan, dan lanjutkan
                            pengajuan ke tahap approval.
                        </p>

                    </div>
                </section>

                <!-- RINGKASAN PEKERJAAN -->
                <div class="section-heading">
                    <div>
                        <h2>Ringkasan Pekerjaan</h2>
                        <p>Jumlah pengajuan berdasarkan status pemeriksaan.</p>
                    </div>

                    <span class="section-tag">Panel Petugas</span>
                </div>

                <section class="summary-grid">

                    <article class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon">▤</div>
                        </div>

                        <h3>Jumlah Pengajuan</h3>

                        <div class="summary-value">
                            <?= esc($totalPengajuan ?? 0) ?>
                        </div>

                        <p>Seluruh pengajuan yang masuk ke sistem.</p>
                    </article>

                    <article class="summary-card">
                        <div class="summary-top">
                            <div class="summary-icon">✓</div>
                        </div>

                        <h3>Sudah Selesai Verifikasi</h3>

                        <div class="summary-value">
                            <?= esc($selesaiVerifikasi ?? 0) ?>
                        </div>

                        <p>Pengajuan yang sudah selesai diperiksa.</p>
                    </article>

                    <article class="summary-card yellow">
                        <div class="summary-top">
                            <div class="summary-icon">◷</div>
                        </div>

                        <h3>Menunggu Approval</h3>

                        <div class="summary-value">
                            <?= esc($menungguApproval ?? 0) ?>
                        </div>

                        <p>Pengajuan yang menunggu keputusan akhir.</p>
                    </article>

                    <article class="summary-card green">
                        <div class="summary-top">
                            <div class="summary-icon">✓</div>
                        </div>

                        <h3>Sudah Approval</h3>

                        <div class="summary-value">
                            <?= esc($sudahApproval ?? 0) ?>
                        </div>

                        <p>Pengajuan yang sudah disetujui.</p>
                    </article>

                    <article class="summary-card red">
                        <div class="summary-top">
                            <div class="summary-icon">✕</div>
                        </div>

                        <h3>Ditolak</h3>

                        <div class="summary-value">
                            <?= esc($ditolak ?? 0) ?>
                        </div>

                        <p>Pengajuan yang tidak disetujui.</p>
                    </article>

                    <article class="summary-card yellow">
                        <div class="summary-top">
                            <div class="summary-icon">✎</div>
                        </div>

                        <h3>Perbaikan</h3>

                        <div class="summary-value">
                            <?= esc($perluPerbaikan ?? 0) ?>
                        </div>

                        <p>Pengajuan yang perlu diperbaiki peserta.</p>
                    </article>

                </section>

                <!-- MENU PETUGAS -->
                <div class="section-heading" id="menu-petugas">
                    <div>
                        <h2>Menu Petugas</h2>
                        <p>Pilih menu sesuai tahapan pekerjaan.</p>
                    </div>
                </div>

                <section class="menu-grid">

                    <article class="menu-card">
                        <div class="menu-icon">♙</div>

                        <h3>Data Peserta</h3>

                        <p>
                            Lihat data peserta yang tercatat dalam sistem,
                            termasuk identitas, nomor KPJ, email, nomor HP,
                            dan status pengajuan.
                        </p>

                        <a href="<?= site_url('petugas/data-peserta') ?>" class="menu-link">
                            Lihat Data Peserta &nbsp; →
                        </a>
                    </article>

                    <article class="menu-card">
                        <div class="menu-icon">▤</div>

                        <h3>Daftar Pengajuan</h3>

                        <p>
                            Periksa data dan dokumen yang dikirim peserta.
                            Tentukan apakah pengajuan selesai diverifikasi
                            atau perlu perbaikan.
                        </p>

                        <a href="<?= site_url('petugas/pengajuan') ?>" class="menu-link">
                            Buka Daftar Pengajuan &nbsp; →
                        </a>
                    </article>

                    <article class="menu-card">
                        <div class="menu-icon">✓</div>

                        <h3>Approval Pengajuan</h3>

                        <p>
                            Lihat pengajuan yang sudah selesai diverifikasi
                            dan menunggu keputusan akhir. Tentukan apakah
                            pengajuan diterima atau ditolak.
                        </p>

                        <a href="<?= site_url('petugas/approval') ?>" class="menu-link">
                            Buka Approval Pengajuan &nbsp; →
                        </a>
                    </article>

                    <article class="menu-card">
                        <div class="menu-icon">ⓘ</div>

                        <h3>Panduan Pemeriksaan</h3>

                        <p>
                            Pelajari tahapan pemeriksaan, perbaikan data
                            oleh peserta, hingga keputusan akhir pengajuan.
                        </p>

                        <a href="#alur-pemeriksaan" class="menu-link">
                            Lihat Alur Pemeriksaan &nbsp; →
                        </a>
                    </article>

                </section>

                <!-- ALUR PEMERIKSAAN -->
                <section class="workflow" id="alur-pemeriksaan">

                    <h3>Alur Pemeriksaan dan Approval Pengajuan</h3>

                    <div class="workflow-list">

                        <div class="workflow-item">
                            <div class="workflow-number">1</div>

                            <div>
                                <strong>Pemeriksaan Pengajuan</strong>

                                <p>
                                    Buka Daftar Pengajuan, periksa identitas,
                                    data perubahan, dan dokumen peserta.
                                </p>
                            </div>
                        </div>

                        <div class="workflow-item">
                            <div class="workflow-number">2</div>

                            <div>
                                <strong>Hasil Pemeriksaan</strong>

                                <p>
                                    Pilih Selesai Verifikasi jika data sudah
                                    sesuai, atau Perlu Perbaikan jika peserta
                                    harus melengkapi atau memperbaiki data.
                                </p>
                            </div>
                        </div>

                        <div class="workflow-item">
                            <div class="workflow-number">3</div>

                            <div>
                                <strong>Pemeriksaan Ulang</strong>

                                <p>
                                    Jika peserta sudah mengirim perbaikan,
                                    pengajuan yang sama akan masuk kembali
                                    untuk diperiksa.
                                </p>
                            </div>
                        </div>

                        <div class="workflow-item">
                            <div class="workflow-number">4</div>

                            <div>
                                <strong>Approval Akhir</strong>

                                <p>
                                    Pengajuan yang selesai diverifikasi masuk
                                    ke Approval Pengajuan. Pilih Diterima
                                    atau Ditolak dan isi catatan jika diperlukan.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="note">
                        <strong>Catatan:</strong>
                        Keenam kartu di atas merupakan ringkasan jumlah
                        pengajuan, bukan tombol tindakan. Proses pemeriksaan
                        dilakukan melalui Daftar Pengajuan, sedangkan keputusan
                        akhir dilakukan melalui Approval Pengajuan.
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
