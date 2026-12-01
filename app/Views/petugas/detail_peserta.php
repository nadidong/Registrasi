
<?php

// ======================================================
// HELPER TAMPILAN
// ======================================================

$nilai = function ($data, array $kolom, $default = '-') {
    foreach ($kolom as $key) {
        if (
            is_array($data) &&
            isset($data[$key]) &&
            trim((string) $data[$key]) !== ''
        ) {
            return $data[$key];
        }
    }

    return $default;
};

$tampilkanTanggal = function ($tanggal) {
    if (empty($tanggal) || $tanggal === '0000-00-00') {
        return '-';
    }

    return $tanggal;
};

$daftarKpjDariSnapshot = function ($snapshot) {
    $daftar = [];

    $detail = $snapshot['data_pengajuan']['detail_kpj_pengajuan'] ?? [];

    if (is_array($detail)) {
        foreach ($detail as $item) {
            $urut = (int) ($item['nomor_urut'] ?? 0);
            $nomor = trim((string) ($item['nomor_kpj'] ?? ''));

            if ($urut > 0 && $nomor !== '') {
                $daftar[$urut] = [
                    'nomor' => $nomor,
                    'file' => $item['nama_file'] ?? '',
                ];
            }
        }
    }

    if (empty($daftar)) {
        $nomor = trim((string) (
            $snapshot['data_utama']['peserta']['nomor_kpj'] ?? ''
        ));

        if ($nomor !== '') {
            $daftar[1] = [
                'nomor' => $nomor,
                'file' => '',
            ];
        }
    }

    ksort($daftar);

    return $daftar;
};

$formatStatus = function ($status) {
    return match (strtolower((string) $status)) {
        'menunggu' => 'Menunggu Verifikasi',
        'menunggu_pemeriksaan_ulang' => 'Menunggu Pemeriksaan Ulang',
        'selesai_verifikasi' => 'Selesai Verifikasi',
        'menunggu_approval' => 'Menunggu Approval',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        default => ucwords(str_replace('_', ' ', (string) $status)),
    };
};

$kelasStatus = function ($status) {
    return match (strtolower((string) $status)) {
        'diterima' => 'diterima',
        'perlu_perbaikan', 'ditolak' => 'perbaikan',
        'menunggu',
        'menunggu_pemeriksaan_ulang',
        'selesai_verifikasi',
        'menunggu_approval' => 'menunggu',
        default => 'netral',
    };
};

// ======================================================
// DATA VIEW
// ======================================================

$dataDiri = $dataDiri ?? [];
$susunanKeluarga = $susunanKeluarga ?? [];
$rekening = $rekening ?? [];
$dokumenPeserta = $dokumenPeserta ?? [];
$dokumenKpjPeserta = $dokumenKpjPeserta ?? [];
$riwayat = $riwayat ?? [];
$riwayatDataPeserta = $riwayatDataPeserta ?? [];

