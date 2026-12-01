
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengajuan | BPJAMSOSTEK</title>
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
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 21px;
        }

        .navbar p {
            font-size: 12px;
            margin-top: 6px;
            color: #e5f4ff;
        }

        .btn-back {
            background: white;
            color: #0877bd;
            padding: 11px 18px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .container {
            max-width: 1550px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: #07518a;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #d9f7e5;
            color: #187443;
        }

        .alert-error {
            background: #ffe1e1;
            color: #b42318;
        }

        .info-box {
            background: #e8f5ff;
            border: 1px solid #c9e5fa;
            border-left: 4px solid #0877bd;
            padding: 16px 18px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 12px;
            line-height: 1.8;
            color: #07518a;
        }

        .table-card {
            background: white;
            padding: 24px;
            border: 1px solid #dceaf5;
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(7, 81, 138, 0.05);
            overflow-x: auto;
        }

        .table-card h2 {
            color: #07518a;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .table-description {
            color: #718096;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .search-box {
            width: 100%;
            max-width: 450px;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #cbdbea;
            border-radius: 9px;
            font-size: 13px;
            outline: none;
        }

        .search-box:focus {
            border-color: #0877bd;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th {
            background: #e8f5ff;
            color: #07518a;
            text-align: left;
            font-size: 12px;
            padding: 15px 12px;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #edf2f7;
            font-size: 12px;
            line-height: 1.7;
            vertical-align: middle;
        }

        .peserta-info strong {
            display: block;
            color: #07518a;
            margin-bottom: 4px;
        }

        .peserta-info span {
            display: block;
            color: #718096;
        }

        .kontak-info {
            line-height: 1.9;
            min-width: 130px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff3d6;
            color: #956300;
        }

        .pemeriksaan-ulang {
            background: #fff0df;
            color: #a65b12;
        }

        .selesai-verifikasi {
            background: #d9f7e5;
            color: #187443;
        }

        .btn-lihat {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-width: 110px;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #0877bd;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .btn-lihat:hover {
            background: #07518a;
        }

        .empty {
            text-align: center;
            color: #718096;
            padding: 35px;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #718096;
            font-size: 11px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 18px 20px;
                flex-wrap: wrap;
            }

            .heading h1 {
                font-size: 23px;
            }

            .table-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">
    <div>
        <h2>BPJAMSOSTEK</h2>
        <p>Registrasi Ulang Kepesertaan</p>
    </div>

    <a href="<?= site_url('petugas/dashboard') ?>" class="btn-back">
        ← Kembali ke Dashboard
    </a>
</header>

<main class="container">

    <section class="heading">
        <h1>Daftar Pengajuan Peserta</h1>
        <p>
            Halaman ini digunakan petugas untuk melihat pengajuan registrasi
            ulang yang masuk. Periksa data peserta dan dokumen pendukung
            sebelum menentukan apakah pengajuan sudah sesuai atau masih
            perlu diperbaiki.
        </p>
    </section>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="info-box">
        <strong>Informasi untuk Petugas</strong><br>
        Periksa informasi yang dikirimkan peserta, termasuk data identitas,
        perubahan informasi, dan dokumen pendukung. Jika data sudah sesuai,
        selesaikan pemeriksaan agar pengajuan dapat dilanjutkan ke tahap
        persetujuan. Jika masih ada data yang tidak sesuai atau belum lengkap,
        kembalikan pengajuan kepada peserta disertai catatan perbaikan.
    </div>

    <section class="table-card">

        <h2>Pengajuan Registrasi Ulang</h2>

        <p class="table-description">
            Berikut adalah daftar pengajuan yang perlu diperiksa,
            pengajuan yang sudah dikirim ulang setelah diperbaiki,
            dan pengajuan yang telah selesai diperiksa untuk dilanjutkan
            ke tahap persetujuan.
        </p>

        <input
            type="text"
            id="pencarianPengajuan"
            class="search-box"
            placeholder="Cari nama peserta atau NIK..."
            aria-label="Cari berdasarkan nama peserta atau NIK"
        >

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peserta</th>
                    <th>NIK</th>
                    <th>Nomor KPJ</th>
                    <th>Email</th>
                    <th>Nomor HP</th>
                    <th>Status Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($pengajuan)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($pengajuan as $item): ?>

                        <?php
                            $status = $item['status'] ?? 'menunggu';

                            if ($status === 'menunggu_pemeriksaan_ulang') {
                                $kelasStatus = 'pemeriksaan-ulang';
                                $labelStatus = 'Menunggu Pemeriksaan Ulang';
                            } elseif ($status === 'selesai_verifikasi') {
                                $kelasStatus = 'selesai-verifikasi';
                                $labelStatus = 'Selesai Diperiksa';
                            } else {
                                $kelasStatus = 'menunggu';
                                $labelStatus = 'Menunggu Pemeriksaan';
                            }
                        ?>

                        <tr class="baris-pengajuan">

                            <td><?= $no++ ?></td>

                            <td>
                                <div class="peserta-info">
                                    <strong>
                                        <?= esc($item['nama'] ?? 'Nama tidak tersedia') ?>
                                    </strong>

                                    <span>
                                        ID Peserta:
                                        <?= esc($item['peserta_id'] ?? '-') ?>
                                    </span>
                                </div>
                            </td>

                            <td>
                                <?= esc($item['nik'] ?? '-') ?>
                            </td>

                            <td>
                                <?= esc($item['nomor_kpj'] ?? '-') ?>
                            </td>

                            <td>
                                <div class="kontak-info">
                                    <?= esc($item['email_lama'] ?? '-') ?>
                                </div>
                            </td>

                            <td>
                                <div class="kontak-info">
                                    <?= esc($item['no_hp_lama'] ?? '-') ?>
                                </div>
                            </td>

                            <td>
                                <span class="status <?= esc($kelasStatus) ?>">
                                    <?= esc($labelStatus) ?>
                                </span>

                                <div style="margin-top:8px;color:#718096;font-size:11px;">
                                    <?= esc($item['jenis_pengajuan'] ?? '-') ?>
                                </div>
                            </td>

                            <td>
                                <a
                                    href="<?= site_url('petugas/detail-pengajuan/' . $item['id']) ?>"
                                    class="btn-lihat"
                                >
                                    Periksa Pengajuan →
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada pengajuan yang masuk untuk diperiksa.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </section>

</main>

<footer>
    BPJAMSOSTEK — Registrasi Ulang Kepesertaan
</footer>

<script>
    const pencarian = document.getElementById('pencarianPengajuan');

    if (pencarian) {
        pencarian.addEventListener('input', function () {
            const kataKunci = this.value.toLowerCase();

            document.querySelectorAll('.baris-pengajuan').forEach(function (baris) {
                const teks = baris.innerText.toLowerCase();

                baris.style.display = teks.includes(kataKunci) ? '' : 'none';
            });
        });
    }
</script>

</body>
</html>
