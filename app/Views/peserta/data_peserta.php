
<?php
$user = $user ?? [];
$peserta = $peserta ?? [];

$identitas = $identitas ?? [];
$susunanKeluarga = $susunanKeluarga ?? [];
$kontakDarurat = $kontakDarurat ?? [];
$dataPekerjaan = $dataPekerjaan ?? [];
$dokumenPengajuan = $dokumenPengajuan ?? [];
$detailKPJ = $detailKPJ ?? [];
$detailPengajuan = $detailPengajuan ?? [];
$pengajuanDisetujui = $pengajuanDisetujui ?? null;

function tampilkanData($nilai)
{
    return trim((string) ($nilai ?? '')) !== ''
        ? $nilai
        : 'Belum tersedia';
}

function tanggalIndonesia($tanggal)
{
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return 'Belum tersedia';
    }

    $waktu = strtotime($tanggal);
    return $waktu ? date('d-m-Y', $waktu) : 'Belum tersedia';
}

$nama = $identitas['nama_lengkap'] ?? $user['nama'] ?? '';
$nik = $identitas['nik'] ?? $user['nik'] ?? '';
$tempatLahir = $identitas['tempat_lahir'] ?? '';
$tanggalLahir = $identitas['tanggal_lahir'] ?? '';
$ibuKandung = $identitas['nama_ibu_kandung'] ?? '';

$email = $user['email'] ?? '';
$noHp = $identitas['no_hp'] ?? $detailPengajuan['no_hp_baru'] ?? $user['no_hp'] ?? '';

$alamatKtp = $identitas['alamat_ktp'] ?? '';
$domisili = $identitas['domisili'] ?? $peserta['alamat'] ?? '';

/*
|--------------------------------------------------------------------------
| DAFTAR NOMOR KPJ
|--------------------------------------------------------------------------
*/

usort($detailKPJ, function ($a, $b) {
    return ((int) ($a['nomor_urut'] ?? 0))
        <=> ((int) ($b['nomor_urut'] ?? 0));
});

$daftarNomorKPJ = [];

foreach ($detailKPJ as $kpj) {
    $nomor = trim((string) ($kpj['nomor_kpj'] ?? ''));

    if ($nomor !== '') {
        $daftarNomorKPJ[] = [
            'urutan' => count($daftarNomorKPJ) + 1,
            'nomor' => $nomor,
        ];
    }
}

