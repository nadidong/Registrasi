<?php

helper('form');

$pengajuanLama = $pengajuanLama ?? null;
$dataLama = $dataLama ?? [];
$dokumenLama = $dokumenLama ?? [];
$keluargaLama = $keluargaLama ?? [];
$kpjLama = $kpjLama ?? [];
$kontakLama = $kontakLama ?? [];
$pekerjaanLama = $pekerjaanLama ?? [];
$detailPengajuan = $detailPengajuan ?? [];

$modePerbaikan = !empty($pengajuanLama);
$idPengajuan = $pengajuanLama['id'] ?? '';

$nilai = static function ($nama, $default = '') use (
    $dataLama,
    $detailPengajuan,
    $kontakLama,
    $pekerjaanLama,
    $pengajuanLama
) {
    $sumber = [
        'nik' => $dataLama['nik'] ?? '',
        'nama_lengkap' => $dataLama['nama_lengkap'] ?? '',
        'tempat_lahir' => $dataLama['tempat_lahir'] ?? '',
        'tanggal_lahir' => $dataLama['tanggal_lahir'] ?? '',
        'nama_ibu_kandung' => $dataLama['nama_ibu_kandung'] ?? '',
        'no_hp' => $detailPengajuan['no_hp_baru'] ?? $dataLama['no_hp'] ?? '',
        'email' => $detailPengajuan['email_baru'] ?? '',
        'alamat_ktp' => $dataLama['alamat_ktp'] ?? '',
        'domisili' => $detailPengajuan['alamat_baru'] ?? $dataLama['domisili'] ?? '',
        'kontak_nama' => $detailPengajuan['nama_kontak_baru'] ?? $kontakLama['nama'] ?? '',
        'kontak_hubungan' => $detailPengajuan['hubungan_baru'] ?? $kontakLama['hubungan'] ?? '',
        'kontak_alamat' => $kontakLama['alamat'] ?? '',
        'kontak_no_hp' => $detailPengajuan['no_hp_darurat_baru'] ?? $kontakLama['no_hp'] ?? '',
        'kontak_email' => $detailPengajuan['email_darurat_baru'] ?? $kontakLama['email'] ?? '',
        'no_kk' => $dataLama['no_kk'] ?? '',
        'status_pekerjaan' => $pekerjaanLama['status_pekerjaan'] ?? '',
        'nama_perusahaan' => $pekerjaanLama['nama_perusahaan'] ?? '',
        'jabatan' => $pekerjaanLama['jabatan'] ?? '',
        'no_telp_perusahaan' => $pekerjaanLama['no_telp_perusahaan'] ?? '',
        'alamat_perusahaan' => $pekerjaanLama['alamat_perusahaan'] ?? '',
        'nama_pemilik_rekening' => $pekerjaanLama['nama_pemilik_rekening'] ?? '',
        'nama_bank' => $pekerjaanLama['nama_bank'] ?? '',
        'nomor_rekening' => $pekerjaanLama['nomor_rekening'] ?? '',
        'keterangan' => $pengajuanLama['keterangan'] ?? '',
    ];

    return old($nama, $sumber[$nama] ?? $default);
};

/*
|--------------------------------------------------------------------------
| KATEGORI PENGAJUAN
|--------------------------------------------------------------------------
*/

$kategoriTerpilih = [];

if ($modePerbaikan) {
    $jenis = $pengajuanLama['jenis_pengajuan'] ?? '';

    if (str_contains($jenis, 'Data Pribadi dan Kepesertaan')) {
        $kategoriTerpilih[] = 'data_pribadi_kepesertaan';
    }

    if (str_contains($jenis, 'Susunan Keluarga')) {
        $kategoriTerpilih[] = 'susunan_keluarga';
    }

    if (str_contains($jenis, 'Data Pekerjaan')) {
        $kategoriTerpilih[] = 'pekerjaan';
    }

    if (str_contains($jenis, 'Rekening Bank')) {
        $kategoriTerpilih[] = 'rekening';
    }
}

$kategoriTerpilih = old('kategori', $kategoriTerpilih);

if (!is_array($kategoriTerpilih)) {
    $kategoriTerpilih = [];
}

/*
|--------------------------------------------------------------------------
| DOKUMEN LAMA
|--------------------------------------------------------------------------
*/

$dokumenBerdasarkanJenis = [];

foreach ($dokumenLama as $dokumen) {
    $jenisDokumen = strtoupper($dokumen['jenis_dokumen'] ?? '');
    $dokumenBerdasarkanJenis[$jenisDokumen][] = $dokumen;
}

$ambilDokumen = static function (array $jenis) use ($dokumenBerdasarkanJenis) {
    foreach ($jenis as $nama) {
        $nama = strtoupper($nama);

        if (!empty($dokumenBerdasarkanJenis[$nama])) {
            return $dokumenBerdasarkanJenis[$nama][0];
        }
    }

    return null;
};

$docKtp = $ambilDokumen(['KTP']);
$docKk = $ambilDokumen(['KK']);

$docPekerjaan = $ambilDokumen([
    'DOKUMEN_LAINNYA',
    'DOKUMEN LAINNYA',
    'SURAT KETERANGAN KERJA',
    'DOKUMEN PEKERJAAN',
    'LAINNYA',
]);

$docRekening = $ambilDokumen([
    'BUKU_TABUNGAN',
    'BUKU TABUNGAN',
    'REKENING',
]);

/*
|--------------------------------------------------------------------------
| DATA KPJ BERDASARKAN NOMOR URUT
|--------------------------------------------------------------------------
*/

$kpjBerdasarkanNomor = [];
$nomorKpjTerbesar = 0;

foreach ($kpjLama as $itemKpj) {
    $nomorUrut = (int) ($itemKpj['nomor_urut'] ?? 0);

    if ($nomorUrut < 1) {
        continue;
    }

    $kpjBerdasarkanNomor[$nomorUrut] = $itemKpj;
    $nomorKpjTerbesar = max($nomorKpjTerbesar, $nomorUrut);
}

ksort($kpjBerdasarkanNomor);

$jumlahKpj = max(3, $nomorKpjTerbesar);
$nomorKpjBerikutnya = $jumlahKpj + 1;

/*
|--------------------------------------------------------------------------
| DATA ANGGOTA KELUARGA
|--------------------------------------------------------------------------
*/

$keluargaForm = old('keluarga', $keluargaLama);

