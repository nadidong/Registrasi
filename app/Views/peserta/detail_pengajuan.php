
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan | BPJAMSOSTEK</title>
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
            background: white;
            border: 1px solid #cfe5f6;
            border-radius: 50px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            color: #07518a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 27px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(7, 81, 138, 0.07);
        }

        .status-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .status-icon {
            width: 53px;
            height: 53px;
            background: #e7f4ff;
            color: #0877bd;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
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

        .section-title {
            color: #07518a;
            font-size: 17px;
            padding-bottom: 12px;
            margin: 25px 0 5px;
            border-bottom: 1px solid #e8eef4;
        }

        .data-list {
            margin-top: 10px;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 13px 0;
            border-bottom: 1px solid #e8eef4;
            font-size: 14px;
        }

        .data-label {
            color: #718096;
            min-width: 175px;
        }

        .data-value {
            text-align: right;
            font-weight: bold;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .activity-list {
            margin: 20px 0 5px 8px;
            border-left: 3px solid #cfe5f6;
            padding-left: 20px;
        }

        .activity-item {
            position: relative;
            padding: 0 0 23px 8px;
        }

        .activity-item:last-child {
            padding-bottom: 0;
        }

        .activity-item::before {
            content: "";
            position: absolute;
            left: -28px;
            top: 3px;
            width: 11px;
            height: 11px;
            background: #0877bd;
            border: 3px solid #e7f4ff;
            border-radius: 50%;
        }

        .activity-title {
            color: #263746;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .activity-time {
            color: #718096;
            font-size: 12px;
            line-height: 1.7;
        }

        .activity-note {
            color: #64748b;
            background: #f5f9fc;
            padding: 10px 12px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 12px;
            line-height: 1.7;
        }

        .family-card {
            border: 1px solid #e2ebf3;
            border-radius: 11px;
            padding: 15px;
            margin-top: 13px;
            background: #fbfdff;
        }

        .family-title {
            color: #07518a;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .document-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 15px;
            margin-top: 17px;
        }

        .document-item {
            border: 1px solid #dce9f3;
            border-radius: 12px;
            padding: 13px;
            background: #fbfdff;
            min-width: 0;
        }

        .document-preview {
            display: block;
            width: 100%;
            height: 165px;
            object-fit: contain;
            background: #edf4f9;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .document-name {
            color: #263746;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .document-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 11px 14px;
            color: white;
            background: linear-gradient(135deg, #0877bd, #07518a);
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 5px;
        }

        .document-button:hover {
            opacity: 0.9;
        }

        .empty-document {
            color: #8293a3;
            font-size: 13px;
            margin-top: 15px;
        }

        .notice {
            background: #fff8e8;
            border: 1px solid #f5d995;
            color: #805b13;
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 20px;
            font-size: 13px;
            line-height: 1.7;
        }

        .action-area {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            color: white;
            background: linear-gradient(135deg, #27a65b, #168344);
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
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

            .card {
                padding: 21px;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .data-row {
                flex-direction: column;
                gap: 6px;
            }

            .data-value {
                text-align: left;
            }

            .document-list {
                grid-template-columns: 1fr;
            }

            .action-button {
                width: 100%;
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

    $labelAktivitas = [
        'menunggu' => 'Pengajuan dikirim',
        'perlu_perbaikan' => 'Petugas meminta perbaikan data',
        'menunggu_pemeriksaan_ulang' => 'Peserta mengirim ulang perbaikan',
        'selesai_verifikasi' => 'Verifikasi selesai',
        'menunggu_approval' => 'Lolos verifikasi, menunggu persetujuan',
        'diterima' => 'Pengajuan disetujui',
        'ditolak' => 'Pengajuan ditolak',
    ];

    $statusAsli = strtolower(trim($pengajuan['status'] ?? 'menunggu'));

    [$labelStatus, $warnaLatar, $warnaTeks] =
        $statusTampilan[$statusAsli] ??
        ['Menunggu Pemeriksaan', '#fff3d6', '#946200'];

    $labelDokumen = function ($jenis) {
        $jenis = strtoupper(trim(str_replace('_', ' ', (string) $jenis)));

        $daftar = [
            'KTP' => 'Kartu Tanda Penduduk',
            'KK' => 'Kartu Keluarga',
            'KPJ' => 'Kartu Peserta BPJS Ketenagakerjaan',
            'BUKU TABUNGAN' => 'Buku Rekening Bank',
            'REKENING' => 'Dokumen Rekening Bank',
            'DOKUMEN LAINNYA' => 'Dokumen Pekerjaan',
            'LAINNYA' => 'Dokumen Pendukung',
            'SURAT KETERANGAN KERJA' => 'Surat Keterangan Kerja',
            'DOKUMEN PEKERJAAN' => 'Dokumen Pekerjaan',
        ];

        return $daftar[$jenis] ?? ucwords(strtolower($jenis));
    };

    // Pisahkan dokumen KPJ dari dokumen biasa agar tidak tampil dua kali.
    $dokumenBiasa = [];

    foreach (($dokumen ?? []) as $file) {
        $jenisFile = strtoupper(
            trim(str_replace('_', ' ', (string) ($file['jenis_dokumen'] ?? '')))
        );

        if ($jenisFile === 'KPJ' || strpos($jenisFile, 'KPJ ') === 0) {
            continue;
        }

        $dokumenBiasa[] = $file;
    }

    // Urutkan data KPJ berdasarkan nomor urut.
    $dataKpj = $dataKpj ?? [];

    usort($dataKpj, function ($a, $b) {
        return ((int) ($a['nomor_urut'] ?? 0))
            <=> ((int) ($b['nomor_urut'] ?? 0));
    });
?>

<nav class="navbar">
    <div class="brand">
        BPJAMSOSTEK
        <span>Simulasi Registrasi Ulang Peserta</span>
    </div>

    <a href="<?= site_url('peserta/status-verifikasi') ?>">
        ← Kembali ke Status & Riwayat
    </a>
</nav>

<main class="container">

    <div class="page-heading">
        <h1>Detail Pengajuan</h1>
        <p>
            Informasi lengkap data dan dokumen yang telah kamu kirimkan.
        </p>
    </div>

    <section class="card">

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

        <h3 class="section-title">Riwayat Aktivitas Pengajuan</h3>

        <div class="activity-list">

            <div class="activity-item">
                <div class="activity-title">Pengajuan dikirim</div>

                <div class="activity-time">
                    <?= esc($tanggalWaktuIndonesia($pengajuan['tanggal_pengajuan'] ?? null)) ?>
                </div>
            </div>

            <?php foreach (($riwayat ?? []) as $aktivitas): ?>

                <?php
                    $statusBaru = strtolower(trim($aktivitas['status_baru'] ?? ''));

                    if ($statusBaru === 'menunggu') {
                        continue;
                    }

                    $judulAktivitas = $labelAktivitas[$statusBaru]
                        ?? ucwords(str_replace('_', ' ', $statusBaru));
                ?>

                <div class="activity-item">
                    <div class="activity-title">
                        <?= esc($judulAktivitas) ?>
                    </div>

                    <div class="activity-time">
                        <?= esc($tanggalWaktuIndonesia($aktivitas['created_at'] ?? null)) ?>
                    </div>

                    <?php if (!empty($aktivitas['nama_petugas'])): ?>
                        <div class="activity-time">
                            Petugas: <?= esc($aktivitas['nama_petugas']) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($aktivitas['catatan'])): ?>
                        <div class="activity-note">
                            Catatan: <?= esc($aktivitas['catatan']) ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endforeach; ?>

        </div>
    </section>

    <?php if (!empty($dataDiri)): ?>

        <section class="card">
            <h3 class="section-title" style="margin-top:0;">1. Data Diri</h3>

            <div class="data-list">
                <?php
                    $daftarDataDiri = [
                        'NIK' => $dataDiri['nik'] ?? null,
                        'Nama Lengkap' => $dataDiri['nama_lengkap'] ?? null,
                        'Tempat Lahir' => $dataDiri['tempat_lahir'] ?? null,
                        'Tanggal Lahir' => $dataDiri['tanggal_lahir'] ?? null,
                        'Nama Ibu Kandung' => $dataDiri['nama_ibu_kandung'] ?? null,
                        'Nomor HP' => $dataDiri['no_hp'] ?? null,
                        'Email' => $detailPengajuan['email_baru'] ?? null,
                        'Alamat KTP' => $dataDiri['alamat_ktp'] ?? null,
                        'Domisili' => $dataDiri['domisili'] ?? null,
                    ];
                ?>

                <?php foreach ($daftarDataDiri as $label => $nilai): ?>
                    <?php if ($nilai !== null && trim((string) $nilai) !== ''): ?>
                        <div class="data-row">
                            <span class="data-label"><?= esc($label) ?></span>
                            <span class="data-value"><?= esc($nilai) ?></span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

                <!-- NOMOR KPJ DIMASUKKAN KE DATA DIRI -->
                <?php if (!empty($dataKpj)): ?>

                    <?php foreach ($dataKpj as $index => $kpj): ?>

                        <?php if (!empty($kpj['nomor_kpj'])): ?>
                            <div class="data-row">
                                <span class="data-label">
                                    Nomor KPJ <?= $index + 1 ?>
                                </span>

                                <span class="data-value">
                                    <?= esc($kpj['nomor_kpj']) ?>
                                </span>
                            </div>
                        <?php endif; ?>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </section>

    <?php endif; ?>

    <?php if (!empty($kontakDarurat)): ?>

        <section class="card">
            <h3 class="section-title" style="margin-top:0;">2. Kontak Darurat</h3>

            <div class="data-list">
                <?php
                    $daftarKontak = [
                        'Nama Kontak' => 'nama',
                        'Hubungan' => 'hubungan',
                        'Alamat' => 'alamat',
                        'Nomor HP' => 'no_hp',
                        'Email' => 'email',
                    ];
                ?>

                <?php foreach ($daftarKontak as $label => $kolom): ?>
                    <?php if (!empty($kontakDarurat[$kolom])): ?>
                        <div class="data-row">
                            <span class="data-label"><?= esc($label) ?></span>
                            <span class="data-value">
                                <?= esc($kontakDarurat[$kolom]) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>

    <?php endif; ?>

    <?php if (!empty($keluarga)): ?>

        <section class="card">
            <h3 class="section-title" style="margin-top:0;">3. Susunan Keluarga</h3>

            <?php foreach ($keluarga as $index => $anggota): ?>

                <div class="family-card">
                    <div class="family-title">
                        Anggota Keluarga <?= $index + 1 ?>
                    </div>

                    <?php
                        $daftarAnggota = [
                            'Nama' => $anggota['nama'] ?? null,
                            'Hubungan' => $anggota['hubungan'] ?? null,
                            'Tempat Lahir' => $anggota['tempat_lahir'] ?? null,
                            'Tanggal Lahir' => $anggota['tanggal_lahir'] ?? null,
                            'Jenis Kelamin' => $anggota['jenis_kelamin'] ?? null,
                            'Nomor HP' => $anggota['no_hp'] ?? null,
                            'Email' => $anggota['email'] ?? null,
                        ];
                    ?>

                    <?php foreach ($daftarAnggota as $label => $nilai): ?>
                        <?php if ($nilai !== null && trim((string) $nilai) !== ''): ?>
                            <div class="data-row">
                                <span class="data-label"><?= esc($label) ?></span>
                                <span class="data-value"><?= esc($nilai) ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </div>

            <?php endforeach; ?>
        </section>

    <?php endif; ?>

    <?php
        $adaPekerjaan =
            !empty($dataPekerjaan['status_pekerjaan']) ||
            !empty($dataPekerjaan['nama_perusahaan']) ||
            !empty($dataPekerjaan['jabatan']) ||
            !empty($dataPekerjaan['alamat_perusahaan']) ||
            !empty($dataPekerjaan['no_telp_perusahaan']);
    ?>

    <?php if ($adaPekerjaan): ?>

        <section class="card">
            <h3 class="section-title" style="margin-top:0;">4. Data Pekerjaan</h3>

            <?php
                $daftarPekerjaan = [
                    'Status Pekerjaan' => 'status_pekerjaan',
                    'Nama Perusahaan' => 'nama_perusahaan',
                    'Jabatan' => 'jabatan',
                    'Alamat Perusahaan' => 'alamat_perusahaan',
                    'Telepon Perusahaan' => 'no_telp_perusahaan',
                ];
            ?>

            <div class="data-list">
                <?php foreach ($daftarPekerjaan as $label => $kolom): ?>
                    <?php if (!empty($dataPekerjaan[$kolom])): ?>
                        <div class="data-row">
                            <span class="data-label"><?= esc($label) ?></span>
                            <span class="data-value">
                                <?= esc($dataPekerjaan[$kolom]) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>

    <?php endif; ?>

    <?php
        $adaRekening =
            !empty($dataPekerjaan['nama_pemilik_rekening']) ||
            !empty($dataPekerjaan['nama_bank']) ||
            !empty($dataPekerjaan['nomor_rekening']);
    ?>

    <?php if ($adaRekening): ?>

        <section class="card">
            <h3 class="section-title" style="margin-top:0;">5. Rekening Bank</h3>

            <div class="data-list">

                <?php
                    $daftarRekening = [
                        'Nama Pemilik Rekening' => 'nama_pemilik_rekening',
                        'Nama Bank' => 'nama_bank',
                        'Nomor Rekening' => 'nomor_rekening',
                    ];
                ?>

                <?php foreach ($daftarRekening as $label => $kolom): ?>
                    <?php if (!empty($dataPekerjaan[$kolom])): ?>
                        <div class="data-row">
                            <span class="data-label"><?= esc($label) ?></span>
                            <span class="data-value">
                                <?= esc($dataPekerjaan[$kolom]) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>
        </section>

    <?php endif; ?>

    <!-- ==================================================
         6. DATA KPJ
         Bagian ini sudah dipindahkan ke Data Diri.
         Tidak ada kartu KPJ yang ditampilkan di sini.
    ================================================== -->

    <!-- ==================================================
         7. DOKUMEN KEPESERTAAN
         Menampilkan dokumen biasa dan gambar kartu KPJ.
    ================================================== -->

    <section class="card">

        <h3 class="section-title" style="margin-top:0;">
            7. Informasi Dokumen Kepesertaan
        </h3>

        <?php if (!empty($dokumenBiasa) || !empty($dataKpj)): ?>

            <div class="document-list">

                <!-- DOKUMEN BIASA -->
                <?php foreach ($dokumenBiasa as $file): ?>

                    <?php
                        $jenis = $file['jenis_dokumen'] ?? '';
                        $namaDokumen = $labelDokumen($jenis);

                        $idDokumen = (int) ($file['id'] ?? 0);

                        $urlDokumen = site_url(
                            'peserta/dokumen/' . $idDokumen
                        );

                        $namaFile = basename(
                            (string) ($file['nama_file'] ?? '')
                        );

                        $ekstensi = strtolower(
                            pathinfo($namaFile, PATHINFO_EXTENSION)
                        );

                        $fileGambar = in_array(
                            $ekstensi,
                            ['jpg', 'jpeg', 'png'],
                            true
                        );

                        $filePdf = $ekstensi === 'pdf';
                    ?>

                    <div class="document-item">

                        <?php if ($fileGambar && $idDokumen > 0): ?>

                            <a href="<?= esc($urlDokumen) ?>"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img
                                    class="document-preview"
                                    src="<?= esc($urlDokumen) ?>"
                                    alt="<?= esc($namaDokumen) ?>"
                                    loading="lazy"
                                >

                            </a>

                        <?php elseif ($filePdf): ?>

                            <div class="document-preview"
                                 style="display:flex;align-items:center;justify-content:center;font-size:48px;">
                                📄
                            </div>

                        <?php else: ?>

                            <div class="document-preview"
                                 style="display:flex;align-items:center;justify-content:center;font-size:13px;color:#718096;">
                                Pratinjau tidak tersedia
                            </div>

                        <?php endif; ?>

                        <div class="document-name">
                            <?= esc($namaDokumen) ?>
                        </div>

                        <?php if ($namaFile !== ''): ?>
                            <div style="font-size:12px;color:#718096;overflow-wrap:anywhere;margin-bottom:8px;">
                                <?= esc($namaFile) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($idDokumen > 0): ?>

                            <a class="document-button"
                               href="<?= esc($urlDokumen) ?>"
                               target="_blank"
                               rel="noopener noreferrer">
                                📄 Buka Dokumen
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <!-- DOKUMEN KPJ -->
                <?php foreach ($dataKpj as $index => $kpj): ?>

                    <?php
                        $idKpj = (int) ($kpj['id'] ?? 0);

                        $urlKpj = $idKpj > 0
                            ? site_url('peserta/kpj/' . $idKpj)
                            : '';

                        $namaFileKpj = basename(
                            (string) ($kpj['nama_file'] ?? '')
                        );

                        $ekstensiKpj = strtolower(
                            pathinfo($namaFileKpj, PATHINFO_EXTENSION)
                        );

                        $kpjGambar = in_array(
                            $ekstensiKpj,
                            ['jpg', 'jpeg', 'png'],
                            true
                        );

                        $kpjPdf = $ekstensiKpj === 'pdf';
                    ?>

                    <div class="document-item">

                        <?php if ($kpjGambar && $idKpj > 0): ?>

                            <a href="<?= esc($urlKpj) ?>"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img
                                    class="document-preview"
                                    src="<?= esc($urlKpj) ?>"
                                    alt="Gambar Kartu KPJ <?= $index + 1 ?>"
                                    loading="lazy"
                                >

                            </a>

                        <?php elseif ($kpjPdf): ?>

                            <div class="document-preview"
                                 style="display:flex;align-items:center;justify-content:center;font-size:48px;">
                                📄
                            </div>

                        <?php else: ?>

                            <div class="document-preview"
                                 style="display:flex;align-items:center;justify-content:center;font-size:13px;color:#718096;">
                                Pratinjau tidak tersedia
                            </div>

                        <?php endif; ?>

                        <div class="document-name">
                            Kartu KPJ <?= $index + 1 ?>
                        </div>

                        <?php if ($namaFileKpj !== ''): ?>
                            <div style="font-size:12px;color:#718096;overflow-wrap:anywhere;margin-bottom:8px;">
                                <?= esc($namaFileKpj) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($idKpj > 0 && $namaFileKpj !== ''): ?>

                            <a class="document-button"
                               href="<?= esc($urlKpj) ?>"
                               target="_blank"
                               rel="noopener noreferrer">
                                📄 Buka Dokumen KPJ
                            </a>

                        <?php else: ?>

                            <p class="empty-document">
                                File kartu KPJ belum tersedia.
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="empty-document">
                Belum ada dokumen yang diunggah pada pengajuan ini.
            </p>

        <?php endif; ?>

    </section>

    <?php if ($statusAsli === 'perlu_perbaikan'): ?>

        <section class="card">

            <div class="notice">
                <strong>Pengajuan memerlukan perbaikan.</strong><br>
                Silakan baca catatan petugas, perbaiki data yang diminta,
                kemudian kirim ulang pengajuan untuk pemeriksaan berikutnya.
            </div>

            <div class="action-area">

                <a class="action-button"
                   href="<?= site_url('peserta/registrasi-ulang/perbaiki/' . $pengajuan['id']) ?>">
                    ✏️ Perbaiki Data
                </a>

            </div>

        </section>

    <?php endif; ?>

</main>

<footer>
    © <?= date('Y') ?> Simulasi Registrasi Ulang BPJAMSOSTEK
</footer>

</body>
</html>
