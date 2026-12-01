
<?php
helper('url');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email | BPJAMSOSTEK</title>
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
            padding: 25px;
            background: linear-gradient(135deg, #eaf5ff, #effaf4);
        }

        .container {
            width: 100%;
            max-width: 440px;
        }

        .card {
            background: white;
            padding: 38px 35px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 70, 120, .10);
        }

        .brand {
            text-align: center;
            color: #0878c9;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #07518a;
            font-size: 13px;
            margin-bottom: 30px;
        }

        h2 {
            color: #173b59;
            text-align: center;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .description {
            text-align: center;
            color: #687887;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .message {
            padding: 12px 14px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
            line-height: 1.5;
        }

        .error {
            background: #fff0f0;
            color: #c62828;
            border: 1px solid #f5c6c6;
        }

        .success {
            background: #eaf8ef;
            color: #218044;
            border: 1px solid #c5e8d0;
        }

        label {
            display: block;
            color: #34495e;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ccd8e2;
            border-radius: 8px;
            font-size: 23px;
            letter-spacing: 9px;
            text-align: center;
            outline: none;
            margin-bottom: 12px;
        }

        input:focus {
            border-color: #0878c9;
            box-shadow: 0 0 0 3px rgba(8, 120, 201, .10);
        }

        .info {
            text-align: center;
            color: #788795;
            font-size: 12px;
            margin-bottom: 22px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #0878c9;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #07518a;
        }

        .secondary {
            margin-top: 12px;
            background: #eaf5ff;
            color: #0878c9;
            border: 1px solid #c9e3f7;
        }

        .secondary:hover {
            background: #dceeff;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #0878c9;
            text-decoration: none;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            color: #8795a1;
            font-size: 11px;
            margin-top: 22px;
        }

        @media (max-width: 480px) {
            .card {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <div class="brand">BPJAMSOSTEK</div>
        <div class="subtitle">Sistem Registrasi Ulang Kepesertaan</div>

        <h2>Verifikasi Email Baru</h2>

        <p class="description">
            Pengajuan registrasi ulang sudah tersimpan.
            Masukkan kode OTP yang dikirim ke email baru untuk
            mengonfirmasi perubahan alamat email akun.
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

        <form
            action="<?= site_url('peserta/registrasi-ulang/verifikasi-email') ?>"
            method="post"
        >
            <?= csrf_field() ?>

            <label for="otp">Kode OTP</label>

            <input
                type="text"
                id="otp"
                name="otp"
                placeholder="000000"
                maxlength="6"
                minlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                autocomplete="one-time-code"
                required
                autofocus
            >

            <div class="info">
                Kode berlaku 5 menit. Maksimal 5 kali percobaan.
            </div>

            <button type="submit">Verifikasi Email</button>
        </form>

        <form
            action="<?= site_url('peserta/registrasi-ulang/kirim-ulang-otp') ?>"
            method="post"
        >
            <?= csrf_field() ?>
            <button type="submit" class="secondary">
                Kirim Ulang OTP
            </button>
        </form>

        <a
            href="<?= site_url('peserta/status-verifikasi') ?>"
            class="back"
        >
            ← Kembali ke Status Pengajuan
        </a>

    </div>

    <div class="footer">
        © <?= date('Y') ?> BPJAMSOSTEK. Seluruh hak dilindungi.
    </div>
</div>

<script>
    const otpInput = document.getElementById('otp');

    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
</script>

</body>
</html>
