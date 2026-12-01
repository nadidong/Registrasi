<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat | BPJAMSOSTEK</title>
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

        .header {
            background: linear-gradient(110deg, #0877bd, #07518a);
            color: white;
            padding: 24px 6%;
        }

        .header h2 {
            font-size: 21px;
        }

        .header p {
            margin-top: 6px;
            font-size: 12px;
            color: #e5f4ff;
        }

        .container {
            max-width: 760px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            color: #0877bd;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border: 1px solid #dceaf5;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(7, 81, 138, .07);
        }

        .card h1 {
            color: #07518a;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .description {
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .notice {
            background: #eaf6ff;
            border: 1px solid #d2eaff;
            border-radius: 10px;
            padding: 14px;
            color: #07518a;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .message {
            padding: 12px 14px;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .success {
            background: #e8f8ee;
            color: #18743b;
            border: 1px solid #c5ecd2;
        }

        .error {
            background: #fff0f0;
            color: #a52828;
            border: 1px solid #f3cccc;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            color: #34495e;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #ccdce8;
            border-radius: 9px;
            background: white;
            color: #263746;
            font-size: 14px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #0877bd;
            box-shadow: 0 0 0 3px rgba(8, 119, 189, .10);
        }

        .hint {
            color: #8493a1;
            font-size: 11px;
            margin-top: 7px;
            line-height: 1.6;
        }

        .buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            border-radius: 30px;
            border: none;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary {
            background: #0877bd;
            color: white;
        }

        .btn-primary:hover {
            background: #07518a;
        }

        .btn-secondary {
            background: #edf4f9;
            color: #07518a;
        }

        footer {
            text-align: center;
            color: #718096;
            font-size: 11px;
            line-height: 1.8;
            padding: 25px 15px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 22px 18px;
            }

            .card h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>BPJAMSOSTEK</h2>
    <p>Portal Peserta · Registrasi Ulang Kepesertaan</p>
</header>

<main class="container">
    <a href="<?= site_url('peserta/dashboard') ?>" class="back">
        ← Kembali ke Dashboard
    </a>

    <?php
        $kontak = $kontak ?? [];
        $namaKontak = $kontak['nama_kontak'] ?? '';
        $hubunganTerpilih = $kontak['hubungan'] ?? '';
        $nomorHp = $kontak['no_hp'] ?? '';
        $emailKontak = $kontak['email'] ?? '';

        $daftarHubungan = [
            'Ayah',
            'Ibu',
            'Suami',
            'Istri',
            'Anak',
            'Kakak',
            'Adik',
            'Kakek',
            'Nenek',
            'Paman',
            'Bibi',
            'Saudara',
            'Wali',
            'Lainnya'
        ];
    ?>

    <section class="card">
        <h1>
            <?= !empty($kontak) ? 'Perbarui Kontak Darurat' : 'Tambah Kontak Darurat' ?>
        </h1>

        <p class="description">
            Masukkan informasi satu orang keluarga atau orang terdekat
            yang dapat dihubungi jika diperlukan. Nomor HP wajib diisi,
            sedangkan email bersifat opsional.
        </p>

        <div class="notice">
            Data ini digunakan untuk simulasi registrasi ulang kepesertaan.
            Email kontak darurat boleh dikosongkan.
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="message success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="message error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="message error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <?= esc($error) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('peserta/kontak-darurat') ?>" method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="nama_keluarga">Nama Anggota Keluarga *</label>
                <input
                    type="text"
                    id="nama_keluarga"
                    name="nama_keluarga"
                    value="<?= esc(old('nama_keluarga', $namaKontak)) ?>"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="hubungan">Hubungan dengan Peserta *</label>
                <select id="hubungan" name="hubungan" required>
                    <option value="">-- Pilih Hubungan --</option>

                    <?php foreach ($daftarHubungan as $pilihan): ?>
                        <option
                            value="<?= esc($pilihan) ?>"
                            <?= old('hubungan', $hubunganTerpilih) === $pilihan ? 'selected' : '' ?>
                        >
                            <?= esc($pilihan) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP Kontak Darurat *</label>
                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    value="<?= esc(old('no_hp', $nomorHp)) ?>"
                    placeholder="Contoh: 081234567890"
                    maxlength="20"
                    required
                >
                <p class="hint">
                    Gunakan nomor HP aktif milik keluarga atau orang terdekat.
                </p>
            </div>

            <div class="form-group">
                <label for="email">Email Kontak Darurat (Opsional)</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= esc(old('email', $emailKontak)) ?>"
                    placeholder="Masukkan email jika ada"
                    maxlength="100"
                >
                <p class="hint">
                    Tidak punya email? Bagian ini boleh dikosongkan.
                </p>
            </div>

            <div class="buttons">
                <button type="submit" class="btn btn-primary">
                    <?= !empty($kontak) ? 'Perbarui Kontak' : 'Simpan Kontak' ?>
                </button>

                <a href="<?= site_url('peserta/dashboard') ?>"
                   class="btn btn-secondary">
                    Batal
                </a>
            </div>
        </form>
    </section>
</main>

<footer>
    Simulasi Registrasi Ulang Kepesertaan — BPJAMSOSTEK<br>
    Proyek pembelajaran dengan data dummy, bukan layanan resmi BPJS Ketenagakerjaan.
</footer>

</body>
</html>
