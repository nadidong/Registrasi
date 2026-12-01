
<?php
helper('url');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Pengelola | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f2f7fb;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 850px;
        }

        .heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .brand {
            color: #07518a;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #687787;
            font-size: 13px;
            margin-bottom: 28px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .choice-card {
            display: block;
            background: white;
            border-radius: 14px;
            padding: 35px 28px;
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

        .petugas .choice-icon {
            background: #e2f3ff;
        }

        .admin .choice-icon {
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
            min-height: 65px;
            margin-bottom: 22px;
        }

        .choice-button {
            display: block;
            padding: 13px;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .petugas .choice-button {
            background: #0877bd;
        }

        .petugas:hover .choice-button {
            background: #05649f;
        }

        .admin .choice-button {
            background: #27a65b;
        }

        .admin:hover .choice-button {
            background: #208449;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #0877bd;
            font-size: 14px;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            background: #075b91;
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .choice-grid {
                grid-template-columns: 1fr;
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
        }
    </style>
</head>

<body>

<main>
    <div class="container">

        <div class="heading">
            <div class="brand">BPJAMSOSTEK</div>
            <div class="subtitle">BPJS Ketenagakerjaan</div>

            <h1>Login Pengelola</h1>

            <p>
                Silakan pilih jenis akun yang Anda gunakan
                untuk melanjutkan ke halaman login.
            </p>
        </div>

        <div class="choice-grid">

            <a href="<?= site_url('login-petugas') ?>"
               class="choice-card petugas">

                <div class="choice-icon">👥</div>

                <h2>Petugas</h2>

                <p>
                    Masuk sebagai petugas untuk mengelola,
                    memeriksa, dan memverifikasi pengajuan
                    registrasi ulang kepesertaan.
                </p>

                <span class="choice-button">
                    Masuk sebagai Petugas →
                </span>

            </a>

            <a href="<?= site_url('login-admin') ?>"
               class="choice-card admin">

                <div class="choice-icon">🛡️</div>

                <h2>Administrator</h2>

                <p>
                    Masuk sebagai administrator untuk
                    mengelola akun petugas dan memantau
                    keseluruhan sistem registrasi ulang.
                </p>

                <span class="choice-button">
                    Masuk sebagai Admin →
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
