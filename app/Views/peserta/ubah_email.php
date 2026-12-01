
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Email | BPJAMSOSTEK</title>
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
            max-width: 520px;
            margin: 45px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
        }
        h2 { color: #07518a; margin-top: 0; }
        p { color: #667085; line-height: 1.6; }
        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccd5df;
            border-radius: 7px;
            font-size: 15px;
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
        .back {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #0878c9;
            text-decoration: none;
        }
        .alert {
            padding: 12px;
            margin: 15px 0;
            border-radius: 7px;
            background: #fff1f0;
            color: #b42318;
        }
        .info {
            padding: 13px;
            background: #eef7ff;
            border-radius: 7px;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Ubah Email</h2>
        <p>Masukkan alamat email baru yang ingin digunakan untuk akun BPJAMSOSTEK.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('peserta/email/kirim-otp') ?>" method="post">
            <?= csrf_field() ?>

            <label>Email Saat Ini</label>
            <input type="email"
                   value="<?= esc($emailSekarang) ?>"
                   readonly>

            <label>Email Baru</label>
            <input type="email"
                   name="email_baru"
                   placeholder="Masukkan email baru"
                   value="<?= old('email_baru') ?>"
                   maxlength="100"
                   required>

            <div class="info" style="margin-top:15px;">
                Kode OTP akan dikirim ke email baru. Email akunmu tidak akan berubah sebelum kode OTP berhasil diverifikasi.
            </div>

            <button type="submit">Kirim Kode OTP</button>
        </form>

        <a class="back" href="<?= site_url('peserta/data-kepesertaan') ?>">
            Kembali ke Data Kepesertaan
        </a>
    </div>
</body>
</html>