if (!is_array($keluargaForm) || empty($keluargaForm)) {
    $keluargaForm = [[]];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $modePerbaikan ? 'Perbaikan Data' : 'Ajukan Data' ?> | BPJAMSOSTEK
    </title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f7fc;
            color: #263746;
        }

        .navbar {
            background: linear-gradient(110deg, #0877bd, #07518a);
            color: white;
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .brand h2 {
            font-size: 20px;
        }

        .brand p {
            font-size: 12px;
            margin-top: 5px;
            color: #e5f4ff;
        }

        .back-link {
            background: white;
            color: #0877bd;
            padding: 11px 18px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 12px;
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
            font-size: 25px;
            color: #07518a;
            margin-bottom: 10px;
        }

        .page-heading p {
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
        }

        .info-box {
            background: #eaf6ff;
            border: 1px solid #c9e6fb;
            border-radius: 14px;
            padding: 17px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.8;
        }

        .warning-box {
            background: #fff9e8;
            border: 1px solid #f4e1a9;
            color: #80651d;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.8;
        }

        .form-card {
            background: white;
            border: 1px solid #dceaf5;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 8px 22px rgba(7, 81, 138, .07);
        }

        .section-title {
            color: #07518a;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .section-description {
            color: #718096;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 25px;
        }

        .category-option {
            position: relative;
        }

        .category-option input {
            position: absolute;
            opacity: 0;
        }

        .category-label {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            min-height: 90px;
            border: 1px solid #dceaf5;
            border-radius: 13px;
            background: #fbfdff;
            cursor: pointer;
        }

        .category-option input:checked + .category-label {
            border: 2px solid #0877bd;
            background: #edf7ff;
        }

        .category-check {
            width: 19px;
            height: 19px;
            border: 1px solid #b7c9d8;
            border-radius: 5px;
            flex-shrink: 0;
            margin-top: 2px;
            background: white;
        }

        .category-option input:checked + .category-label .category-check {
            background: #0877bd;
            border-color: #0877bd;
            position: relative;
        }

        .category-option input:checked + .category-label .category-check:after {
            content: "✓";
            color: white;
            position: absolute;
            left: 3px;
            top: 0;
            font-size: 13px;
            font-weight: bold;
        }

        .category-label strong {
            display: block;
            color: #07518a;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .category-label small {
            display: block;
            color: #718096;
            font-size: 11px;
            line-height: 1.6;
        }

        .selection-note {
            background: #f4f9fd;
            border: 1px dashed #c8ddeb;
            color: #607789;
            border-radius: 10px;
            padding: 13px;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .data-section {
            display: none;
            border: 1px solid #dceaf5;
            border-radius: 15px;
            padding: 22px;
            margin-bottom: 23px;
            background: #fbfdff;
        }

        .data-section.active {
            display: block;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 13px;
            border-bottom: 1px solid #e1edf6;
        }

        .section-number {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #0877bd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 13px;
            flex-shrink: 0;
        }

        .section-heading h3 {
            color: #07518a;
            font-size: 15px;
        }

        .section-heading p {
            color: #718096;
            font-size: 11px;
            margin-top: 4px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d5e2ed;
            border-radius: 9px;
            font-size: 12px;
            background: white;
            color: #263746;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #0877bd;
            box-shadow: 0 0 0 3px rgba(8, 119, 189, .09);
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .help-text {
            display: block;
            color: #718096;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 6px;
        }

        .required {
            color: #d93025;
        }

        .family-card,
        .kpj-card {
            border: 1px solid #dceaf5;
            background: white;
            padding: 17px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .family-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 17px;
        }

        .family-top strong,
        .kpj-card h5 {
            color: #07518a;
            font-size: 13px;
        }

        .btn-remove,
        .btn-remove-kpj {
            border: none;
            background: #fff0f0;
            color: #c0392b;
            padding: 8px 12px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 11px;
            font-weight: bold;
        }

        .btn-add,
        .btn-add-kpj {
            border: 1px dashed #0877bd;
            color: #0877bd;
            background: #eff8ff;
            border-radius: 9px;
            padding: 12px 17px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .document-card {
            background: white;
            border: 1px solid #dceaf5;
            border-radius: 11px;
            padding: 16px;
            margin-bottom: 14px;
        }

        .document-card label {
            display: block;
            color: #07518a;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .document-card input {
            width: 100%;
            font-size: 12px;
        }

        .document-help {
            display: block;
            color: #718096;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .existing-file {
            background: #edf8f1;
            border: 1px solid #c6e8d0;
            color: #267344;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 12px;
            font-size: 11px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .document-note {
            background: #fff9e8;
            border: 1px solid #f4e1a9;
            color: #80651d;
            padding: 13px;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 15px;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border: none;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1198e0, #075da8);
            color: white;
        }

        .btn-secondary {
            background: #edf3f7;
            color: #526779;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e8f8ee;
            color: #216e39;
            border: 1px solid #a8dfb8;
        }

        .alert-error {
            background: #fff0f0;
            color: #a12626;
            border: 1px solid #f0b8b8;
        }

        /* MODAL VERIFIKASI OTP SETELAH KLIK KIRIM PENGAJUAN */
        .otp-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(14, 35, 54, .58);
            padding: 20px;
            align-items: center;
            justify-content: center;
        }

        .otp-modal.show {
            display: flex;
        }

        .otp-modal-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 18px 55px rgba(0, 0, 0, .22);
        }

        .otp-modal-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #eaf6ff;
            color: #0877bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 15px;
        }

        .otp-modal-card h3 {
            text-align: center;
            color: #07518a;
            font-size: 19px;
            margin-bottom: 9px;
        }

        .otp-modal-card p {
            color: #718096;
            font-size: 12px;
            line-height: 1.8;
            text-align: center;
            margin-bottom: 17px;
        }

        .otp-email-target {
            color: #07518a;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .otp-input-wrap label {
            display: block;
            color: #263746;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .otp-input-wrap input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d5e2ed;
            border-radius: 9px;
            font-size: 20px;
            letter-spacing: 8px;
            text-align: center;
            outline: none;
        }

        .otp-input-wrap input:focus {
            border-color: #0877bd;
            box-shadow: 0 0 0 3px rgba(8, 119, 189, .09);
        }

        .otp-message {
            min-height: 20px;
            margin: 12px 0 5px;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        .otp-message.error { color: #c0392b; }
        .otp-message.success { color: #218447; }

        .otp-modal-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 15px;
        }

        .otp-modal-actions .btn { width: 100%; }
        .otp-modal-actions button:disabled { opacity: .6; cursor: not-allowed; }

        .otp-resend-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-top: 14px;
            color: #718096;
            font-size: 11px;
        }

        .otp-resend-row button {
            border: 0;
            background: transparent;
            color: #0877bd;
            font-weight: bold;
            cursor: pointer;
            font-size: 11px;
        }

        .otp-cancel {
            display: block;
            width: 100%;
            border: 0;
            background: transparent;
            color: #718096;
            padding: 12px 5px 0;
            cursor: pointer;
            font-size: 11px;
        }

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #718096;
            font-size: 11px;
            line-height: 1.8;
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 17px 20px;
                flex-wrap: wrap;
            }

            .form-card {
                padding: 17px;
            }

            .data-section {
                padding: 16px;
            }

            .form-grid,
            .category-grid {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div class="brand">
        <h2>BPJAMSOSTEK</h2>
        <p>Registrasi Ulang Kepesertaan</p>
    </div>

    <a href="<?= site_url('peserta/dashboard') ?>" class="back-link">
        ← Kembali ke Dashboard
    </a>
</header>

<main class="container">

    <div class="page-heading">
        <h1>
            <?= $modePerbaikan ? 'Perbaikan Data Pengajuan' : 'Formulir Pengajuan Registrasi Ulang' ?>
        </h1>

        <p>
            <?= $modePerbaikan
                ? 'Periksa kembali data pengajuan sebelumnya, perbaiki bagian yang diperlukan, lalu kirimkan kembali untuk pemeriksaan petugas.'
                : 'Pilih bagian data yang ingin diperbarui. Kamu dapat memilih satu atau beberapa kategori sekaligus sesuai kebutuhan.' ?>
        </p>
    </div>

    <?php if ($modePerbaikan): ?>
        <div class="warning-box">
            <strong>Pengajuan sedang memerlukan perbaikan.</strong><br>
            Pengajuan nomor <strong>#<?= esc($idPengajuan) ?></strong> akan diperbarui.
            Data dan dokumen lama akan tetap dipertahankan jika tidak diganti.
            Setelah dikirim, pengajuan yang sama akan masuk ke pemeriksaan ulang.
        </div>
    <?php else: ?>
        <div class="info-box">
            <strong>ⓘ Petunjuk Pengisian</strong><br>
            1. Pilih kategori data yang ingin diperbarui.<br>
            2. Lengkapi formulir pada kategori yang dipilih.<br>
            3. Unggah dokumen pendukung sesuai kategori.<br>
            4. Periksa kembali data sebelum mengirim pengajuan.<br>
            5. Verifikasi OTP diperlukan apabila kamu memilih kategori Data Pribadi dan Kepesertaan.
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <strong>✓ Berhasil!</strong><br>
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <strong>Perhatian!</strong><br>
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <section class="form-card">

        <h2 class="section-title">Pilih Kategori Perubahan Data</h2>

        <p class="section-description">
            Centang kategori yang ingin kamu ajukan. Bagian formulir akan muncul setelah kategori dipilih.
        </p>

        <div class="category-grid">

            <?php
            $daftarKategori = [
                'data_pribadi_kepesertaan' => [
                    'judul' => '1. Data Pribadi dan Kepesertaan',
                    'deskripsi' => 'Perubahan identitas, alamat, kontak darurat, dan data KPJ.',
                ],
                'susunan_keluarga' => [
                    'judul' => '2. Susunan Keluarga',
                    'deskripsi' => 'Perubahan nomor Kartu Keluarga dan informasi anggota keluarga.',
                ],
                'pekerjaan' => [
                    'judul' => '3. Data Pekerjaan',
                    'deskripsi' => 'Perubahan status pekerjaan, perusahaan, jabatan, dan alamat kerja.',
                ],
                'rekening' => [
                    'judul' => '4. Rekening Bank',
                    'deskripsi' => 'Perubahan nama pemilik rekening, nama bank, dan nomor rekening.',
                ],
            ];
            ?>

            <?php foreach ($daftarKategori as $kode => $kategori): ?>
                <div class="category-option">
                    <input
                        type="checkbox"
                        id="pilih-<?= esc($kode) ?>"
                        name="kategori[]"
                        value="<?= esc($kode) ?>"
                        form="form-pengajuan"
                        <?= in_array($kode, $kategoriTerpilih, true) ? 'checked' : '' ?>
                    >

                    <label for="pilih-<?= esc($kode) ?>" class="category-label">
                        <span class="category-check"></span>

                        <span>
                            <strong><?= esc($kategori['judul']) ?></strong>
                            <small><?= esc($kategori['deskripsi']) ?></small>
                        </span>
                    </label>
                </div>
            <?php endforeach; ?>

        </div>

        <div class="selection-note">
            <strong>Catatan:</strong>
            Pilih hanya kategori yang ingin diperbarui.
            Kategori yang tidak dipilih tidak akan diubah.
        </div>

        <form
            id="form-pengajuan"
            action="<?= site_url('peserta/registrasi-ulang/simpan') ?>"
            method="post"
            enctype="multipart/form-data"
        >

            <?= csrf_field() ?>

            <?php if ($modePerbaikan): ?>
                <input type="hidden" name="pengajuan_id" value="<?= esc($idPengajuan) ?>">
            <?php endif; ?>

            <!-- ==================================================
                 1. DATA PRIBADI DAN KEPESERTAAN
            =================================================== -->

            <div class="data-section" id="bagian-data_pribadi_kepesertaan">

                <div class="section-heading">
                    <div class="section-number">1</div>

                    <div>
                        <h3>Data Pribadi dan Kepesertaan</h3>
                        <p>Lengkapi identitas pribadi dan informasi kepesertaan BPJS Ketenagakerjaan.</p>
                    </div>
                </div>

                <h4 style="color:#07518a;font-size:13px;margin-bottom:15px;">
                    A. Data Diri
                </h4>

                <div class="form-grid">

                    <div class="form-group">
                        <label>NIK <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nik"
                            maxlength="16"
                            inputmode="numeric"
                            pattern="[0-9]{16}"
                            placeholder="Masukkan 16 digit NIK"
                            value="<?= esc($nilai('nik')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nama_lengkap"
                            placeholder="Masukkan nama lengkap"
                            value="<?= esc($nilai('nama_lengkap')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir <span class="required">*</span></label>
                        <input
                            type="text"
                            name="tempat_lahir"
                            placeholder="Masukkan tempat lahir"
                            value="<?= esc($nilai('tempat_lahir')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tanggal Lahir <span class="required">*</span></label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            value="<?= esc($nilai('tanggal_lahir')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nama Ibu Kandung <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nama_ibu_kandung"
                            placeholder="Masukkan nama ibu kandung"
                            value="<?= esc($nilai('nama_ibu_kandung')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nomor HP <span class="required">*</span></label>
                        <input
                            type="tel"
                            name="no_hp"
                            placeholder="Contoh: 081234567890"
                            value="<?= esc($nilai('no_hp')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input
                            type="email"
                            name="email"
                            placeholder="Contoh: nama@email.com"
                            value="<?= esc($nilai('email')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label>Alamat Sesuai KTP <span class="required">*</span></label>
                        <textarea
                            name="alamat_ktp"
                            placeholder="Masukkan alamat sesuai KTP"
                            required
                        ><?= esc($nilai('alamat_ktp')) ?></textarea>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label>Alamat Domisili Saat Ini <span class="required">*</span></label>
                        <textarea
                            name="domisili"
                            placeholder="Masukkan alamat domisili saat ini"
                            required
                        ><?= esc($nilai('domisili')) ?></textarea>
                    </div>

                </div>

                <div class="document-card">
                    <label>
                        Kartu Tanda Penduduk (KTP)
                        <span class="required">*</span>
                    </label>

                    <?php if ($docKtp): ?>
                        <div class="existing-file">
                            ✓ Dokumen tersimpan:
                            <strong><?= esc($docKtp['nama_file']) ?></strong><br>
                            Pilih file baru hanya jika ingin mengganti dokumen lama.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        name="dokumen_ktp"
                        accept=".jpg,.jpeg,.png,.pdf"
                        <?= (!$modePerbaikan || !$docKtp) ? 'required' : '' ?>
                    >

                    <span class="document-help">
                        Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
                    </span>
                </div>

                <!-- KONTAK DARURAT -->

                <h4 style="color:#07518a;font-size:13px;margin:24px 0 15px;">
                    B. Kontak Darurat
                </h4>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Kontak Darurat <span class="required">*</span></label>
                        <input
                            type="text"
                            name="kontak_nama"
                            value="<?= esc($nilai('kontak_nama')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Hubungan dengan Peserta <span class="required">*</span></label>
                        <select name="kontak_hubungan" required>
                            <option value="">Pilih hubungan</option>

                            <?php foreach (['Suami', 'Istri', 'Anak', 'Ayah', 'Ibu', 'Adik', 'Kakak', 'Kerabat', 'Lainnya'] as $hubungan): ?>
                                <option
                                    value="<?= esc($hubungan) ?>"
                                    <?= $nilai('kontak_hubungan') === $hubungan ? 'selected' : '' ?>
                                >
                                    <?= esc($hubungan) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nomor HP Kontak Darurat <span class="required">*</span></label>
                        <input
                            type="tel"
                            name="kontak_no_hp"
                            value="<?= esc($nilai('kontak_no_hp')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Email Kontak Darurat (Opsional)</label>
                        <input
                            type="email"
                            name="kontak_email"
                            value="<?= esc($nilai('kontak_email')) ?>"
                        >
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label>Alamat Kontak Darurat <span class="required">*</span></label>
                        <textarea name="kontak_alamat" required><?= esc($nilai('kontak_alamat')) ?></textarea>
                    </div>

                </div>

                <!-- DATA KPJ -->

                <h4 style="color:#07518a;font-size:13px;margin:24px 0 15px;">
                    C. Data KPJ
                </h4>

                <p class="help-text" style="margin-bottom:15px;">
                    Setiap KPJ memiliki nomor dan dokumen masing-masing.
                    Perubahan atau penghapusan satu KPJ tidak akan mengubah KPJ lainnya.
                    Kamu dapat menambahkan KPJ sesuai kebutuhan.
                </p>

                <div id="daftar-kpj">

                    <?php for ($i = 1; $i <= $jumlahKpj; $i++): ?>
                        <?php $kpj = $kpjBerdasarkanNomor[$i] ?? null; ?>

                        <div class="kpj-card" data-nomor-kpj="<?= $i ?>">

                            <div class="family-top">
                                <h5>KPJ <?= $i ?></h5>

                                <?php if ($kpj): ?>
                                    <button type="button" class="btn-remove-kpj">
                                        Hapus KPJ
                                    </button>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label>Nomor KPJ <?= $i ?></label>

                                <input
                                    type="text"
                                    name="nomor_kpj[<?= $i ?>]"
                                    value="<?= esc(old('nomor_kpj.' . $i, $kpj['nomor_kpj'] ?? '')) ?>"
                                    placeholder="Masukkan nomor KPJ <?= $i ?>"
                                >
                            </div>

                            <div class="form-group">
                                <label>Kartu KPJ <?= $i ?></label>

                                <?php if ($kpj && !empty($kpj['nama_file'])): ?>
                                    <div class="existing-file">
                                        ✓ Kartu KPJ <?= $i ?> tersimpan:
                                        <strong><?= esc($kpj['nama_file']) ?></strong><br>
                                        Kosongkan unggahan jika tidak ingin mengganti dokumen.
                                    </div>
                                <?php endif; ?>

                                <input
                                    type="file"
                                    name="dokumen_kpj[<?= $i ?>]"
                                    accept=".jpg,.jpeg,.png,.pdf"
                                >

                                <span class="document-help">
                                    Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
                                </span>
                            </div>

                            <input
                                type="hidden"
                                name="hapus_kpj[<?= $i ?>]"
                                value="0"
                                class="input-hapus-kpj"
                                disabled
                            >

                        </div>
                    <?php endfor; ?>

                </div>

                <button type="button" class="btn-add-kpj" id="tambah-kpj">
                    + Tambah KPJ
                </button>

                <div class="document-note">
                    Nomor KPJ dan dokumen masing-masing disimpan secara terpisah.
                    Jika nomor KPJ diisi, kartu KPJ wajib tersedia, kecuali dokumen
                    sebelumnya sudah tersimpan. Menghapus KPJ tidak akan mengubah
                    nomor urut KPJ lainnya.
                </div>

            </div>

            <!-- ==================================================
                 2. SUSUNAN KELUARGA
            =================================================== -->

            <div class="data-section" id="bagian-susunan_keluarga">

                <div class="section-heading">
                    <div class="section-number">2</div>

                    <div>
                        <h3>Data Susunan Keluarga</h3>
                        <p>Masukkan nomor Kartu Keluarga dan data anggota keluarga.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Nomor Kartu Keluarga <span class="required">*</span></label>

                    <input
                        type="text"
                        name="no_kk"
                        maxlength="16"
                        inputmode="numeric"
                        pattern="[0-9]{16}"
                        value="<?= esc($nilai('no_kk')) ?>"
                        placeholder="Masukkan 16 digit nomor Kartu Keluarga"
                        required
                    >
                </div>

                <div id="daftar-keluarga">

                    <?php foreach ($keluargaForm as $i => $anggota): ?>

                        <div class="family-card">

                            <div class="family-top">
                                <strong>Anggota Keluarga <?= $i + 1 ?></strong>

                                <?php if ($i > 0): ?>
                                    <button type="button" class="btn-remove">
                                        Hapus
                                    </button>
                                <?php endif; ?>
                            </div>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Hubungan <span class="required">*</span></label>

                                    <select name="keluarga[<?= $i ?>][hubungan]" required>
                                        <option value="">Pilih hubungan</option>

                                        <?php foreach (['Suami', 'Istri', 'Anak', 'Ayah', 'Ibu', 'Adik', 'Kakak', 'Lainnya'] as $hubungan): ?>
                                            <option
                                                value="<?= esc($hubungan) ?>"
                                                <?= ($anggota['hubungan'] ?? '') === $hubungan ? 'selected' : '' ?>
                                            >
                                                <?= esc($hubungan) ?>
                                            </option>
                                        <?php endforeach; ?>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap <span class="required">*</span></label>
                                    <input
                                        type="text"
                                        name="keluarga[<?= $i ?>][nama]"
                                        value="<?= esc($anggota['nama'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <!-- NIK ANGGOTA KELUARGA -->
                                <div class="form-group">
                                    <label>NIK Anggota Keluarga <span class="required">*</span></label>
                                    <input
                                        type="text"
                                        name="keluarga[<?= $i ?>][nik]"
                                        value="<?= esc($anggota['nik'] ?? '') ?>"
                                        maxlength="16"
                                        inputmode="numeric"
                                        pattern="[0-9]{16}"
                                        placeholder="Masukkan 16 digit NIK anggota keluarga"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Tempat Lahir <span class="required">*</span></label>
                                    <input
                                        type="text"
                                        name="keluarga[<?= $i ?>][tempat_lahir]"
                                        value="<?= esc($anggota['tempat_lahir'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Lahir <span class="required">*</span></label>
                                    <input
                                        type="date"
                                        name="keluarga[<?= $i ?>][tanggal_lahir]"
                                        value="<?= esc($anggota['tanggal_lahir'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Jenis Kelamin <span class="required">*</span></label>

                                    <select name="keluarga[<?= $i ?>][jenis_kelamin]" required>
                                        <option value="">Pilih jenis kelamin</option>

                                        <option
                                            value="Laki-laki"
                                            <?= ($anggota['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>
                                        >
                                            Laki-laki
                                        </option>

                                        <option
                                            value="Perempuan"
                                            <?= ($anggota['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>
                                        >
                                            Perempuan
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nomor HP <span class="required">*</span></label>
                                    <input
                                        type="tel"
                                        name="keluarga[<?= $i ?>][no_hp]"
                                        value="<?= esc($anggota['no_hp'] ?? '') ?>"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label>Email (Opsional)</label>
                                    <input
                                        type="email"
                                        name="keluarga[<?= $i ?>][email]"
                                        value="<?= esc($anggota['email'] ?? '') ?>"
                                    >
                                </div>

                            </div>
                        </div>

                    <?php endforeach; ?>

                </div>

                <button type="button" class="btn-add" id="tambah-keluarga">
                    + Tambah Anggota Keluarga
                </button>

                <div class="document-card" style="margin-top:18px;">
                    <label>Kartu Keluarga (KK) <span class="required">*</span></label>

                    <?php if ($docKk): ?>
                        <div class="existing-file">
                            ✓ Dokumen tersimpan:
                            <strong><?= esc($docKk['nama_file']) ?></strong><br>
                            Pilih file baru hanya jika ingin mengganti dokumen lama.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        name="dokumen_kk"
                        accept=".jpg,.jpeg,.png,.pdf"
                        <?= (!$modePerbaikan || !$docKk) ? 'required' : '' ?>
                    >

                    <span class="document-help">
                        Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
                    </span>
                </div>

            </div>

            <!-- ==================================================
                 3. DATA PEKERJAAN
            =================================================== -->

            <div class="data-section" id="bagian-pekerjaan">

                <div class="section-heading">
                    <div class="section-number">3</div>

                    <div>
                        <h3>Data Pekerjaan</h3>
                        <p>Informasi pekerjaan peserta saat ini.</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Status Pekerjaan <span class="required">*</span></label>

                        <select name="status_pekerjaan" required>
                            <option value="">Pilih status pekerjaan</option>

                            <?php foreach (['Aktif', 'Tidak Aktif', 'Mandiri'] as $status): ?>
                                <option
                                    value="<?= esc($status) ?>"
                                    <?= $nilai('status_pekerjaan') === $status ? 'selected' : '' ?>
                                >
                                    <?= esc(
                                        $status === 'Aktif'
                                            ? 'Aktif bekerja'
                                            : ($status === 'Tidak Aktif'
                                                ? 'Tidak aktif bekerja'
                                                : 'Pekerja mandiri')
                                    ) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Perusahaan</label>
                        <input
                            type="text"
                            name="nama_perusahaan"
                            value="<?= esc($nilai('nama_perusahaan')) ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label>Jabatan / Pekerjaan</label>
                        <input
                            type="text"
                            name="jabatan"
                            value="<?= esc($nilai('jabatan')) ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon Perusahaan</label>
                        <input
                            type="tel"
                            name="no_telp_perusahaan"
                            value="<?= esc($nilai('no_telp_perusahaan')) ?>"
                        >
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label>Alamat Perusahaan / Tempat Usaha</label>
                        <textarea name="alamat_perusahaan"><?= esc($nilai('alamat_perusahaan')) ?></textarea>
                    </div>

                </div>

                <div class="document-card">
                    <label>Dokumen Pendukung Pekerjaan <span class="required">*</span></label>

                    <?php if ($docPekerjaan): ?>
                        <div class="existing-file">
                            ✓ Dokumen tersimpan:
                            <strong><?= esc($docPekerjaan['nama_file']) ?></strong><br>
                            Pilih file baru hanya jika ingin mengganti dokumen lama.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        name="dokumen_lainnya"
                        accept=".jpg,.jpeg,.png,.pdf"
                        <?= (!$modePerbaikan || !$docPekerjaan) ? 'required' : '' ?>
                    >

                    <span class="document-help">
                        Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
                    </span>
                </div>

            </div>

            <!-- ==================================================
                 4. REKENING BANK
            =================================================== -->

            <div class="data-section" id="bagian-rekening">

                <div class="section-heading">
                    <div class="section-number">4</div>

                    <div>
                        <h3>Informasi Rekening Bank</h3>
                        <p>Masukkan informasi rekening atas nama peserta.</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Pemilik Rekening <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nama_pemilik_rekening"
                            value="<?= esc($nilai('nama_pemilik_rekening')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nama Bank <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nama_bank"
                            value="<?= esc($nilai('nama_bank')) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Nomor Rekening <span class="required">*</span></label>
                        <input
                            type="text"
                            name="nomor_rekening"
                            inputmode="numeric"
                            value="<?= esc($nilai('nomor_rekening')) ?>"
                            required
                        >
                    </div>

                </div>

                <div class="document-card">
                    <label>Buku Tabungan / Bukti Rekening <span class="required">*</span></label>

                    <?php if ($docRekening): ?>
                        <div class="existing-file">
                            ✓ Dokumen tersimpan:
                            <strong><?= esc($docRekening['nama_file']) ?></strong><br>
                            Pilih file baru hanya jika ingin mengganti dokumen lama.
                        </div>
                    <?php endif; ?>

                    <input
                        type="file"
                        name="dokumen_buku_tabungan"
                        accept=".jpg,.jpeg,.png,.pdf"
                        <?= (!$modePerbaikan || !$docRekening) ? 'required' : '' ?>
                    >

                    <span class="document-help">
                        Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
                    </span>
                </div>

            </div>

            <!-- KETERANGAN DAN TOMBOL -->

            <div class="form-group">
                <label>Keterangan Tambahan (Opsional)</label>
                <textarea
                    name="keterangan"
                    placeholder="Tambahkan informasi jika diperlukan"
                ><?= esc($nilai('keterangan')) ?></textarea>
            </div>

            <div class="document-note">
                <strong>Perhatian:</strong>
                Format file yang diterima adalah JPG, JPEG, PNG, atau PDF
                dengan ukuran maksimal 5 MB untuk setiap dokumen.
            </div>

            <div class="form-actions">

                <button type="submit" class="btn btn-primary">
                    <?= $modePerbaikan ? 'Kirim Perbaikan Data →' : 'Kirim Pengajuan →' ?>
                </button>

                <a
                    href="<?= site_url($modePerbaikan ? 'peserta/status-verifikasi' : 'peserta/dashboard') ?>"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>
    </section>

</main>


<!-- MODAL OTP: DITAMPILKAN OTOMATIS SETELAH TOMBOL KIRIM PENGAJUAN DIKLIK -->
<div class="otp-modal" id="modal-otp" role="dialog" aria-modal="true" aria-labelledby="judul-modal-otp">
    <div class="otp-modal-card">
        <div class="otp-modal-icon">✉</div>
        <h3 id="judul-modal-otp">Verifikasi Email</h3>
        <p>
            Kode OTP telah dikirim ke alamat email berikut:<br>
            <span class="otp-email-target" id="email-tujuan-otp"></span><br>
            Masukkan kode 6 digit untuk melanjutkan pengiriman pengajuan.
        </p>

        <div class="otp-input-wrap">
            <label for="input-kode-otp">Kode OTP</label>
            <input
                type="text"
                id="input-kode-otp"
                maxlength="6"
                inputmode="numeric"
                autocomplete="one-time-code"
                placeholder="••••••"
            >
            <small class="help-text" style="text-align:center;">
                Kode berlaku selama <strong id="otp-countdown">05:00</strong>.
            </small>
        </div>

        <div class="otp-message" id="pesan-otp" aria-live="polite"></div>

        <div class="otp-modal-actions">
            <button type="button" class="btn btn-primary" id="tombol-verifikasi-otp">
                Verifikasi dan Kirim Pengajuan
            </button>
        </div>

        <div class="otp-resend-row">
            Belum menerima kode?
            <button type="button" id="tombol-kirim-ulang-otp">Kirim ulang OTP</button>
        </div>

        <button type="button" class="otp-cancel" id="tombol-tutup-otp">
            Kembali ke formulir
        </button>
    </div>
</div>

<footer>
    Registrasi Ulang Kepesertaan BPJAMSOSTEK
</footer>

<script>

/*
|--------------------------------------------------------------------------
| KATEGORI DAN BAGIAN FORMULIR
|--------------------------------------------------------------------------
*/

const kategoriCheckbox = document.querySelectorAll('input[name="kategori[]"]');

const daftarBagian = {
    data_pribadi_kepesertaan: document.getElementById('bagian-data_pribadi_kepesertaan'),
    susunan_keluarga: document.getElementById('bagian-susunan_keluarga'),
    pekerjaan: document.getElementById('bagian-pekerjaan'),
    rekening: document.getElementById('bagian-rekening')
};

function perbaruiKategori() {
    kategoriCheckbox.forEach(function (checkbox) {
        const bagian = daftarBagian[checkbox.value];

        if (!bagian) {
            return;
        }

        bagian.classList.toggle('active', checkbox.checked);

        bagian.querySelectorAll('input, select, textarea').forEach(function (field) {
            field.disabled = !checkbox.checked;
        });
    });
}

kategoriCheckbox.forEach(function (checkbox) {
    checkbox.addEventListener('change', perbaruiKategori);
});

perbaruiKategori();


/*
|--------------------------------------------------------------------------
| TAMBAH DAN HAPUS KPJ
|--------------------------------------------------------------------------
| Setiap KPJ menggunakan nomor urut dan dokumen masing-masing.
| Penghapusan KPJ tersimpan menggunakan penanda hapus.
| Nomor KPJ lainnya tidak akan bergeser.
|--------------------------------------------------------------------------
*/

const daftarKpj = document.getElementById('daftar-kpj');
const tombolTambahKpj = document.getElementById('tambah-kpj');

let nomorKpjBerikutnya = <?= (int) $nomorKpjBerikutnya ?>;

tombolTambahKpj.addEventListener('click', function () {
    const nomor = nomorKpjBerikutnya++;

    const kartu = document.createElement('div');

    kartu.className = 'kpj-card';
    kartu.dataset.nomorKpj = nomor;

    kartu.innerHTML = `
        <div class="family-top">
            <h5>KPJ ${nomor}</h5>

            <button type="button" class="btn-remove-kpj">
                Hapus KPJ
            </button>
        </div>

        <div class="form-group">
            <label>Nomor KPJ ${nomor}</label>

            <input
                type="text"
                name="nomor_kpj[${nomor}]"
                placeholder="Masukkan nomor KPJ ${nomor}"
            >
        </div>

        <div class="form-group">
            <label>Kartu KPJ ${nomor}</label>

            <input
                type="file"
                name="dokumen_kpj[${nomor}]"
                accept=".jpg,.jpeg,.png,.pdf"
            >

            <span class="document-help">
                Format PNG, JPG, JPEG, atau PDF. Maksimal 5 MB.
            </span>
        </div>

        <input
            type="hidden"
            name="hapus_kpj[${nomor}]"
            value="0"
            class="input-hapus-kpj"
            disabled
        >
    `;

    daftarKpj.appendChild(kartu);
});

daftarKpj.addEventListener('click', function (event) {
    const tombol = event.target.closest('.btn-remove-kpj');

    if (!tombol) {
        return;
    }

    const kartu = tombol.closest('.kpj-card');

    const inputHapus = kartu.querySelector('.input-hapus-kpj');
    const nomorInput = kartu.querySelector('input[name^="nomor_kpj["]');
    const fileInput = kartu.querySelector('input[type="file"]');

    const sudahTersimpan = kartu.querySelector('.existing-file') !== null;

    if (sudahTersimpan) {
        const nomor = kartu.dataset.nomorKpj;

        const konfirmasi = confirm(
            'Apakah kamu yakin ingin menghapus KPJ ' + nomor + '?'
        );

        if (!konfirmasi) {
            return;
        }

        inputHapus.disabled = false;
        inputHapus.value = '1';

        if (nomorInput) {
            nomorInput.disabled = true;
        }

        if (fileInput) {
            fileInput.disabled = true;
        }

        kartu.style.display = 'none';

        return;
    }

    kartu.remove();
});


/*
|--------------------------------------------------------------------------
| TAMBAH DAN HAPUS ANGGOTA KELUARGA
|--------------------------------------------------------------------------
*/

const daftarKeluarga = document.getElementById('daftar-keluarga');
const tombolTambahKeluarga = document.getElementById('tambah-keluarga');

let nomorKeluarga = <?= count($keluargaForm) ?>;

tombolTambahKeluarga.addEventListener('click', function () {
    const index = nomorKeluarga++;

    const kartu = document.createElement('div');

    kartu.className = 'family-card';

    kartu.innerHTML = `
        <div class="family-top">
            <strong>Anggota Keluarga ${index + 1}</strong>

            <button type="button" class="btn-remove">
                Hapus
            </button>
        </div>

        <div class="form-grid">

            <div class="form-group">
                <label>Hubungan <span class="required">*</span></label>

                <select name="keluarga[${index}][hubungan]" required>
                    <option value="">Pilih hubungan</option>
                    <option value="Suami">Suami</option>
                    <option value="Istri">Istri</option>
                    <option value="Anak">Anak</option>
                    <option value="Ayah">Ayah</option>
                    <option value="Ibu">Ibu</option>
                    <option value="Adik">Adik</option>
                    <option value="Kakak">Kakak</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input
                    type="text"
                    name="keluarga[${index}][nama]"
                    required
                >
            </div>

            <!-- NIK ANGGOTA KELUARGA -->
            <div class="form-group">
                <label>NIK Anggota Keluarga <span class="required">*</span></label>
                <input
                    type="text"
                    name="keluarga[${index}][nik]"
                    maxlength="16"
                    inputmode="numeric"
                    pattern="[0-9]{16}"
                    placeholder="Masukkan 16 digit NIK anggota keluarga"
                    required
                >
            </div>

            <div class="form-group">
                <label>Tempat Lahir <span class="required">*</span></label>
                <input
                    type="text"
                    name="keluarga[${index}][tempat_lahir]"
                    required
                >
            </div>

            <div class="form-group">
                <label>Tanggal Lahir <span class="required">*</span></label>
                <input
                    type="date"
                    name="keluarga[${index}][tanggal_lahir]"
                    required
                >
            </div>

            <div class="form-group">
                <label>Jenis Kelamin <span class="required">*</span></label>

                <select name="keluarga[${index}][jenis_kelamin]" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nomor HP <span class="required">*</span></label>
                <input
                    type="tel"
                    name="keluarga[${index}][no_hp]"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email (Opsional)</label>
                <input
                    type="email"
                    name="keluarga[${index}][email]"
                >
            </div>

        </div>
    `;

    daftarKeluarga.appendChild(kartu);
});

daftarKeluarga.addEventListener('click', function (event) {
    const tombol = event.target.closest('.btn-remove');

    if (!tombol) {
        return;
    }

    tombol.closest('.family-card').remove();

    perbaruiNomorKeluarga();
});

function perbaruiNomorKeluarga() {
    daftarKeluarga.querySelectorAll('.family-card').forEach(function (kartu, index) {
        const judul = kartu.querySelector('.family-top strong');

        if (judul) {
            judul.textContent = 'Anggota Keluarga ' + (index + 1);
        }
    });
}



/*
|--------------------------------------------------------------------------
| OTP KHUSUS KATEGORI DATA PRIBADI DAN KEPESERTAAN
|--------------------------------------------------------------------------
| Kategori 1 dipilih       : wajib OTP.
| Kategori 2, 3, dan 4 saja: tidak perlu OTP.
| Kombinasi yang mencakup kategori 1: wajib OTP.
|--------------------------------------------------------------------------
*/

const formPengajuan = document.getElementById('form-pengajuan');
const modalOtp = document.getElementById('modal-otp');
const inputKodeOtp = document.getElementById('input-kode-otp');
const emailTujuanOtp = document.getElementById('email-tujuan-otp');
const pesanOtp = document.getElementById('pesan-otp');
const tombolVerifikasiOtp = document.getElementById('tombol-verifikasi-otp');
const tombolKirimUlangOtp = document.getElementById('tombol-kirim-ulang-otp');
const tombolTutupOtp = document.getElementById('tombol-tutup-otp');

const csrfFieldName = <?= json_encode(csrf_token()) ?>;
const urlKirimOtp = <?= json_encode(site_url('peserta/registrasi-ulang/kirim-otp-data-diri')) ?>;
const urlVerifikasiOtp = <?= json_encode(site_url('peserta/registrasi-ulang/verifikasi-otp-data-diri')) ?>;

let otpSedangDiproses = false;
let otpSudahDiverifikasi = false;
let emailOtpAktif = '';let otpTimerInterval = null;
let otpBatasWaktu = null;

const tampilanCountdown = document.getElementById('otp-countdown');

function hentikanCountdownOtp() {
    if (otpTimerInterval !== null) {
        clearInterval(otpTimerInterval);
        otpTimerInterval = null;
    }
}

function mulaiCountdownOtp() {
    hentikanCountdownOtp();

    const durasiOtp = 5 * 60 * 1000;
    otpBatasWaktu = Date.now() + durasiOtp;

    function perbaruiCountdown() {
        const sisaWaktu = Math.max(0, otpBatasWaktu - Date.now());
        const totalDetik = Math.ceil(sisaWaktu / 1000);

        const menit = Math.floor(totalDetik / 60);
        const detik = totalDetik % 60;

        tampilanCountdown.textContent =
            String(menit).padStart(2, '0') + ':' +
            String(detik).padStart(2, '0');

        if (sisaWaktu <= 0) {
            hentikanCountdownOtp();

            tampilanCountdown.textContent = '00:00';
            tombolVerifikasiOtp.disabled = true;

            tampilkanPesanOtp(
                'Waktu OTP telah habis. Silakan kirim ulang kode OTP.',
                'error'
            );
        }
    }

    perbaruiCountdown();

    otpTimerInterval = setInterval(perbaruiCountdown, 1000);
}

function apakahDataPribadiDipilih() {
    return Array.from(
        document.querySelectorAll('input[name="kategori[]"]:checked')
    ).some(function (checkbox) {
        return checkbox.value === 'data_pribadi_kepesertaan';
    });
}

function perbaruiTokenCsrf(hashBaru) {
    if (!hashBaru) return;

    const inputCsrf = formPengajuan.querySelector(
        'input[name="' + csrfFieldName + '"]'
    );

    if (inputCsrf) {
        inputCsrf.value = hashBaru;
    }
}

function tampilkanPesanOtp(pesan, jenis) {
    pesanOtp.textContent = pesan || '';
    pesanOtp.className = 'otp-message' + (jenis ? ' ' + jenis : '');
}

function bukaModalOtp(email) {
    emailTujuanOtp.textContent = email;
    inputKodeOtp.value = '';

    tampilkanPesanOtp(
        'Periksa kotak masuk atau folder spam pada email kamu.',
        ''
    );

    modalOtp.classList.add('show');

    setTimeout(function () {
        inputKodeOtp.focus();
    }, 100);
}

function tutupModalOtp() {
    modalOtp.classList.remove('show');
}

async function kirimOtpPengajuan() {
    if (otpSedangDiproses) return;

    // Pengamanan: OTP hanya boleh dikirim untuk kategori 1.
    if (!apakahDataPribadiDipilih()) {
        tutupModalOtp();
        formPengajuan.submit();
        return;
    }

    const emailInput = formPengajuan.querySelector('input[name="email"]');
    const email = emailInput && !emailInput.disabled
        ? emailInput.value.trim()
        : '';

    if (!email) {
        alert('Masukkan email aktif pada bagian Data Diri terlebih dahulu.');

        if (emailInput) {
            emailInput.focus();
        }

        return;
    }

    otpSedangDiproses = true;
    tombolVerifikasiOtp.disabled = true;
    tombolKirimUlangOtp.disabled = true;

    bukaModalOtp(email);

    tampilkanPesanOtp(
        'Sedang mengirim kode OTP ke email kamu...',
        ''
    );

    try {
        const dataForm = new FormData();

        const fieldOtp = [
            'nik',
            'nama_lengkap',
            'tempat_lahir',
            'tanggal_lahir',
            'nama_ibu_kandung',
            'no_hp',
            'email',
            'alamat_ktp',
            'domisili',
            'pengajuan_id'
        ];

        fieldOtp.forEach(function (namaField) {
            const field = formPengajuan.querySelector(
                '[name="' + namaField + '"]'
            );

            if (field && !field.disabled) {
                dataForm.append(namaField, field.value);
            }
        });

        document.querySelectorAll(
            'input[name="kategori[]"]:checked'
        ).forEach(function (checkbox) {
            dataForm.append('kategori[]', checkbox.value);
        });

        const inputKtp = formPengajuan.querySelector(
            'input[name="dokumen_ktp"]'
        );

        if (
            inputKtp &&
            inputKtp.files &&
            inputKtp.files[0]
        ) {
            dataForm.append('dokumen_ktp', inputKtp.files[0]);
        }

        const inputCsrf = formPengajuan.querySelector(
            'input[name="' + csrfFieldName + '"]'
        );

        if (inputCsrf) {
            dataForm.append(csrfFieldName, inputCsrf.value);
        }

        const respons = await fetch(urlKirimOtp, {
            method: 'POST',
            body: dataForm,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const hasil = await respons.json();

        perbaruiTokenCsrf(hasil.csrfHash);

        if (!respons.ok || !hasil.success) {
            tampilkanPesanOtp(
                hasil.message || 'OTP gagal dikirim. Periksa kembali data kamu.',
                'error'
            );

            return;
        }

        emailOtpAktif = hasil.email || email;
        emailTujuanOtp.textContent = emailOtpAktif;

        mulaiCountdownOtp();

        tampilkanPesanOtp(
            'Kode OTP berhasil dikirim. Periksa kotak masuk atau folder spam.',
            'success'
        );

    } catch (error) {
        tampilkanPesanOtp(
            'Tidak dapat menghubungi server. Periksa koneksi lalu coba kembali.',
            'error'
        );

    } finally {
        otpSedangDiproses = false;
        tombolVerifikasiOtp.disabled = false;
        tombolKirimUlangOtp.disabled = false;
    }
}

formPengajuan.addEventListener('submit', function (event) {

    // Jika sudah berhasil verifikasi OTP, lanjutkan pengiriman.
    if (otpSudahDiverifikasi) {
        return;
    }

    // Pastikan minimal satu kategori dipilih.
    const kategoriTerpilih = document.querySelectorAll(
        'input[name="kategori[]"]:checked'
    );

    if (kategoriTerpilih.length === 0) {
        event.preventDefault();

        alert(
            'Pilih minimal satu kategori perubahan data terlebih dahulu.'
        );

        return;
    }

    // Kategori 2, 3, dan 4 tidak memerlukan OTP.
    // Biarkan formulir dikirim secara normal setelah validasi browser.
    if (!apakahDataPribadiDipilih()) {
        return;
    }

    // Jika kategori 1 dipilih, hentikan pengiriman sementara
    // dan jalankan proses verifikasi OTP.
    event.preventDefault();

    if (otpSedangDiproses) {
        return;
    }

    kirimOtpPengajuan();
});

async function verifikasiOtpDanKirimPengajuan() {
    if (otpSedangDiproses) return;

    if (!apakahDataPribadiDipilih()) {
        alert('Kategori Data Pribadi dan Kepesertaan tidak dipilih.');
        tutupModalOtp();
        return;
    }

    const kode = inputKodeOtp.value.trim();

    const emailInput = formPengajuan.querySelector(
        'input[name="email"]'
    );

    const email = emailOtpAktif ||
        (emailInput && !emailInput.disabled
            ? emailInput.value.trim()
            : '');

    if (!/^[0-9]{6}$/.test(kode)) {
        tampilkanPesanOtp(
            'Masukkan kode OTP yang terdiri dari 6 angka.',
            'error'
        );

        inputKodeOtp.focus();
        return;
    }

    otpSedangDiproses = true;
    tombolVerifikasiOtp.disabled = true;
    tombolKirimUlangOtp.disabled = true;

    tampilkanPesanOtp(
        'Sedang memverifikasi kode OTP...',
        ''
    );

    try {
        const data = new FormData();

        data.append('email', email);
        data.append('otp', kode);

        const inputCsrf = formPengajuan.querySelector(
            'input[name="' + csrfFieldName + '"]'
        );

        if (inputCsrf) {
            data.append(csrfFieldName, inputCsrf.value);
        }

        const respons = await fetch(urlVerifikasiOtp, {
            method: 'POST',
            body: data,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const hasil = await respons.json();

        perbaruiTokenCsrf(hasil.csrfHash);

        if (!respons.ok || !hasil.success) {
            tampilkanPesanOtp(
                hasil.message || 'Kode OTP tidak berhasil diverifikasi.',
                'error'
            );

            return;
        }

        otpSudahDiverifikasi = true;

        tampilkanPesanOtp(
            'Email berhasil diverifikasi. Pengajuan sedang dikirim...',
            'success'
        );

        tombolVerifikasiOtp.textContent = 'Pengajuan sedang dikirim...';

        setTimeout(function () {
            formPengajuan.submit();
        }, 500);

    } catch (error) {
        tampilkanPesanOtp(
            'Terjadi kesalahan saat memverifikasi OTP. Coba kembali.',
            'error'
        );

    } finally {
        otpSedangDiproses = false;
        tombolVerifikasiOtp.disabled = false;
        tombolKirimUlangOtp.disabled = false;
    }
}

tombolVerifikasiOtp.addEventListener(
    'click',
    verifikasiOtpDanKirimPengajuan
);

tombolKirimUlangOtp.addEventListener(
    'click',
    kirimOtpPengajuan
);

tombolTutupOtp.addEventListener(
    'click',
    tutupModalOtp
);

inputKodeOtp.addEventListener('input', function () {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
});

inputKodeOtp.addEventListener('keydown', function (event) {
    if (event.key === 'Enter') {
        event.preventDefault();
        verifikasiOtpDanKirimPengajuan();
    }
});


/*
|--------------------------------------------------------------------------
| INPUT ANGKA SAJA
|--------------------------------------------------------------------------
| Berlaku untuk input yang sudah ada maupun yang ditambahkan secara dinamis.
| Huruf, spasi, dan karakter khusus akan otomatis dihapus.
|--------------------------------------------------------------------------
*/

document.addEventListener('input', function (event) {
    const field = event.target;

    if (!field.matches('input')) {
        return;
    }

    const nama = field.name || '';
    const id = field.id || '';

    const inputAngka =
        nama === 'nik' ||
        nama.endsWith('[nik]') ||
        nama === 'no_hp' ||
        nama === 'kontak_no_hp' ||
        nama === 'no_kk' ||
        nama === 'no_telp_perusahaan' ||
        nama === 'nomor_rekening' ||
        nama.startsWith('nomor_kpj[') ||
        nama.endsWith('[no_hp]') ||
        id === 'input-kode-otp';

    if (!inputAngka) {
        return;
    }

    let maksimalDigit = Infinity;

    if (
        nama === 'nik' ||
        nama.endsWith('[nik]') ||
        nama === 'no_kk'
    ) {
        maksimalDigit = 16;
    }

    if (id === 'input-kode-otp') {
        maksimalDigit = 6;
    }

    field.value = field.value
        .replace(/[^0-9]/g, '')
        .slice(0, maksimalDigit);
});


/*
|--------------------------------------------------------------------------
| PENGATURAN INPUT ANGKA
|--------------------------------------------------------------------------
*/

document.querySelectorAll(
    'input[name="nik"],' +
    'input[name$="[nik]"],' +
    'input[name="no_hp"],' +
    'input[name="kontak_no_hp"],' +
    'input[name="no_kk"],' +
    'input[name="no_telp_perusahaan"],' +
    'input[name="nomor_rekening"],' +
    'input[name^="nomor_kpj["],' +
    'input[name$="[no_hp]"],' +
    '#input-kode-otp'
).forEach(function (field) {
    field.setAttribute('inputmode', 'numeric');

    if (
        field.name === 'nik' ||
        field.name.endsWith('[nik]') ||
        field.name === 'no_kk'
    ) {
        field.setAttribute('maxlength', '16');
        field.setAttribute('pattern', '[0-9]{16}');
    }

    if (field.id === 'input-kode-otp') {
        field.setAttribute('maxlength', '6');
        field.setAttribute('pattern', '[0-9]{6}');
    }
});


/*
|--------------------------------------------------------------------------
| PETUNJUK PENGISIAN / PLACEHOLDER SEMUA INPUT
|--------------------------------------------------------------------------
*/

function pasangPetunjukPengisian() {
    const petunjuk = {
        'nik': 'Masukkan 16 digit NIK',
        'nama_lengkap': 'Masukkan nama lengkap sesuai identitas',
        'tempat_lahir': 'Masukkan kota atau tempat lahir',
        'nama_ibu_kandung': 'Masukkan nama lengkap ibu kandung',
        'no_hp': 'Contoh: 081234567890',
        'email': 'Contoh: nama@email.com',
        'alamat_ktp': 'Masukkan alamat lengkap sesuai KTP',
        'domisili': 'Masukkan alamat domisili saat ini',

        'kontak_nama': 'Masukkan nama lengkap kontak darurat',
        'kontak_no_hp': 'Contoh: 081234567890',
        'kontak_email': 'Contoh: nama@email.com',
        'kontak_alamat': 'Masukkan alamat lengkap kontak darurat',

        'no_kk': 'Masukkan 16 digit nomor Kartu Keluarga',

        'status_pekerjaan': 'Pilih status pekerjaan',
        'nama_perusahaan': 'Masukkan nama perusahaan atau tempat usaha',
        'jabatan': 'Masukkan jabatan atau jenis pekerjaan',
        'no_telp_perusahaan': 'Contoh: 02112345678',
        'alamat_perusahaan': 'Masukkan alamat lengkap perusahaan atau tempat usaha',

        'nama_pemilik_rekening': 'Masukkan nama pemilik rekening sesuai buku tabungan',
        'nama_bank': 'Contoh: BRI, BNI, Mandiri, atau BCA',
        'nomor_rekening': 'Masukkan nomor rekening bank',

        'keterangan': 'Tambahkan informasi lain jika diperlukan'
    };

    document.querySelectorAll('input, textarea').forEach(function (field) {
        const nama = field.name || '';

        if (petunjuk[nama]) {
            field.placeholder = petunjuk[nama];
        }

        // Petunjuk tanggal lahir
        if (
            nama === 'tanggal_lahir' ||
            nama.endsWith('[tanggal_lahir]')
        ) {
            field.title = 'Pilih tanggal lahir';
        }

        // Petunjuk data anggota keluarga
        if (nama.endsWith('[nama]')) {
            field.placeholder = 'Masukkan nama lengkap anggota keluarga';
        }

        if (nama.endsWith('[nik]')) {
            field.placeholder = 'Masukkan 16 digit NIK anggota keluarga';
        }

        if (nama.endsWith('[tempat_lahir]')) {
            field.placeholder = 'Masukkan tempat lahir anggota keluarga';
        }

        if (nama.endsWith('[no_hp]')) {
            field.placeholder = 'Contoh: 081234567890';
        }

        if (nama.endsWith('[email]')) {
            field.placeholder = 'Contoh: nama@email.com';
        }

        // Petunjuk dokumen
        if (field.type === 'file') {
            field.title = 'Pilih dokumen JPG, JPEG, PNG, atau PDF maksimal 5 MB';
        }
    });
}

// Jalankan saat halaman pertama kali dibuka
pasangPetunjukPengisian();

// Jalankan kembali ketika ada KPJ atau anggota keluarga baru
const pengamatForm = new MutationObserver(function () {
    pasangPetunjukPengisian();
});

pengamatForm.observe(document.getElementById('form-pengajuan'), {
    childList: true,
    subtree: true
});

</script>

</body>
</html>