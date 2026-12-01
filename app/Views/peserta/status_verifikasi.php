
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Verifikasi | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f7fb;
            color: #263746;
            min-height: 100vh;
        }

        .navbar {
            background: #0877bd;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 4px 15px rgba(0, 70, 120, 0.12);
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
        }

        .brand span {
            display: block;
            font-size: 11px;
            font-weight: normal;
            margin-top: 4px;
        }

        .navbar a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            color: #07518a;
            background: #ffffff;
            border: 1px solid #cfe5f6;
            border-radius: 50px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            color: #07518a;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .page-heading p {
            color: #718096;
            line-height: 1.7;
            font-size: 14px;
        }

        .status-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(7, 81, 138, 0.08);
            margin-bottom: 22px;
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .status-icon {
            width: 55px;
            height: 55px;
            background: #e7f4ff;
            color: #0877bd;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            flex-shrink: 0;
        }

        .status-header h2 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .data-list {
            margin-top: 20px;
            border-top: 1px solid #e8eef4;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 14px 0;
            border-bottom: 1px solid #e8eef4;
            font-size: 14px;
        }

        .data-label {
            color: #718096;
            min-width: 145px;
        }

        .data-value {
            text-align: right;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .submission-number {
            display: inline-block;
            color: #07518a;
            background: #e7f4ff;
            border: 1px solid #cfe5f6;
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .detail-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            color: white;
            background: linear-gradient(135deg, #0877bd, #07518a);
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .repair-button {
            background: linear-gradient(135deg, #27a65b, #168344);
        }

        .action-area {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
        }

        .repair-notice {
            background: #fff8e8;
            border: 1px solid #f5d995;
            color: #805b13;
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 18px;
            font-size: 13px;
            line-height: 1.7;
        }

        /* RIWAYAT PERUBAHAN STATUS */

        .history-box {
            margin-top: 22px;
            padding: 20px;
            background: #f8fbfe;
            border: 1px solid #e1edf6;
            border-radius: 13px;
        }

        .history-title {
            color: #07518a;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .history-item {
            position: relative;
            display: flex;
            gap: 13px;
            padding-bottom: 22px;
        }

        .history-item:last-child {
            padding-bottom: 0;
        }

        .history-line {
            position: relative;
            width: 13px;
            flex-shrink: 0;
        }

        .history-line::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 13px;
            bottom: -7px;
            width: 2px;
            background: #d7e6f2;
        }

        .history-item:last-child .history-line::before {
            display: none;
        }

        .history-dot {
            position: absolute;
            top: 3px;
            left: 0;
            width: 12px;
            height: 12px;
            background: #0877bd;
            border: 2px solid #d8edfc;
            border-radius: 50%;
        }

        .history-content {
            flex: 1;
            min-width: 0;
        }

        .history-status {
            color: #263746;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .history-time {
            color: #718096;
            font-size: 12px;
            line-height: 1.6;
        }

        .history-note {
            margin-top: 8px;
            padding: 10px 12px;
            background: white;
            border: 1px solid #e8eef4;
            border-radius: 8px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .history-empty {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
        }

        .empty-state {
            text-align: center;
            padding: 35px 20px;
        }

        .empty-state h2 {
            color: #07518a;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #718096;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .back-button {
            display: inline-block;
            padding: 12px 20px;
            background: white;
            border: 1px solid #cfe5f6;
            color: #07518a;
            border-radius: 30px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        footer {
            text-align: center;
            color: #8293a3;
            padding: 25px 15px;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .container {
                margin: 25px auto;
            }

            .status-card {
                padding: 22px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .data-row {
                flex-direction: column;
                gap: 7px;
            }

            .data-value {
                text-align: left;
            }

            .detail-button {
                width: 100%;
            }

            .history-box {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<?php
    $ambil = function ($data, $kolom, $default = '-') {
        $nilai = $data[$kolom] ?? null;

        return ($nilai === null || trim((string) $nilai) === '')
            ? $default
            : $nilai;
    };

    $tanggalIndonesia = function ($tanggal) {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        if (!$timestamp) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        return date('d', $timestamp) . ' ' .
            $bulan[(int) date('n', $timestamp)] . ' ' .
            date('Y', $timestamp);
    };

    $tanggalWaktuIndonesia = function ($tanggal) {
        if (empty($tanggal)) {
            return '-';
        }

        $timestamp = strtotime($tanggal);

        if (!$timestamp) {
            return '-';
        }

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        return date('d', $timestamp) . ' ' .
            $bulan[(int) date('n', $timestamp)] . ' ' .
            date('Y', $timestamp) . ', ' .
            date('H:i:s', $timestamp) . ' WIB';
    };

    $statusTampilan = [
        'menunggu' => ['Menunggu Pemeriksaan', '#fff3d6', '#946200'],
        'perlu_perbaikan' => ['Perlu Perbaikan', '#fff0ee', '#c0392b'],
        'menunggu_pemeriksaan_ulang' => ['Menunggu Pemeriksaan Ulang', '#e7f4ff', '#0877bd'],
        'selesai_verifikasi' => ['Selesai Verifikasi', '#e5f8ec', '#218347'],
        'menunggu_approval' => ['Menunggu Persetujuan', '#fff3d6', '#946200'],
        'diterima' => ['Diterima', '#e5f8ec', '#218347'],
        'ditolak' => ['Ditolak', '#fff0ee', '#c0392b'],
    ];

    $namaStatusRiwayat = [
        'menunggu' => 'Menunggu Pemeriksaan',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'menunggu_pemeriksaan_ulang' => 'Menunggu Pemeriksaan Ulang',
        'selesai_verifikasi' => 'Selesai Verifikasi',
        'menunggu_approval' => 'Menunggu Persetujuan',
        'diterima' => 'Disetujui / Diterima',
        'ditolak' => 'Ditolak',
    ];

    // Status kepesertaan menggunakan nomor KPJ.
    $nomorKpj = $peserta['nomor_kpj'] ?? null;

    $sudahTerdaftar = (
        $nomorKpj !== null &&
        trim((string) $nomorKpj) !== ''
    );
?>

<nav class="navbar">
    <div class="brand">
        BPJAMSOSTEK
        <span>Simulasi Registrasi Ulang Peserta</span>
    </div>

    <a href="<?= site_url('peserta/dashboard') ?>">
        ← Kembali ke Dashboard
    </a>
</nav>

<main class="container">

    <div class="page-heading">
        <h1>Status Verifikasi</h1>
        <p>
            Pantau status kepesertaan dan riwayat pengajuan registrasi ulang kamu.
        </p>
    </div>

    <?php if ($peserta): ?>

        <!-- DATA KEPESERTAAN -->

        <section class="status-card">

            <div class="status-header">
                <div class="status-icon">
                    <?= $sudahTerdaftar ? '✓' : '○' ?>
                </div>

                <div>
                    <h2>Data Kepesertaan</h2>

                    <span class="status-badge"
                          style="background:<?= $sudahTerdaftar ? '#e5f8ec' : '#fff3d6' ?>;
                                 color:<?= $sudahTerdaftar ? '#218347' : '#946200' ?>;">
                        <?= $sudahTerdaftar ? 'Terdaftar' : 'Belum Terdaftar' ?>
                    </span>
                </div>
            </div>

            <p style="color:#64748b;line-height:1.8;font-size:14px;">
                <?= $sudahTerdaftar
                    ? 'Berikut data kepesertaan yang telah tersedia pada akun kamu.'
                    : 'Data kepesertaan belum tersedia. Informasi dari pengajuan yang masih diproses tidak ditampilkan sebagai data kepesertaan.' ?>
            </p>

            <div class="data-list">

                <div class="data-row">
                    <span class="data-label">Nomor KPJ</span>
                    <span class="data-value">
                        <?= esc($sudahTerdaftar ? $ambil($peserta, 'nomor_kpj') : '-') ?>
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Tanggal Lahir</span>
                    <span class="data-value">
                        <?= esc($sudahTerdaftar ? $tanggalIndonesia($peserta['tanggal_lahir'] ?? null) : '-') ?>
                    </span>
                </div>

                <div class="data-row">
                    <span class="data-label">Alamat</span>
                    <span class="data-value">
                        <?= esc($sudahTerdaftar ? $ambil($peserta, 'alamat') : '-') ?>
                    </span>
                </div>

            </div>
        </section>

        <!-- RIWAYAT PENGAJUAN -->

        <h2 style="color:#07518a;font-size:21px;margin:30px 0 10px;">
            Riwayat Pengajuan
        </h2>

        <p style="color:#718096;font-size:14px;line-height:1.7;margin-bottom:20px;">
            Berikut daftar pengajuan registrasi ulang yang telah kamu kirimkan.
            Klik Lihat Dokumen untuk melihat rincian data dan lampiran pengajuan.
        </p>

        <?php if (!empty($pengajuan)): ?>

            <?php $nomorPengajuan = 1; ?>

            <?php foreach ($pengajuan as $item): ?>

                <?php
                    $idPengajuan = (int) $item['id'];

                    $statusAsli = strtolower(
                        trim($item['status'] ?? 'menunggu')
                    );

                    [$labelStatus, $warnaLatar, $warnaTeks] =
                        $statusTampilan[$statusAsli] ??
                        ['Menunggu Pemeriksaan', '#fff3d6', '#946200'];

                    $riwayatItem = $riwayatByPengajuan[$idPengajuan] ?? [];
                ?>

                <section class="status-card">

                    <div class="submission-number">
                        Pengajuan <?= $nomorPengajuan++ ?>
                    </div>

                    <div class="status-header">

                        <div class="status-icon">📝</div>

                        <div>
                            <h2>Pengajuan Registrasi Ulang</h2>

                            <span class="status-badge"
                                  style="background:<?= esc($warnaLatar) ?>;color:<?= esc($warnaTeks) ?>;">
                                <?= esc($labelStatus) ?>
                            </span>
                        </div>

                    </div>

                    <div class="data-list">

                        <div class="data-row">
                            <span class="data-label">Tanggal Pengajuan</span>
                            <span class="data-value">
                                <?= esc($tanggalIndonesia($item['tanggal_pengajuan'] ?? null)) ?>
                            </span>
                        </div>

                        <div class="data-row">
                            <span class="data-label">Waktu Pengajuan</span>
                            <span class="data-value">
                                <?= esc($tanggalWaktuIndonesia($item['tanggal_pengajuan'] ?? null)) ?>
                            </span>
                        </div>

                        <div class="data-row">
                            <span class="data-label">Kategori Pengajuan</span>
                            <span class="data-value">
                                <?= esc($ambil($item, 'jenis_pengajuan')) ?>
                            </span>
                        </div>

                        <div class="data-row">
                            <span class="data-label">Keterangan</span>
                            <span class="data-value">
                                <?= esc($ambil($item, 'keterangan')) ?>
                            </span>
                        </div>

                        <div class="data-row">
                            <span class="data-label">Catatan Petugas</span>
                            <span class="data-value">
                                <?= esc($ambil($item, 'catatan_petugas', 'Belum ada catatan')) ?>
                            </span>
                        </div>

                    </div>

                    <!-- RIWAYAT PERUBAHAN STATUS -->

                    <div class="history-box">

                        <div class="history-title">
                            🕒 Riwayat Perubahan Status
                        </div>

                        <!-- WAKTU PENGAJUAN -->

                        <div class="history-item">

                            <div class="history-line">
                                <span class="history-dot"></span>
                            </div>

                            <div class="history-content">

                                <div class="history-status">
                                    Pengajuan Dikirim
                                </div>

                                <div class="history-time">
                                    <?= esc($tanggalWaktuIndonesia($item['tanggal_pengajuan'] ?? null)) ?>
                                </div>

                            </div>
                        </div>

                        <!-- RIWAYAT PERUBAHAN DARI PETUGAS -->

                        <?php if (!empty($riwayatItem)): ?>

                            <?php foreach ($riwayatItem as $riwayat): ?>

                                <?php
                                    $statusBaru = $riwayat['status_baru'] ?? '';

                                    $labelRiwayat = $namaStatusRiwayat[$statusBaru]
                                        ?? ucwords(str_replace('_', ' ', $statusBaru));
                                ?>

                                <div class="history-item">

                                    <div class="history-line">
                                        <span class="history-dot"></span>
                                    </div>

                                    <div class="history-content">

                                        <div class="history-status">
                                            <?= esc($labelRiwayat) ?>
                                        </div>

                                        <div class="history-time">
                                            <?= esc($tanggalWaktuIndonesia($riwayat['created_at'] ?? null)) ?>
                                        </div>

                                        <?php if (!empty($riwayat['catatan'])): ?>

                                            <div class="history-note">
                                                <strong>Catatan:</strong>
                                                <?= esc($riwayat['catatan']) ?>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p class="history-empty">
                                Belum ada perubahan status dari petugas.
                            </p>

                        <?php endif; ?>

                    </div>

                    <!-- TOMBOL AKSI -->

                    <div class="action-area">

                        <a class="detail-button"
                           href="<?= site_url('peserta/detail-pengajuan/' . $idPengajuan) ?>">
                            📄 Lihat Dokumen
                        </a>

                        <?php if ($statusAsli === 'perlu_perbaikan'): ?>

                            <a class="detail-button repair-button"
                               href="<?= site_url('peserta/registrasi-ulang/perbaiki/' . $idPengajuan) ?>">
                                ✏️ Perbaiki Data
                            </a>

                        <?php endif; ?>

                    </div>

                    <?php if ($statusAsli === 'perlu_perbaikan'): ?>

                        <div class="repair-notice">
                            <strong>Pengajuan memerlukan perbaikan.</strong><br>
                            Silakan buka detail pengajuan untuk membaca catatan petugas,
                            kemudian perbaiki data yang diminta.
                        </div>

                    <?php endif; ?>

                </section>

            <?php endforeach; ?>

        <?php else: ?>

            <section class="status-card empty-state">

                <h2>Belum Ada Pengajuan</h2>

                <p>
                    Kamu belum mengirim pengajuan registrasi ulang.
                    Silakan lengkapi data dan kirim pengajuan terlebih dahulu.
                </p>

                <a class="back-button"
                   href="<?= site_url('peserta/registrasi-ulang') ?>">
                    Buat Pengajuan →
                </a>

            </section>

        <?php endif; ?>

    <?php else: ?>

        <section class="status-card empty-state">

            <h2>Data Kepesertaan Belum Diisi</h2>

            <p>
                Data kepesertaan belum ditemukan.
                Silakan lengkapi data terlebih dahulu.
            </p>

        </section>

    <?php endif; ?>

</main>

<footer>
    © <?= date('Y') ?> Simulasi Registrasi Ulang BPJAMSOSTEK
</footer>

</body>
</html>