if (empty($daftarNomorKPJ)) {
    $nomorAwal = trim((string) (
        $identitas['nomor_kpj_utama']
        ?? $peserta['nomor_kpj']
        ?? ''
    ));

    if ($nomorAwal !== '') {
        $daftarNomorKPJ[] = [
            'urutan' => 1,
            'nomor' => $nomorAwal,
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kepesertaan | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f2f7fc;
            color: #263746;
        }

        header {
            background: #0878c9;
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 3px 12px #07518a20;
        }

        .brand strong {
            display: block;
            font-size: 21px;
        }

        .brand span {
            display: block;
            font-size: 12px;
            margin-top: 5px;
        }

        header a {
            color: #0878c9;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            background: white;
            padding: 10px 17px;
            border-radius: 25px;
            display: inline-block;
            transition: 0.2s;
        }

        header a:hover {
            background: #eaf5ff;
        }

        main {
            max-width: 1000px;
            margin: 38px auto;
            padding: 0 18px;
        }

        .heading {
            margin-bottom: 22px;
        }

        .heading h1 {
            color: #07518a;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
        }

        .notice {
            background: #eaf5ff;
            border-left: 4px solid #0878c9;
            padding: 15px 17px;
            border-radius: 8px;
            line-height: 1.6;
            font-size: 14px;
            margin-bottom: 22px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 8px 30px #07518a12;
            border: 1px solid #e0ebf5;
            margin-bottom: 20px;
        }

        .section-title {
            color: #07518a;
            font-size: 18px;
            padding-bottom: 13px;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5edf5;
        }

        .section-title span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            border-radius: 7px;
            background: #eaf5ff;
            color: #0878c9;
            font-size: 14px;
            margin-right: 8px;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #526575;
            margin-bottom: 8px;
        }

        .value {
            min-height: 43px;
            padding: 12px 13px;
            border: 1px solid #dce6ef;
            border-radius: 8px;
            background: #f7f9fc;
            color: #263746;
            font-size: 14px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .kpj-section {
            margin-top: 22px;
            padding: 18px;
            background: #f8fbff;
            border: 1px solid #dce8f5;
            border-radius: 12px;
        }

        .kpj-title {
            color: #07518a;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .kpj-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kpj-item {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            background: white;
            border: 1px solid #e1eaf3;
            border-radius: 9px;
        }

        .kpj-number {
            flex-shrink: 0;
            min-width: 58px;
            padding: 7px 9px;
            text-align: center;
            color: #0878c9;
            background: #eaf4ff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .kpj-value {
            min-width: 0;
            color: #263746;
            font-size: 14px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e5edf5;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #f0f6fb;
            color: #07518a;
            font-weight: bold;
        }

        td {
            color: #405466;
        }

        .empty {
            text-align: center;
            color: #718096;
            padding: 22px;
        }

        .document-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .document-item {
            padding: 14px;
            border: 1px solid #dce6ef;
            background: #f7f9fc;
            border-radius: 8px;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .document-item strong {
            display: block;
            color: #07518a;
            margin-bottom: 6px;
        }

        .status {
            display: inline-block;
            background: #e8f8ed;
            color: #176b35;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }

        .alert {
            padding: 14px 16px;
            margin-bottom: 18px;
            border-radius: 8px;
            line-height: 1.5;
            font-size: 14px;
        }

        .success {
            background: #e8f8ed;
            color: #176b35;
        }

        .error {
            background: #fff0f0;
            color: #a52626;
        }

        .btn-ubah-email {
            display: inline-block;
            margin-top: 12px;
            padding: 10px 15px;
            background: #0878c9;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-ubah-email:hover {
            background: #07518a;
        }

        footer {
            text-align: center;
            padding: 24px 16px;
            color: #718096;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            header {
                padding: 17px 5%;
            }

            main {
                margin-top: 25px;
            }

            .card {
                padding: 19px;
            }

            .heading h1 {
                font-size: 24px;
            }

            .data-grid,
            .document-list,
            .kpj-list {
                grid-template-columns: 1fr;
            }

            .kpj-section {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="brand">
        <strong>BPJAMSOSTEK</strong>
        <span>Registrasi Ulang Kepesertaan</span>
    </div>

    <a href="<?= site_url('peserta/dashboard') ?>">
        ← Kembali ke Dashboard
    </a>
</header>

<main>

    <div class="heading">
        <h1>Data Kepesertaan</h1>
        <p>Informasi lengkap identitas, kontak, keluarga, pekerjaan, rekening, dan dokumen kepesertaan Anda.</p>
    </div>

    <?php if (session()->getFlashdata('successKPJ')): ?>
        <div class="alert success">
            <?= esc(session()->getFlashdata('successKPJ')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errorKPJ')): ?>
        <div class="alert error">
            <?= esc(session()->getFlashdata('errorKPJ')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('successEmail')): ?>
        <div class="alert success">
            <?= esc(session()->getFlashdata('successEmail')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errorEmail')): ?>
        <div class="alert error">
            <?= esc(session()->getFlashdata('errorEmail')) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($user) || empty($peserta)): ?>

        <div class="card">
            <div class="alert error">
                Data akun atau kepesertaan belum ditemukan. Silakan hubungi petugas.
            </div>
        </div>

    <?php else: ?>

        <div class="notice">
            <strong>Informasi:</strong>
            Halaman ini menampilkan data kepesertaan yang tersimpan.
            Perubahan data hanya dapat dilakukan melalui menu Registrasi Ulang.
            Data pada profil akan diperbarui setelah pengajuan disetujui petugas.

            <?php if ($pengajuanDisetujui): ?>
                <div class="status">Pengajuan terakhir telah disetujui</div>
            <?php endif; ?>
        </div>

        <!-- 1. IDENTITAS -->
        <section class="card">
            <h2 class="section-title">
                <span>1</span>Informasi Identitas
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Nama Lengkap</label>
                    <div class="value"><?= esc(tampilkanData($nama)) ?></div>
                </div>

                <div class="field">
                    <label>Nomor Induk Kependudukan (NIK)</label>
                    <div class="value"><?= esc(tampilkanData($nik)) ?></div>
                </div>

                <div class="field">
                    <label>Tempat Lahir</label>
                    <div class="value"><?= esc(tampilkanData($tempatLahir)) ?></div>
                </div>

                <div class="field">
                    <label>Tanggal Lahir</label>
                    <div class="value"><?= esc(tanggalIndonesia($tanggalLahir)) ?></div>
                </div>

                <div class="field">
                    <label>Nama Ibu Kandung</label>
                    <div class="value"><?= esc(tampilkanData($ibuKandung)) ?></div>
                </div>
            </div>

            <?php if (!empty($daftarNomorKPJ)): ?>
                <div class="kpj-section">
                    <div class="kpj-title">Nomor KPJ Terdaftar</div>

                    <div class="kpj-list">
                        <?php foreach ($daftarNomorKPJ as $kpj): ?>
                            <div class="kpj-item">
                                <div class="kpj-number">
                                    KPJ <?= esc($kpj['urutan']) ?>
                                </div>

                                <div class="kpj-value">
                                    <?= esc($kpj['nomor']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- 2. KONTAK -->
        <section class="card">
            <h2 class="section-title">
                <span>2</span>Informasi Kontak
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Email Aktif</label>
                    <div class="value"><?= esc(tampilkanData($email)) ?></div>
                </div>

                <div class="field">
                    <label>Nomor HP Aktif</label>
                    <div class="value"><?= esc(tampilkanData($noHp)) ?></div>
                </div>
            </div>
        </section>

        <!-- 3. ALAMAT -->
        <section class="card">
            <h2 class="section-title">
                <span>3</span>Informasi Alamat
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Alamat KTP</label>
                    <div class="value"><?= esc(tampilkanData($alamatKtp)) ?></div>
                </div>

                <div class="field">
                    <label>Alamat Domisili</label>
                    <div class="value"><?= esc(tampilkanData($domisili)) ?></div>
                </div>
            </div>
        </section>

        <!-- 4. KELUARGA -->
        <section class="card">
            <h2 class="section-title">
                <span>4</span>Informasi Susunan Keluarga
            </h2>

            <div class="field" style="margin-bottom:18px;">
                <label>Nomor Kartu Keluarga (KK)</label>
                <div class="value">
                    <?= esc(tampilkanData($identitas['no_kk'] ?? '')) ?>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota Keluarga</th>
                            <th>Hubungan</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th>Jenis Kelamin</th>
                            <th>Nomor HP</th>
                            <th>Email</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($susunanKeluarga)): ?>
                            <?php foreach ($susunanKeluarga as $i => $keluarga): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc(tampilkanData($keluarga['nama'] ?? '')) ?></td>
                                    <td><?= esc(tampilkanData($keluarga['hubungan'] ?? '')) ?></td>
                                    <td>
                                        <?= esc(tampilkanData($keluarga['tempat_lahir'] ?? '')) ?>,
                                        <?= esc(tanggalIndonesia($keluarga['tanggal_lahir'] ?? '')) ?>
                                    </td>
                                    <td><?= esc(tampilkanData($keluarga['jenis_kelamin'] ?? '')) ?></td>
                                    <td><?= esc(tampilkanData($keluarga['no_hp'] ?? '')) ?></td>
                                    <td><?= esc(tampilkanData($keluarga['email'] ?? '')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data susunan keluarga.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 5. KONTAK DARURAT -->
        <section class="card">
            <h2 class="section-title">
                <span>5</span>Informasi Kontak Darurat
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Nama Kontak Darurat</label>
                    <div class="value">
                        <?= esc(tampilkanData($kontakDarurat['nama'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Hubungan</label>
                    <div class="value">
                        <?= esc(tampilkanData($kontakDarurat['hubungan'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Nomor HP</label>
                    <div class="value">
                        <?= esc(tampilkanData($kontakDarurat['no_hp'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Email</label>
                    <div class="value">
                        <?= esc(tampilkanData($kontakDarurat['email'] ?? '')) ?>
                    </div>
                </div>

                <div class="field full">
                    <label>Alamat Kontak Darurat</label>
                    <div class="value">
                        <?= esc(tampilkanData($kontakDarurat['alamat'] ?? '')) ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. PEKERJAAN -->
        <section class="card">
            <h2 class="section-title">
                <span>6</span>Informasi Pekerjaan
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Status Pekerjaan</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['status_pekerjaan'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Nama Perusahaan</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['nama_perusahaan'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Jabatan</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['jabatan'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Nomor Telepon Perusahaan</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['no_telp_perusahaan'] ?? '')) ?>
                    </div>
                </div>

                <div class="field full">
                    <label>Alamat Perusahaan</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['alamat_perusahaan'] ?? '')) ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. REKENING -->
        <section class="card">
            <h2 class="section-title">
                <span>7</span>Informasi Rekening Bank
            </h2>

            <div class="data-grid">
                <div class="field">
                    <label>Nama Pemilik Rekening</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['nama_pemilik_rekening'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Nama Bank</label>
                    <div class="value">
                        <?= esc(tampilkanData($dataPekerjaan['nama_bank'] ?? '')) ?>
                    </div>
                </div>

                <div class="field">
                    <label>Nomor Rekening</label>
                    <div class="value">
                        <?= esc(tampilkanData(
                            $dataPekerjaan['nomor_rekening']
                            ?? $identitas['nomor_rekening']
                            ?? ''
                        )) ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. DOKUMEN -->
        <section class="card">
            <h2 class="section-title">
                <span>8</span>Informasi Dokumen Kepesertaan
            </h2>

            <div class="document-list">

                <?php
                $namaDokumen = [
                    'KTP' => 'Kartu Tanda Penduduk (KTP)',
                    'KK' => 'Kartu Keluarga (KK)',
                    'KPJ' => 'Kartu Peserta Jamsostek (KPJ)',
                    'BUKU_TABUNGAN' => 'Buku Tabungan',
                    'DOKUMEN_LAINNYA' => 'Dokumen Pekerjaan',
                ];
                ?>

                <!-- DOKUMEN UMUM -->
                <?php if (!empty($dokumenPengajuan)): ?>

                    <?php foreach ($dokumenPengajuan as $dokumen): ?>

                        <?php
                        $jenis = $dokumen['jenis_dokumen'] ?? '';
                        $labelDokumen = $namaDokumen[$jenis] ?? $jenis;
                        $namaFile = $dokumen['nama_file'] ?? '';
                        $idDokumen = (int) ($dokumen['id'] ?? 0);
                        ?>

                        <div class="document-item">
                            <strong><?= esc($labelDokumen) ?></strong>

                            <?php if ($namaFile !== '' && $idDokumen > 0): ?>
                                <a
                                    href="<?= site_url('peserta/dokumen/' . $idDokumen) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style="color:#07518a;text-decoration:underline;"
                                >
                                    <?= esc($namaFile) ?>
                                </a>
                            <?php else: ?>
                                Belum tersedia
                            <?php endif; ?>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="document-item">
                        <strong>Dokumen Kepesertaan</strong>
                        Belum tersedia
                    </div>

                <?php endif; ?>

                <!-- DOKUMEN KPJ: HANYA NAMA FILE YANG BISA DIKLIK -->
                <?php if (!empty($detailKPJ)): ?>

                    <?php foreach ($detailKPJ as $index => $kpj): ?>

                        <?php
                        $namaFileKPJ = $kpj['nama_file'] ?? '';
                        $idKPJ = (int) ($kpj['id'] ?? 0);

                        $urlKPJ = $idKPJ > 0
                            ? site_url('peserta/kpj/' . $idKPJ)
                            : '';
                        ?>

                        <div class="document-item">
                            <strong>Dokumen KPJ <?= $index + 1 ?></strong>

                            <?php if ($namaFileKPJ !== '' && $idKPJ > 0): ?>
                                <a
                                    href="<?= esc($urlKPJ) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    style="color:#07518a;text-decoration:underline;"
                                >
                                    <?= esc($namaFileKPJ) ?>
                                </a>
                            <?php else: ?>
                                Belum tersedia
                            <?php endif; ?>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>
        </section>

    <?php endif; ?>

</main>

<footer>
    Registrasi Ulang Kepesertaan BPJAMSOSTEK
</footer>

</body>
</html>
