<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP Pendaftaran | BPJAMSOSTEK</title>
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
            background: #fff;
            padding: 38px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(0, 65, 120, .10);
        }

        .brand {
            color: #0878c9;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 25px;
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
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 22px;
            letter-spacing: 9px;
            text-align: center;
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

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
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

        .note {
            margin-top: 20px;
            padding: 13px;
            background: #f1f7fc;
            border-radius: 8px;
            color: #526579;
            font-size: 12px;
            line-height: 1.6;
        }

        .timer {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            color: #0878c9;
            font-size: 14px;
            font-weight: bold;
        }

        .timer.expired {
            color: #c62828;
        }

        .timer-value {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .resend-form {
            margin-top: 15px;
        }

        .resend-button {
            background: #27a65b;
        }

        .resend-button:hover {
            background: #188447;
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
    </style>
</head>

<body>
    <div class="container">

        <div class="brand">BPJAMSOSTEK</div>

        <h2>Verifikasi OTP Pendaftaran</h2>

        <p class="description">
            Masukkan kode OTP 6 digit yang telah dikirim ke email Anda
            untuk menyelesaikan proses pendaftaran akun.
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

        <form action="<?= site_url('verifikasi-otp') ?>" method="post" id="otpForm">
            <?= csrf_field() ?>

            <label for="otp">Kode OTP</label>

            <input
                type="text"
                id="otp"
                name="otp"
                placeholder="000000"
                maxlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                autocomplete="one-time-code"
                required
            >

            <button type="submit" id="submitButton">
                Verifikasi Pendaftaran
            </button>
        </form>

        <div class="note">
            <strong>Informasi keamanan</strong><br>
            Kode OTP pendaftaran berlaku selama 1 menit dan hanya dapat
            digunakan satu kali.

            <div class="timer" id="timer">
                <span id="timerLabel">Sisa waktu OTP:</span>
                <span class="timer-value" id="countdown">01:00</span>
            </div>

            <form
                action="<?= site_url('kirim-ulang-otp') ?>"
                method="post"
                class="resend-form"
                id="resendForm"
            >
                <?= csrf_field() ?>

                <button
                    type="submit"
                    class="resend-button"
                    id="resendButton"
                    disabled
                >
                    Kirim Ulang OTP
                </button>
            </form>
        </div>

        <a href="<?= site_url('daftar-akun') ?>" class="back">
            Kembali ke Pendaftaran
        </a>

    </div>

<script>
    const countdownElement = document.getElementById('countdown');
    const timerElement = document.getElementById('timer');
    const timerLabel = document.getElementById('timerLabel');
    const otpInput = document.getElementById('otp');
    const submitButton = document.getElementById('submitButton');
    const resendButton = document.getElementById('resendButton');
    const resendForm = document.getElementById('resendForm');

    let sisaWaktu = <?= (int) ($sisaWaktuOtp ?? 0) ?>;

    function tampilkanWaktu() {
        const menit = Math.floor(sisaWaktu / 60);
        const detik = sisaWaktu % 60;

        countdownElement.textContent =
            String(menit).padStart(2, '0') + ':' +
            String(detik).padStart(2, '0');
    }

    function otpKedaluwarsa() {
        sisaWaktu = 0;

        countdownElement.textContent = '00:00';
        timerLabel.textContent = 'OTP telah kedaluwarsa.';
        timerElement.classList.add('expired');

        otpInput.disabled = true;
        submitButton.disabled = true;

        // Tombol kirim ulang aktif setelah OTP kedaluwarsa
        resendButton.disabled = false;
    }

    tampilkanWaktu();

    if (sisaWaktu <= 0) {
        otpKedaluwarsa();
    } else {
        resendButton.disabled = true;

        const waktuMulai = Date.now();
        const waktuAwal = sisaWaktu;

        const hitungMundur = setInterval(function () {
            sisaWaktu = Math.max(
                0,
                waktuAwal - Math.floor((Date.now() - waktuMulai) / 1000)
            );

            tampilkanWaktu();

            if (sisaWaktu <= 0) {
                clearInterval(hitungMundur);
                otpKedaluwarsa();
            }
        }, 250);
    }

    // Mencegah pengiriman formulir kirim ulang berkali-kali
    resendForm.addEventListener('submit', function () {
        resendButton.disabled = true;
        resendButton.textContent = 'Mengirim OTP...';
    });

    // Hanya menerima angka pada kolom OTP
    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
</script>

</body>
</html>