$daftarNomorKpj = $peserta['daftar_nomor_kpj'] ?? [];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Peserta | BPJAMSOSTEK</title>

    <link rel="icon" type="image/svg+xml"
        href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f7fb;
            color: #263746;
        }

        .header {
            min-height: 76px;
            background: #0878c9;
            color: white;
            padding: 12px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 3px 12px #07518a20;
            position: sticky;
            top: 0;
            z-index: 10;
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

        .back {
            display: inline-block;
            text-decoration: none;
            color: #0878c9;
            background: white;
            font-size: 13px;
            font-weight: bold;
            padding: 10px 17px;
            border-radius: 25px;
        }

        .container {
            max-width: 1150px;
            margin: 30px auto;
            padding: 0 22px;
        }

        .top {
            margin-bottom: 22px;
        }

        .top h3 {
            color: #07518a;
            font-size: 22px;
        }

        .top p {
            font-size: 13px;
            color: #718096;
            margin-top: 6px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
            margin-bottom: 22px;
        }

        .card h4 {
            color: #07518a;
            font-size: 17px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e9eef3;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .detail-item small {
            display: block;
            color: #82909d;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 14px;
            color: #263746;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .empty {
            color: #8794a0;
            font-size: 13px;
            line-height: 1.7;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e9eef3;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            background: #edf6fc;
            color: #07518a;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .diterima {
            background: #d8f3e2;
            color: #16723b;
        }

        .perbaikan {
            background: #ffe2e2;
            color: #b42318;
        }

        .netral {
            background: #e9eef3;
            color: #52616f;
        }

        .document-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .document-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px;
            border: 1px solid #e5edf4;
            border-radius: 10px;
            background: #fbfdff;
        }

        .document-info {
            min-width: 0;
        }

        .document-info strong {
            display: block;
            color: #263746;
            font-size: 14px;
            margin-bottom: 6px;
            overflow-wrap: anywhere;
        }

        .document-info small {
            display: block;
            color: #82909d;
            font-size: 12px;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .document-button {
            display: inline-block;
            flex-shrink: 0;
            text-decoration: none;
            color: white;
            background: #0878c9;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .kpj-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kpj-card {
            padding: 17px;
            border: 1px solid #e5edf4;
            border-radius: 10px;
            background: #fbfdff;
        }

        .kpj-card small {
            display: block;
            color: #82909d;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .kpj-card strong {
            color: #07518a;
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .history-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .history-item {
            padding: 17px;
            border: 1px solid #e5edf4;
            border-radius: 10px;
            background: #fbfdff;
        }

        .history-heading {
            margin-bottom: 13px;
            font-size: 13px;
            color: #263746;
            line-height: 1.8;
        }

        .history-heading small {
            display: block;
            color: #82909d;
        }

        .kpj-history-table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
        }

        .kpj-history-table th,
        .kpj-history-table td {
            border: 1px solid #e5edf4;
            padding: 11px;
        }

        .kpj-old {
            color: #b42318;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .kpj-new {
            color: #16723b;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #8794a0;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .header {
                padding: 15px 20px;
            }

            .container {
                padding: 0 14px;
            }

            .detail-grid,
            .kpj-list {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 17px;
            }

            .document-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .document-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div class="brand">
        <strong>BPJAMSOSTEK</strong>
        <span>Registrasi Ulang Kepesertaan</span>
    </div>

    <a href="<?= site_url('petugas/data-peserta') ?>" class="back">
        ← Kembali ke Data Peserta
    </a>
</header>

<main class="container">

    <div class="top">
        <h3>Detail Peserta</h3>
        <p>Informasi lengkap identitas, kepesertaan, dokumen, dan riwayat peserta.</p>
    </div>

    <!-- IDENTITAS PESERTA -->
    <section class="card">
        <h4>Informasi Identitas Peserta</h4>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Nama Lengkap</small>
                <strong><?= esc($peserta['nama'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <small>NIK</small>
                <strong><?= esc($peserta['nik'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <small>Tempat Lahir</small>
                <strong><?= esc($nilai($dataDiri, ['tempat_lahir', 'kota_lahir'])) ?></strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Lahir</small>
                <strong><?= esc($tampilkanTanggal($nilai($dataDiri, ['tanggal_lahir'], $peserta['tanggal_lahir'] ?? '-'))) ?></strong>
            </div>

            <div class="detail-item">
                <small>Nama Ibu Kandung</small>
                <strong><?= esc($nilai($dataDiri, ['nama_ibu_kandung', 'nama_ibu'])) ?></strong>
            </div>

            <div class="detail-item">
                <small>Alamat Sesuai KTP</small>
                <strong>
                    <?= esc($nilai($dataDiri, ['alamat_ktp', 'alamat_sesuai_ktp'])) ?>
                </strong>
            </div>

            <div class="detail-item">
                <small>Alamat Domisili</small>
                <strong>
                    <?= esc($nilai($dataDiri, ['domisili', 'alamat_domisili'], $peserta['alamat'] ?? '-')) ?>
                </strong>
            </div>
        </div>
    </section>

    <!-- KEPESERTAAN -->
    <section class="card">
        <h4>Informasi Kepesertaan</h4>

        <div class="detail-grid" style="margin-bottom:20px">
            <div class="detail-item">
                <small>Status Pengajuan Terakhir</small>
                <strong>
                    <?php if (!empty($pengajuanAktif)): ?>
                        <span class="badge diterima">Disetujui</span>
                    <?php else: ?>
                        <span class="badge netral">Belum Ada Pengajuan Disetujui</span>
                    <?php endif; ?>
                </strong>
            </div>

            <div class="detail-item">
                <small>Jumlah Nomor KPJ</small>
                <strong><?= count($daftarNomorKpj) ?> Nomor</strong>
            </div>
        </div>

        <?php if (!empty($daftarNomorKpj)): ?>
            <div class="kpj-list">
                <?php foreach ($daftarNomorKpj as $index => $nomor): ?>
                    <div class="kpj-card">
                        <small>Nomor KPJ <?= $index + 1 ?></small>
                        <strong><?= esc($nomor) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Belum terdapat nomor KPJ yang tersimpan.</p>
        <?php endif; ?>
    </section>

    <!-- KONTAK PESERTA -->
    <section class="card">
        <h4>Informasi Kontak Peserta</h4>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Email</small>
                <strong><?= esc($peserta['email'] ?? '-') ?></strong>
            </div>

            <div class="detail-item">
                <small>Nomor HP</small>
                <strong><?= esc($peserta['no_hp'] ?? '-') ?></strong>
            </div>
        </div>
    </section>

        <!-- SUSUNAN KELUARGA -->
        <section class="card">
            <h4>Informasi Susunan Keluarga</h4>

            <?php if (!empty($susunanKeluarga)): ?>

                <div class="detail-item" style="margin-bottom:20px;">
                    <small>Nomor Kartu Keluarga (KK)</small>
                    <strong>
                        <?= esc($nilai($dataDiri, [
                            'nomor_kk',
                            'no_kk',
                            'nomor_kartu_keluarga'
                        ])) ?>
                    </strong>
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
                            <?php foreach ($susunanKeluarga as $i => $keluarga): ?>
                                <?php
                                $tempatLahir = $nilai($keluarga, [
                                    'tempat_lahir',
                                    'kota_lahir'
                                ], '');

                                $tanggalLahir = $nilai($keluarga, [
                                    'tanggal_lahir'
                                ], '');

                                $tempatTanggalLahir = '-';

                                if ($tempatLahir !== '' && $tanggalLahir !== '') {
                                    $tempatTanggalLahir = $tempatLahir . ', ' . $tanggalLahir;
                                } elseif ($tempatLahir !== '') {
                                    $tempatTanggalLahir = $tempatLahir;
                                } elseif ($tanggalLahir !== '') {
                                    $tempatTanggalLahir = $tanggalLahir;
                                }
                                ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <?= esc($nilai($keluarga, [
                                            'nama',
                                            'nama_lengkap',
                                            'nama_anggota'
                                        ])) ?>
                                    </td>

                                    <td>
                                        <?= esc($nilai($keluarga, [
                                            'hubungan',
                                            'status_hubungan'
                                        ])) ?>
                                    </td>

                                    <td><?= esc($tempatTanggalLahir) ?></td>

                                    <td>
                                        <?= esc($nilai($keluarga, [
                                            'jenis_kelamin'
                                        ])) ?>
                                    </td>

                                    <td>
                                        <?= esc($nilai($keluarga, [
                                            'no_hp',
                                            'nomor_hp',
                                            'telepon'
                                        ])) ?>
                                    </td>

                                    <td>
                                        <?= esc($nilai($keluarga, [
                                            'email'
                                        ])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <p class="empty">
                    Belum terdapat data susunan keluarga pada pengajuan yang disetujui.
                </p>
            <?php endif; ?>
        </section>

    <!-- KONTAK DARURAT -->
    <section class="card">
        <h4>Kontak Keluarga Darurat</h4>

        <?php if (!empty($kontakDarurat)): ?>
            <div class="detail-grid">
                <div class="detail-item">
                    <small>Nama Kontak</small>
                    <strong><?= esc($nilai($kontakDarurat, ['nama_kontak', 'nama'])) ?></strong>
                </div>

                <div class="detail-item">
                    <small>Hubungan Keluarga</small>
                    <strong><?= esc($nilai($kontakDarurat, ['hubungan'])) ?></strong>
                </div>

                <div class="detail-item">
                    <small>Nomor HP</small>
                    <strong><?= esc($nilai($kontakDarurat, ['no_hp', 'nomor_hp'])) ?></strong>
                </div>

                <div class="detail-item">
                    <small>Email</small>
                    <strong><?= esc($nilai($kontakDarurat, ['email'])) ?></strong>
                </div>
            </div>
        <?php else: ?>
            <p class="empty">Belum terdapat informasi kontak darurat.</p>
        <?php endif; ?>
    </section>

    <!-- REKENING BANK -->
    <section class="card">
        <h4>Informasi Rekening Bank</h4>

        <?php
        $adaRekening =
            !empty($rekening['nama_pemilik_rekening']) ||
            !empty($rekening['nama_bank']) ||
            !empty($rekening['nomor_rekening']);
        ?>

        <?php if ($adaRekening): ?>
            <div class="detail-grid">
                <div class="detail-item">
                    <small>Nama Pemilik Rekening</small>
                    <strong><?= esc($rekening['nama_pemilik_rekening'] ?: '-') ?></strong>
                </div>

                <div class="detail-item">
                    <small>Nama Bank</small>
                    <strong><?= esc($rekening['nama_bank'] ?: '-') ?></strong>
                </div>

                <div class="detail-item">
                    <small>Nomor Rekening</small>
                    <strong><?= esc($rekening['nomor_rekening'] ?: '-') ?></strong>
                </div>
            </div>
        <?php else: ?>
            <p class="empty">Belum terdapat data rekening bank.</p>
        <?php endif; ?>
    </section>

    <!-- DOKUMEN PENDUKUNG PESERTA -->
    <section class="card">
        <h4>Dokumen Pendukung Peserta</h4>

        <?php if (!empty($dokumenPeserta) || !empty($dokumenKpjPeserta)): ?>
            <div class="document-list">

                <!-- DOKUMEN BIASA -->
                <?php foreach ($dokumenPeserta as $dokumen): ?>
                    <div class="document-item">
                        <div class="document-info">
                            <strong><?= esc($dokumen['jenis_dokumen'] ?? 'Dokumen') ?></strong>

                            <small>Nama file: <?= esc($dokumen['nama_file'] ?? '-') ?></small>
                            <small>Pengajuan: <?= esc($dokumen['jenis_pengajuan'] ?? '-') ?></small>
                            <small>Tanggal: <?= esc($dokumen['tanggal_pengajuan'] ?? '-') ?></small>
                            <small>Status: <?= esc($formatStatus($dokumen['status'] ?? '')) ?></small>
                            <small>Diunggah: <?= esc($dokumen['created_at'] ?? '-') ?></small>
                        </div>

                        <a
                            href="<?= site_url('petugas/lihat-dokumen/' . (int) ($dokumen['id'] ?? 0)) ?>"
                            class="document-button"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Lihat Dokumen
                        </a>
                    </div>
                <?php endforeach; ?>

                <!-- DOKUMEN KPJ -->
                <?php foreach ($dokumenKpjPeserta as $dokumen): ?>
                    <div class="document-item">
                        <div class="document-info">
                            <strong>Dokumen KPJ <?= esc($dokumen['nomor_urut'] ?? '-') ?></strong>

                            <small>Nomor KPJ: <?= esc($dokumen['nomor_kpj'] ?? '-') ?></small>
                            <small>Nama file: <?= esc($dokumen['nama_file'] ?? '-') ?></small>
                            <small>Pengajuan: <?= esc($dokumen['jenis_pengajuan'] ?? '-') ?></small>
                            <small>Tanggal: <?= esc($dokumen['tanggal_pengajuan'] ?? '-') ?></small>
                            <small>Status: <?= esc($formatStatus($dokumen['status'] ?? '')) ?></small>
                            <small>Diunggah: <?= esc($dokumen['created_at'] ?? '-') ?></small>
                        </div>

                        <a
                            href="<?= site_url('petugas/lihat-dokumen-kpj/' . (int) ($dokumen['id'] ?? 0)) ?>"
                            class="document-button"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            Lihat Dokumen
                        </a>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php else: ?>
            <p class="empty">Belum ada dokumen pendukung yang tersimpan.</p>
        <?php endif; ?>
    </section>

    <!-- RIWAYAT PERUBAHAN KPJ -->
    <section class="card">
        <h4>Riwayat Perubahan KPJ</h4>

        <?php if (!empty($riwayatDataPeserta)): ?>
            <div class="history-list">

                <?php foreach ($riwayatDataPeserta as $itemRiwayat): ?>
                    <?php
                    $dataLama = $itemRiwayat['data_lama'] ?? [];
                    $dataBaru = $itemRiwayat['data_baru'] ?? [];

                    if (is_string($dataLama)) {
                        $dataLama = json_decode($dataLama, true) ?? [];
                    }

                    if (is_string($dataBaru)) {
                        $dataBaru = json_decode($dataBaru, true) ?? [];
                    }

                    $kpjLama = $daftarKpjDariSnapshot($dataLama);
                    $kpjBaru = $daftarKpjDariSnapshot($dataBaru);

                    $semuaUrutan = array_unique(array_merge(
                        array_keys($kpjLama),
                        array_keys($kpjBaru)
                    ));

                    sort($semuaUrutan);
                    ?>

                    <div class="history-item">
                        <div class="history-heading">
                            <strong>
                                Pengajuan #<?= esc($itemRiwayat['registrasi_ulang_id'] ?? '-') ?>
                            </strong>

                            <small>
                                Tanggal perubahan:
                                <?= esc($itemRiwayat['created_at'] ?? '-') ?>
                            </small>
                        </div>

                        <?php if (!empty($semuaUrutan)): ?>
                            <div class="table-wrap">
                                <table class="kpj-history-table">
                                    <thead>
                                        <tr>
                                            <th>Nomor Urut</th>
                                            <th>KPJ Lama</th>
                                            <th>KPJ Baru</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($semuaUrutan as $urut): ?>
                                            <?php
                                            $lama = $kpjLama[$urut] ?? [];
                                            $baru = $kpjBaru[$urut] ?? [];
                                            ?>

                                            <tr>
                                                <td>
                                                    <strong>KPJ <?= esc($urut) ?></strong>
                                                </td>

                                                <td class="kpj-old">
                                                    <?= esc($lama['nomor'] ?? 'Tidak ada sebelumnya') ?>

                                                    <?php if (!empty($lama['file'])): ?>
                                                        <br>
                                                        <small>File: <?= esc($lama['file']) ?></small>
                                                    <?php endif; ?>
                                                </td>

                                                <td class="kpj-new">
                                                    <?= esc($baru['nomor'] ?? 'Tidak ada pada pengajuan baru') ?>

                                                    <?php if (!empty($baru['file'])): ?>
                                                        <br>
                                                        <small>File: <?= esc($baru['file']) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="empty">
                                Snapshot pengajuan ini belum memiliki data nomor KPJ.
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

            </div>
        <?php else: ?>
            <p class="empty">
                Belum terdapat riwayat perubahan data peserta yang disetujui.
            </p>
        <?php endif; ?>
    </section>

    <!-- RIWAYAT PENGAJUAN -->
    <section class="card">
        <h4>Riwayat Pengajuan Registrasi Ulang</h4>

        <?php if (!empty($riwayat)): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Jenis Pengajuan</th>
                            <th>Status</th>
                            <th>Petugas Pemeriksa</th>
                            <th>Tanggal Verifikasi</th>
                            <th>Catatan Petugas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($riwayat as $i => $item): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td><?= esc($item['tanggal_pengajuan'] ?? '-') ?></td>

                                <td><?= esc($item['jenis_pengajuan'] ?? '-') ?></td>

                                <td>
                                    <span class="badge <?= esc($kelasStatus($item['status'] ?? '')) ?>">
                                        <?= esc($formatStatus($item['status'] ?? '')) ?>
                                    </span>
                                </td>

                                <td><?= esc($item['nama_petugas'] ?? '-') ?></td>

                                <td><?= esc($item['tanggal_verifikasi'] ?? '-') ?></td>

                                <td><?= esc($item['catatan_petugas'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty">Belum terdapat riwayat pengajuan registrasi ulang.</p>
        <?php endif; ?>
    </section>

</main>

<footer class="footer">
    © <?= date('Y') ?> Simulasi Sistem Registrasi Ulang Kepesertaan BPJAMSOSTEK
</footer>

</body>
</html>
