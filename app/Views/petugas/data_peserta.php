
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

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

        :root {
            --blue: #0878c9;
            --dark-blue: #07518a;
            --border: #e4ebf2;
            --muted: #718096;
        }

        .header {
            background: var(--blue);
            color: white;
            padding: 18px 7%;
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
            background: white;
            color: var(--blue);
            text-decoration: none;
            padding: 10px 17px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            transition: .2s;
        }

        .back:hover {
            background: #eaf5ff;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto;
            padding: 0 22px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 22px;
        }

        .top h3 {
            color: var(--dark-blue);
            font-size: 21px;
        }

        .info {
            background: #e5f3ff;
            border-left: 4px solid var(--blue);
            padding: 15px 18px;
            border-radius: 7px;
            margin-bottom: 22px;
            font-size: 13px;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
            border: 1px solid var(--border);
        }

        .card h4 {
            color: var(--dark-blue);
            margin-bottom: 17px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e9eef3;
            font-size: 13px;
        }

        th {
            background: #edf6fc;
            color: var(--dark-blue);
            font-weight: bold;
        }

        tr:hover td {
            background: #fafcff;
        }

        .badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .belum {
            background: #eef1f4;
            color: #59636e;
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

        .empty {
            text-align: center;
            padding: 30px;
            color: #788592;
        }

        .btn-detail {
            display: inline-block;
            background: var(--blue);
            color: white;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            transition: .2s;
        }

        .btn-detail:hover {
            background: var(--dark-blue);
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #8794a0;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .header {
                padding: 17px 5%;
            }

            .container {
                padding: 0 14px;
                margin-top: 22px;
            }

            .card {
                padding: 15px;
            }

            .top h3 {
                font-size: 19px;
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

        <a href="<?= site_url('petugas/dashboard') ?>" class="back">
            &larr; Kembali ke Dashboard
        </a>
    </header>

    <main class="container">

        <div class="top">
            <div>
                <h3>Data Seluruh Peserta</h3>
                <p style="font-size:13px; color:#718096; margin-top:6px;">
                    Informasi peserta dan status pengajuan registrasi ulang.
                </p>
            </div>
        </div>

        <div class="info">
            <strong>Informasi:</strong>
            Halaman ini menampilkan seluruh peserta yang tercatat dalam sistem.
            Peserta yang belum mengajukan perubahan data tetap ditampilkan dan
            tidak otomatis dianggap memiliki kepesertaan tidak aktif.
        </div>

        <section class="card">
            <h4>Daftar Peserta</h4>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Peserta</th>
                            <th>NIK</th>
                            <th>Nomor KPJ</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Status Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($peserta)): ?>
                            <?php foreach ($peserta as $i => $row): ?>

                                <?php
                                    $status = $row['status_pengajuan'] ?? '';

                                    $badgeClass = match ($status) {
                                        'menunggu',
                                        'menunggu_pemeriksaan_ulang',
                                        'selesai_verifikasi',
                                        'menunggu_approval' => 'menunggu',

                                        'diterima' => 'diterima',

                                        'perlu_perbaikan',
                                        'ditolak' => 'perbaikan',

                                        default => 'belum',
                                    };
                                ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($row['nama']) ?></td>
                                    <td><?= esc($row['nik']) ?></td>
                                    <td><?= esc($row['nomor_kpj'] ?? '-') ?></td>
                                    <td><?= esc($row['email'] ?? '-') ?></td>
                                    <td><?= esc($row['no_hp'] ?? '-') ?></td>

                                    <td>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= esc($row['status_label'] ?? 'Belum Mengajukan') ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="<?= site_url('petugas/detail-peserta/' . $row['id']) ?>"
                                            class="btn-detail"
                                        >
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data peserta yang tersedia.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="footer">
        © <?= date('Y') ?> Simulasi Sistem Registrasi Ulang Kepesertaan BPJAMSOSTEK
    </footer>

</body>
</html>
