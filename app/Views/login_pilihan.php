
<?php
helper('url');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f2f7fb;
            display: flex;
            flex-direction: column;
            color: #263746;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 20px;
        }

        .container {
            width: 100%;
            max-width: 900px;
        }

        .heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 145px;
            height: 65px;
            object-fit: contain;
            margin-bottom: 5px;
        }

        .brand-text {
            color: #07518a;
            font-size: 20px;
            font-weight: bold;
        }

        .subtitle {
            color: #687787;
            font-size: 12px;
            margin-top: 5px;
        }

        .heading h1 {
            color: #07518a;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #687787;
            font-size: 14px;
            line-height: 1.7;
        }

        .choice-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
            max-width: 760px;
            margin: 0 auto;
        }

        .choice-card {
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 14px;
            padding: 32px 25px;
            text-align: center;
            text-decoration: none;
            border: 1px solid #e3ebf0;
            box-shadow: 0 8px 28px rgba(0, 65, 110, 0.07);
            transition: .2s;
        }

        .choice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 65, 110, 0.13);
        }

        .choice-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border-radius: 18px;
            font-size: 34px;
        }

        .peserta .choice-icon {
            background: #e2f3ff;
        }

        .petugas .choice-icon {
            background: #e5f6eb;
        }

        .choice-card h2 {
            color: #07518a;
            font-size: 21px;
            margin-bottom: 12px;
        }

        .choice-card p {
            color: #687787;
            font-size: 13px;
            line-height: 1.7;
            min-height: 88px;
            margin-bottom: 22px;
        }

        .choice-button {
            display: block;
            margin-top: auto;
            padding: 13px 10px;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .peserta .choice-button {
            background: #0878c9;
        }

        .peserta:hover .choice-button {
            background: #07518a;
        }

        .petugas .choice-button {
            background: #27a65b;
        }

        .petugas:hover .choice-button {
            background: #208449;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #0878c9;
            font-size: 14px;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            background: #07518a;
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .choice-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .heading h1 {
                font-size: 25px;
            }

            .choice-card {
                padding: 28px 22px;
            }

            .choice-card p {
                min-height: auto;
            }

            .brand-logo {
                width: 125px;
                height: 55px;
            }
        }
    </style>
</head>

<body>

<main>
    <div class="container">

        <div class="heading">

            <div class="brand">
                <img
                    src="https://www.bpjsketenagakerjaan.go.id/assets/uploads/news/27102023_091008_dorong_universal_coverage,_pemerintah_kaji_skema_pbi_jamsostek.png"
                    alt="Logo BPJS Ketenagakerjaan"
                    class="brand-logo"
                    onerror="this.style.display='none';"
                >

                <div class="brand-text">
                    BPJAMSOSTEK
                </div>

                <div class="subtitle">
                    Sistem Registrasi Ulang Kepesertaan
                </div>
            </div>

            <h1>Login</h1>

            <p>
                Silakan pilih jenis akun yang Anda gunakan
                untuk melanjutkan ke sistem registrasi ulang kepesertaan.
            </p>

        </div>

        <div class="choice-grid">

            <!-- LOGIN PESERTA -->
            <a href="<?= site_url('login') ?>"
               class="choice-card peserta">

                <div class="choice-icon">👤</div>

                <h2>Peserta</h2>

                <p>
                    Masuk sebagai peserta untuk memeriksa data kepesertaan,
                    mengajukan pembaruan informasi, dan memantau status
                    registrasi ulang.
                </p>

                <span class="choice-button">
                    Login Peserta →
                </span>

            </a>

            <!-- LOGIN PETUGAS -->
            <a href="<?= site_url('login-petugas') ?>"
               class="choice-card petugas">

                <div class="choice-icon">🛡️</div>

                <h2>Petugas</h2>

                <p>
                    Masuk sebagai petugas untuk memeriksa data peserta,
                    memverifikasi pengajuan registrasi ulang,
                    serta memproses permintaan perbaikan data.
                </p>

                <span class="choice-button">
                    Login Petugas →
                </span>

            </a>

        </div>

        <a href="<?= site_url('/') ?>" class="back-link">
            ← Kembali ke Beranda
        </a>

    </div>
</main>

<footer>
    &copy; <?= date('Y') ?> BPJAMSOSTEK —
    Registrasi Ulang Kepesertaan
</footer>

</body>
</html>
