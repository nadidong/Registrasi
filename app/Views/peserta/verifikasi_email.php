
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 15px;
            background: #f3f6fa;
            font-family: Arial, sans-serif;
            color: #263445;
        }
        .container {
            max-width: 480px;
            margin: 55px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
            text-align: center;
        }
        h2 { color: #07518a; }
        p { color: #667085; line-height: 1.6; }
        input {
            width: 100%;
            padding: 15px;
            margin-top: 15px;
            border: 1px solid #ccd5df;
            border-radius: 7px;
            text-align: center;
            font-size: 23px;
            letter-spacing: 9px;
        }
        button {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
            border: 0;
            border-radius: 7px;
            background: #0878c9;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .alert {
            padding: 12px;
            margin: 15px 0;
            border-radius: 7px;
            background: #fff1f0;
            color: #b42318;
            text-align: left;
        }
        .success {
            background: #eaf8ef;
            color: #187a3d;
        }
        .email {
            color: #07518a;
            font-weight: bold;
            overflow-wrap: anywhere;
        }
        a {
            display: block;
            margin-top: 18px;
            color: #0878c9;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Verifikasi Email Baru</h2>

        <p>Kami telah mengirim kode OTP ke alamat:</p>
        <div class="email"><?= esc($emailBaru) ?></div>

        <p>Masukkan kode OTP enam digit yang kamu terima. Kode berlaku selama 5 menit.</p>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('peserta/email/verifikasi') ?>" method="post">
            <?= csrf_field() ?>

            <input type="text"
                   name="otp"
                   placeholder="000000"
                   maxlength="6"
                   inputmode="numeric"
                   pattern="[0-9]{6}"
                   autocomplete="one-time-code"
                   required>

            <button type="submit">Verifikasi dan Ubah Email</button>
        </form>

        <a href="<?= site_url('peserta/ubah-email') ?>">Kembali</a>
    </div>
</body>
</html>
