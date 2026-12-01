
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval Pengajuan | BPJAMSOSTEK</title>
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
            --green: #27a65b;
            --yellow: #ffcf24;
            --background: #f3f7fb;
            --border: #e4ebf2;
            --text: #263445;
            --muted: #718096;
        }

        body {
            background: var(--background);
            color: var(--text);
        }

        /* HEADER */
        .topbar {
            min-height: 76px;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 7%;
            gap: 15px;
            flex-wrap: wrap;
            box-shadow: 0 3px 12px #07518a20;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand strong {
            display: block;
            color: white;
            font-size: 21px;
        }

        .brand span {
            display: block;
            color: white;
            font-size: 12px;
            margin-top: 5px;
        }

        .back {
            display: inline-block;
            text-decoration: none;
            color: var(--blue);
            background: white;
            font-size: 13px;
            font-weight: bold;
            padding: 10px 17px;
            border-radius: 25px;
            white-space: nowrap;
            transition: .2s;
        }

        .back:hover {
            background: #eaf5ff;
        }

        .container {
            max-width: 1350px;
            margin: 30px auto;
            padding: 0 30px 40px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: var(--dark-blue);
            font-size: 27px;
            margin-bottom: 8px;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .info-box {
            background: #eaf5ff;
            border: 1px solid #cfe7fb;
            border-left: 5px solid var(--blue);
            border-radius: 9px;
            padding: 16px 19px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.7;
            color: #31536e;
        }

        .summary {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .summary-label {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .summary-number {
            color: var(--dark-blue);
            font-size: 32px;
            font-weight: bold;
        }

        .summary-icon {
            width: 52px;
            height: 52px;
            background: #fff4d6;
            color: #b17a00;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
        }

        .section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-title h2 {
            color: var(--dark-blue);
            font-size: 18px;
        }

        .search {
            width: 300px;
            max-width: 100%;
            padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            outline: none;
            font-size: 13px;
        }

        .search:focus {
            border-color: var(--blue);
        }

        .approval-list {
            display: grid;
            gap: 16px;
        }

        .approval-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,.03);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--border);
        }

        .participant-name {
            color: var(--dark-blue);
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .participant-number {
            color: var(--muted);
            font-size: 12px;
        }

        .status {
            background: #fff3d2;
            color: #946500;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .card-content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px 0;
        }

        .field-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 7px;
        }

        .field-value {
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description {
            background: #f7fafd;
            border-radius: 8px;
            padding: 13px 15px;
            margin-bottom: 18px;
        }

        .description p {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 6px;
        }

        .description div {
            font-size: 13px;
            line-height: 1.6;
        }

        .card-footer {
            border-top: 1px solid var(--border);
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .date {
            color: var(--muted);
            font-size: 12px;
        }

        .btn-detail {
            display: inline-block;
            text-decoration: none;
            background: var(--blue);
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-detail:hover {
            background: var(--dark-blue);
        }

        .empty {
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: var(--dark-blue);
            font-size: 17px;
            margin-bottom: 8px;
        }

        .empty p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .hidden {
            display: none !important;
        }

        @media(max-width: 750px) {
            .topbar {
                padding: 14px 5%;
            }

            .container {
                padding: 0 15px 30px;
                margin-top: 22px;
            }

            .section-title {
                align-items: flex-start;
                flex-direction: column;
            }

            .search {
                width: 100%;
            }

            .card-content {
                grid-template-columns: repeat(2, 1fr);
                gap: 17px;
            }

            .card-header,
            .card-footer {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media(max-width: 430px) {
            .card-content {
                grid-template-columns: 1fr;
            }

            .heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="brand">
        <strong>BPJAMSOSTEK</strong>
        <span>Registrasi Ulang Kepesertaan</span>
    </div>

    <a href="<?= site_url('petugas/dashboard') ?>" class="back">
        &larr; Kembali ke Dashboard
    </a>
</header>

<main class="container">

    <div class="heading">
        <h1>Approval Pengajuan</h1>
        <p>
            Kelola keputusan akhir pengajuan peserta yang telah selesai
            melalui tahap pemeriksaan dan verifikasi.
        </p>
    </div>

    <div class="info-box">
        <strong>Informasi Approval</strong><br>
        Halaman ini hanya menampilkan pengajuan yang sudah selesai
        diverifikasi dan menunggu keputusan akhir petugas.
        Petugas dapat membuka detail pengajuan untuk menerima atau menolak.
    </div>

    <section class="summary">
        <div>
            <div class="summary-label">Total Pengajuan Menunggu Approval</div>
            <div class="summary-number">
                <?= is_countable($pengajuan ?? []) ? count($pengajuan) : 0 ?>
            </div>
        </div>

        <div class="summary-icon">◷</div>
    </section>

    <div class="section-title">
        <h2>Daftar Keputusan Akhir</h2>

        <input
            type="text"
            id="cariApproval"
            class="search"
            placeholder="Cari nama peserta atau NIK..."
        >
    </div>

    <?php if (!empty($pengajuan)): ?>

        <div class="approval-list" id="approvalList">

            <?php foreach ($pengajuan as $row): ?>

                <article
                    class="approval-card"
                    data-search="<?= esc(strtolower(
                        ($row->nama ?? '') . ' ' .
                        ($row->nik ?? '') . ' ' .
                        ($row->nomor_kpj ?? '')
                    )) ?>"
                >

                    <div class="card-header">
                        <div>
                            <div class="participant-name">
                                <?= esc($row->nama ?? '-') ?>
                            </div>

                            <div class="participant-number">
                                NIK: <?= esc($row->nik ?? '-') ?>
                            </div>
                        </div>

                        <span class="status">
                            Menunggu Approval
                        </span>
                    </div>

                    <div class="card-content">

                        <div>
                            <div class="field-label">Nomor KPJ</div>
                            <div class="field-value">
                                <?= esc($row->nomor_kpj ?? '-') ?>
                            </div>
                        </div>

                        <div>
                            <div class="field-label">Email Peserta</div>
                            <div class="field-value">
                                <?= esc($row->email_lama ?? '-') ?>
                            </div>
                        </div>

                        <div>
                            <div class="field-label">Jenis Pengajuan</div>
                            <div class="field-value">
                                <?= esc(ucwords(str_replace(
                                    ['_', ','],
                                    [' ', ', '],
                                    $row->jenis_pengajuan ?? '-'
                                ))) ?>
                            </div>
                        </div>

                    </div>

                    <div class="description">
                        <p>Keterangan Pengajuan</p>
                        <div>
                            <?= esc($row->keterangan ?: 'Tidak ada keterangan tambahan.') ?>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="date">
                            Tanggal pengajuan:
                            <?= !empty($row->tanggal_pengajuan)
                                ? esc(date('d-m-Y', strtotime($row->tanggal_pengajuan)))
                                : '-' ?>
                        </div>

                        <a
                            href="<?= site_url('petugas/detail-pengajuan/' . $row->id) ?>"
                            class="btn-detail"
                        >
                            Buka Keputusan Akhir &rarr;
                        </a>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="empty hidden" id="tidakDitemukan">
            <div class="empty-icon">⌕</div>
            <h3>Pengajuan Tidak Ditemukan</h3>
            <p>Coba gunakan nama peserta atau NIK yang berbeda.</p>
        </div>

    <?php else: ?>

        <div class="empty">
            <div class="empty-icon">✓</div>
            <h3>Belum Ada Pengajuan untuk Approval</h3>
            <p>
                Saat ini belum ada pengajuan yang selesai diverifikasi
                dan menunggu keputusan akhir.
            </p>
        </div>

    <?php endif; ?>

</main>

<script>
    const pencarian = document.getElementById('cariApproval');

    if (pencarian) {
        pencarian.addEventListener('input', function () {
            const kataKunci = this.value.toLowerCase().trim();
            const kartu = document.querySelectorAll('.approval-card');
            let jumlahTampil = 0;

            kartu.forEach(function (item) {
                const cocok = item.dataset.search.includes(kataKunci);

                item.classList.toggle('hidden', !cocok);

                if (cocok) {
                    jumlahTampil++;
                }
            });

            const pesan = document.getElementById('tidakDitemukan');

            if (pesan) {
                pesan.classList.toggle('hidden', jumlahTampil !== 0);
            }
        });
    }
</script>

</body>
</html>
