
<?php
helper('url');

$bahasa = session()->get('bahasa') ?? 'id';
?>

<!DOCTYPE html>
<html lang="<?= esc($bahasa) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi | BPJAMSOSTEK</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #eaf5ff, #eaf8f1);
        }

        .container {
            width: 100%;
            max-width: 440px;
        }

        .card {
            background: #fff;
            padding: 38px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 65, 120, .10);
        }

        .brand {
            color: #0878c9;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #07518a;
            font-size: 12px;
            margin-bottom: 30px;
        }

        h2 {
            color: #07518a;
            font-size: 23px;
            margin-bottom: 12px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            margin-bottom: 20px;
        }

        input:focus {
            border-color: #0878c9;
            box-shadow: 0 0 0 3px rgba(8, 120, 201, .12);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #0878c9;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #07518a;
        }

        .message {
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .error {
            background: #feecec;
            color: #b42318;
        }

        .success {
            background: #eaf8ef;
            color: #18794e;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #0878c9;
            text-decoration: none;
            font-size: 13px;
        }

        .back:hover {
            text-decoration: underline;
        }

        .note {
            margin-top: 20px;
            padding: 13px;
            background: #f1f7fc;
            border-radius: 8px;
            color: #526579;
            font-size: 12px;
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            color: #8795a1;
            font-size: 11px;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 28px 23px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="brand">BPJAMSOSTEK</div>
        <div class="subtitle">Sistem Registrasi Ulang Kepesertaan</div>

        <h2>Lupa Kata Sandi?</h2>

        <p class="description">
            Masukkan email yang terdaftar pada akun peserta.
            Kami akan mengirimkan kode OTP untuk membantu
            mengatur ulang kata sandi Anda.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="message error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="message success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('lupa-password') ?>" method="post">

            <?= csrf_field() ?>

            <label for="email">Email Terdaftar</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email akun Anda"
                value="<?= esc(old('email') ?? '') ?>"
                autocomplete="email"
                required
            >

            <button type="submit">
                Kirim Kode OTP
            </button>

        </form>

        <a href="<?= site_url('login') ?>" class="back">
            ← Kembali ke halaman login
        </a>

        <div class="note">
            Kode OTP berlaku selama 5 menit dan hanya dapat
            digunakan satu kali. Jangan membagikan kode OTP
            kepada siapa pun.
        </div>

    </div>

    <div class="footer">
        © <?= date('Y') ?> BPJAMSOSTEK. Seluruh hak dilindungi.
    </div>

</div>

</body>
</html>
