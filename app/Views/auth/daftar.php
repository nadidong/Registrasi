
<?php
$bahasa = session()->get('bahasa') ?? 'id';
$bahasaInggris = $bahasa === 'en';

helper('url');
include_once APPPATH . 'Views/layout/bahasa.php';
?>

<!DOCTYPE html>
<html lang="<?= $bahasaInggris ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $bahasaInggris ? 'Create Account' : 'Daftar Akun' ?> | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">
    <script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }

        body {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:70px 20px 25px;
            background:linear-gradient(135deg,#eaf6ff,#f5fff8);
            color:#243447;
        }

        .register-card {
            width:100%;
            max-width:480px;
            padding:35px;
            background:white;
            border-radius:20px;
            box-shadow:0 12px 35px rgba(7,81,138,.12);
            margin:auto;
        }

        .brand {
            display:flex;
            flex-direction:column;
            align-items:center;
            text-align:center;
            margin-bottom:28px;
        }

        .brand-logo {
            width:145px;
            height:65px;
            object-fit:contain;
            margin-bottom:8px;
        }

        .brand-text h2 { color:#07518a; font-size:20px; font-weight:bold; }
        .brand-text p { color:#687787; font-size:12px; margin-top:5px; }

        h1 { color:#07518a; font-size:27px; margin-bottom:10px; }

        .description {
            color:#64748b;
            font-size:14px;
            line-height:1.7;
            margin-bottom:25px;
        }

        .message {
            padding:12px 14px;
            margin-bottom:18px;
            border-radius:8px;
            font-size:13px;
            line-height:1.6;
        }

        .error { color:#b42318; background:#fff0f0; border:1px solid #ffd5d5; }
        .success { color:#18723b; background:#eaf8ef; border:1px solid #c7ebd2; }
        .error ul { padding-left:20px; }

        .form-group { margin-bottom:18px; }

        label {
            display:block;
            margin-bottom:8px;
            color:#334155;
            font-size:14px;
            font-weight:bold;
        }

        input:not([type="file"]) {
            width:100%;
            padding:13px;
            border:1px solid #cbd5e1;
            border-radius:10px;
            outline:none;
            font-size:14px;
            color:#243447;
            background:white;
        }

        input:focus {
            border-color:#0878c9;
            box-shadow:0 0 0 3px rgba(8,120,201,.1);
        }

        input::placeholder { color:#9aa8b5; }

        .password-wrapper { position:relative; }
        .password-wrapper input { padding-right:50px; }

        .toggle-password {
            position:absolute;
            right:10px;
            top:50%;
            transform:translateY(-50%);
            border:none;
            background:transparent;
            font-size:19px;
            cursor:pointer;
            padding:4px;
        }

        .hint {
            display:block;
            margin-top:6px;
            color:#7b8b99;
            font-size:12px;
            line-height:1.5;
        }

        /* INDIKATOR KEKUATAN KATA SANDI */
        .password-strength {
            margin-top:12px;
            padding:12px;
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:10px;
        }

        .strength-label {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:8px;
            margin-bottom:9px;
            font-size:12px;
        }

        .strength-label span:first-child {
            color:#64748b;
            font-weight:normal;
        }

        #strengthText {
            font-weight:bold;
            color:#94a3b8;
        }

        .strength-bar {
            display:flex;
            gap:5px;
            height:7px;
            margin-bottom:13px;
        }

        .strength-segment {
            flex:1;
            background:#e2e8f0;
            border-radius:10px;
            transition:background .2s;
        }

        .strength-segment.weak { background:#dc2626; }
        .strength-segment.medium { background:#e5a33b; }
        .strength-segment.strong { background:#16a34a; }

        .password-criteria {
            display:grid;
            gap:8px;
        }

        .password-criteria div {
            display:flex;
            align-items:center;
            gap:8px;
            color:#94a3b8;
            font-size:12px;
            font-weight:normal;
        }

        .password-criteria div.valid { color:#16803d; }

        .criteria-icon {
            width:15px;
            font-weight:bold;
            text-align:center;
        }

        .password-match {
            display:block;
            margin-top:7px;
            font-size:12px;
            font-weight:bold;
        }

        .password-match.valid { color:#16803d; }
        .password-match.invalid { color:#b42318; }

        .biometric-box {
            padding:16px;
            border:1px dashed #9bbbd2;
            border-radius:12px;
            background:#f7fbff;
        }

        .camera-preview {
            display:none;
            width:100%;
            margin-top:14px;
            background:#102a43;
            border-radius:12px;
            overflow:hidden;
            position:relative;
        }

        .camera-preview video {
            display:block;
            width:100%;
            max-height:320px;
            object-fit:cover;
            transform:scaleX(-1);
        }

        .camera-guide {
            position:absolute;
            inset:0;
            display:flex;
            align-items:center;
            justify-content:center;
            pointer-events:none;
        }

        .face-guide {
            width:58%;
            height:78%;
            border:2px dashed rgba(255,255,255,.85);
            border-radius:50%;
        }

        .captured-preview {
            display:none;
            width:100%;
            margin-top:14px;
            border-radius:12px;
            overflow:hidden;
            background:#eaf6ff;
        }

        .captured-preview img {
            display:block;
            width:100%;
            max-height:320px;
            object-fit:contain;
        }

        .camera-buttons {
            display:flex;
            gap:8px;
            flex-wrap:wrap;
            margin-top:12px;
        }

        .camera-button {
            flex:1;
            min-width:120px;
            padding:11px;
            border:none;
            border-radius:9px;
            font-size:13px;
            font-weight:bold;
            cursor:pointer;
        }

        .btn-camera { color:white; background:#0878c9; }
        .btn-stop { color:white; background:#b42318; }

        .btn-camera:disabled,.btn-stop:disabled {
            opacity:.6;
            cursor:not-allowed;
        }

        .camera-status {
            margin-top:10px;
            font-size:12px;
            line-height:1.6;
            color:#475569;
        }

        .camera-status.success-text { color:#18723b; }
        .camera-status.error-text { color:#b42318; }
        .camera-status.warning-text { color:#9a6700; }

        .scan-steps {
            display:none;
            margin-top:13px;
            padding:12px;
            border-radius:9px;
            background:#eef7ff;
        }

        .scan-steps strong {
            display:block;
            margin-bottom:9px;
            font-size:13px;
            color:#07518a;
        }

        .scan-step {
            display:flex;
            align-items:center;
            gap:8px;
            padding:6px 0;
            font-size:12px;
            color:#64748b;
        }

        .scan-step .step-icon {
            width:20px;
            height:20px;
            border-radius:50%;
            background:#dceaf5;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:11px;
            flex-shrink:0;
        }

        .scan-step.active { color:#0878c9; font-weight:bold; }
        .scan-step.active .step-icon { background:#0878c9; color:white; }
        .scan-step.done { color:#18723b; }
        .scan-step.done .step-icon { background:#27a65b; color:white; }

        .btn-register {
            width:100%;
            padding:13px;
            border:none;
            border-radius:10px;
            background:#0878c9;
            color:white;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
            margin-top:5px;
            transition:background .2s;
        }

        .btn-register:hover { background:#07518a; }
        .btn-register:disabled { opacity:.6; cursor:not-allowed; }

        .otp-info {
            background:#eef7ff;
            border:1px solid #b8dcf7;
            border-left:4px solid #0878c9;
            border-radius:10px;
            padding:14px 15px;
            margin:20px 0 15px;
            color:#07518a;
        }

        .otp-info-title {
            display:flex;
            align-items:center;
            gap:8px;
            margin-bottom:8px;
            font-size:14px;
        }

        .otp-info-title span { font-size:18px; }

        .otp-info p {
            font-size:13px;
            line-height:1.6;
            margin:5px 0;
            color:#475569;
        }

        .links {
            text-align:center;
            color:#64748b;
            font-size:14px;
            line-height:1.8;
            margin-top:22px;
        }

        .links a {
            color:#0878c9;
            text-decoration:none;
            font-weight:bold;
        }

        .links a:hover { text-decoration:underline; }

        .note {
            margin-top:25px;
            padding:12px;
            background:#fff8db;
            border-radius:10px;
            color:#765d00;
            font-size:12px;
            line-height:1.6;
        }

        @media(max-width:480px) {
            .register-card { padding:28px 22px; }
            .brand-logo { width:125px; height:55px; }
            h1 { font-size:24px; }
        }
    </style>
</head>

<body>
<main class="register-card">

    <div class="brand">
        <img
            src="https://www.bpjsketenagakerjaan.go.id/assets/uploads/news/27102023_091008_dorong_universal_coverage,_pemerintah_kaji_skema_pbi_jamsostek.png"
            alt="Logo BPJS Ketenagakerjaan"
            class="brand-logo"
            onerror="this.style.display='none';"
        >
        <div class="brand-text">
            <h2>BPJAMSOSTEK</h2>
            <p>BPJS Ketenagakerjaan</p>
        </div>
    </div>

    <h1><?= $bahasaInggris ? 'Create Account' : 'Daftar Akun Peserta' ?></h1>

    <p class="description">
        <?= $bahasaInggris
            ? 'Create an account to continue the membership re-registration process.'
            : 'Buat akun untuk melanjutkan proses registrasi ulang data kepesertaan BPJS Ketenagakerjaan.' ?>
    </p>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="message error" role="alert"><?= esc($error) ?></div>
    <?php endif; ?>

    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="message success" role="status"><?= esc($success) ?></div>
    <?php endif; ?>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="message error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form id="formDaftar" action="<?= site_url('daftar-akun') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nik">
                <?= $bahasaInggris ? 'National ID Number (NIK)' : 'Nomor Induk Kependudukan (NIK)' ?>
                <span style="color:red">*</span>
            </label>
            <input
                type="text" id="nik" name="nik" maxlength="16" minlength="16"
                inputmode="numeric" pattern="[0-9]{16}"
                onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,16)"
                placeholder="<?= $bahasaInggris ? 'Enter your 16-digit NIK' : 'Masukkan NIK 16 digit' ?>"
                value="<?= esc(old('nik') ?? '') ?>" autocomplete="username" required
            >
        </div>

        <div class="form-group">
            <label for="nama">
                <?= $bahasaInggris ? 'Full Name' : 'Nama Lengkap' ?>
                <span style="color:red">*</span>
            </label>
            <input
                type="text" id="nama" name="nama" maxlength="100"
                placeholder="<?= $bahasaInggris ? 'Enter your full name' : 'Masukkan nama lengkap' ?>"
                value="<?= esc(old('nama') ?? '') ?>" autocomplete="name" required
            >
        </div>

        <div class="form-group">
            <label for="email">
                <?= $bahasaInggris ? 'Email Address' : 'Alamat Email' ?>
                <span style="color:red">*</span>
            </label>
            <input
                type="email" id="email" name="email" maxlength="100"
                placeholder="<?= $bahasaInggris ? 'Enter your active email' : 'Masukkan email aktif' ?>"
                value="<?= esc(old('email') ?? '') ?>" autocomplete="email" required
            >
        </div>

        <div class="form-group">
            <label for="no_hp">
                <?= $bahasaInggris ? 'Phone Number' : 'Nomor HP' ?>
                <span style="color:red">*</span>
            </label>
            <input
                type="text" id="no_hp" name="no_hp" maxlength="15" minlength="10"
                inputmode="numeric" pattern="[0-9]{10,15}"
                onbeforeinput="if (event.data && /[^0-9]/.test(event.data)) event.preventDefault()"
                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,15)"
                placeholder="<?= $bahasaInggris ? 'Enter your phone number' : 'Masukkan nomor HP' ?>"
                value="<?= esc(old('no_hp') ?? '') ?>" autocomplete="tel" required
            >
        </div>

        <!-- KATA SANDI -->
        <div class="form-group">
            <label for="password">
                <?= $bahasaInggris ? 'Password' : 'Kata Sandi' ?>
                <span style="color:red">*</span>
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    maxlength="72"
                    placeholder="<?= $bahasaInggris ? 'Create a password' : 'Buat kata sandi' ?>"
                    autocomplete="new-password"
                    required
                >
                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password',this)"
                    aria-label="Tampilkan kata sandi"
                >👁️</button>
            </div>

            <div class="password-strength">
                <div class="strength-label">
                    <span><?= $bahasaInggris ? 'Password strength' : 'Kekuatan kata sandi' ?></span>
                    <span id="strengthText">
                        <?= $bahasaInggris ? 'Not entered' : 'Belum diisi' ?>
                    </span>
                </div>

                <div class="strength-bar">
                    <div class="strength-segment" id="strength1"></div>
                    <div class="strength-segment" id="strength2"></div>
                    <div class="strength-segment" id="strength3"></div>
                    <div class="strength-segment" id="strength4"></div>
                </div>

                <div class="password-criteria">
                    <div id="criteriaLength">
                        <span class="criteria-icon">○</span>
                        <span><?= $bahasaInggris ? 'At least 8 characters' : 'Minimal 8 karakter' ?></span>
                    </div>

                    <div id="criteriaUpper">
                        <span class="criteria-icon">○</span>
                        <span><?= $bahasaInggris ? 'Uppercase and lowercase letters' : 'Huruf besar dan huruf kecil' ?></span>
                    </div>

                    <div id="criteriaNumber">
                        <span class="criteria-icon">○</span>
                        <span><?= $bahasaInggris ? 'Contains a number' : 'Mengandung angka' ?></span>
                    </div>

                    <div id="criteriaSymbol">
                        <span class="criteria-icon">○</span>
                        <span><?= $bahasaInggris ? 'Contains a symbol (e.g. @, #, !)' : 'Mengandung simbol (contoh: @, #, !)' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KONFIRMASI KATA SANDI -->
        <div class="form-group">
            <label for="konfirmasi_password">
                <?= $bahasaInggris ? 'Confirm Password' : 'Konfirmasi Kata Sandi' ?>
                <span style="color:red">*</span>
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="konfirmasi_password"
                    name="konfirmasi_password"
                    minlength="8"
                    maxlength="72"
                    placeholder="<?= $bahasaInggris ? 'Re-enter your password' : 'Masukkan ulang kata sandi' ?>"
                    autocomplete="new-password"
                    required
                >
                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('konfirmasi_password',this)"
                    aria-label="Tampilkan kata sandi"
                >👁️</button>
            </div>

            <small id="passwordMatch" class="password-match"></small>
        </div>

        <!-- VERIFIKASI WAJAH -->
        <div class="form-group">
            <label>
                <?= $bahasaInggris ? 'Live Face Verification' : 'Verifikasi Wajah Langsung' ?>
                <span style="color:red">*</span>
            </label>

            <div class="biometric-box">
                <p style="font-size:13px;color:#475569;line-height:1.7;">
                    <?= $bahasaInggris
                        ? 'The camera will check your face, glasses and mask before guiding you through several movements.'
                        : 'Kamera akan memeriksa wajah, kacamata, dan masker sebelum memandu beberapa gerakan wajah.' ?>
                </p>

                <div class="camera-preview" id="cameraPreview">
                    <video id="videoWajah" autoplay muted playsinline></video>
                    <div class="camera-guide"><div class="face-guide"></div></div>
                </div>

                <div class="captured-preview" id="capturedPreview">
                    <img id="hasilFoto" alt="Foto referensi wajah peserta">
                </div>

                <div class="camera-buttons">
                    <button type="button" class="camera-button btn-camera" id="btnKamera">
                        <?= $bahasaInggris ? 'Start Face Scan' : 'Mulai Pemindaian Wajah' ?>
                    </button>

                    <button type="button" class="camera-button btn-stop" id="btnUlang" style="display:none;">
                        <?= $bahasaInggris ? 'Repeat Scan' : 'Ulangi Pemindaian' ?>
                    </button>
                </div>

                <div class="camera-status" id="statusKamera" aria-live="polite">
                    <?= $bahasaInggris ? 'Face scan has not started.' : 'Pemindaian wajah belum dimulai.' ?>
                </div>

                <div class="scan-steps" id="scanSteps">
                    <strong><?= $bahasaInggris ? 'Face verification steps' : 'Tahapan verifikasi wajah' ?></strong>

                    <div class="scan-step" id="stepLeft">
                        <span class="step-icon">1</span>
                        <span><?= $bahasaInggris ? 'Face the camera' : 'Hadap kamera terlebih dahulu' ?></span>
                    </div>

                    <div class="scan-step" id="stepRight">
                        <span class="step-icon">2</span>
                        <span><?= $bahasaInggris ? 'Turn your head to the left' : 'Tolehkan kepala ke kiri' ?></span>
                    </div>

                    <div class="scan-step" id="stepFront">
                        <span class="step-icon">3</span>
                        <span><?= $bahasaInggris ? 'Turn your head to the right' : 'Tolehkan kepala ke kanan' ?></span>
                    </div>

                    <div class="scan-step" id="stepFinish">
                        <span class="step-icon">4</span>
                        <span><?= $bahasaInggris ? 'Face the camera again' : 'Kembali menghadap kamera' ?></span>
                    </div>
                </div>

                <input type="file" id="foto_wajah" name="foto_wajah" accept="image/jpeg,image/png" hidden>
                <input type="hidden" id="face_descriptor" name="face_descriptor" value="">

                <small class="hint">
                    <?= $bahasaInggris
                        ? 'Remove glasses and masks before scanning. Use sufficient lighting and make sure only one person is visible. Maximum photo size 5 MB.'
                        : 'Lepaskan kacamata dan masker sebelum pemindaian. Gunakan pencahayaan cukup dan pastikan hanya satu orang terlihat. Ukuran foto maksimal 5 MB.' ?>
                </small>
            </div>
        </div>

        <div class="otp-info">
            <div class="otp-info-title">
                <span>✉️</span>
                <strong><?= $bahasaInggris ? 'Email Verification Information' : 'Informasi Verifikasi Email' ?></strong>
            </div>

            <p>
                <?= $bahasaInggris
                    ? 'An OTP code will be sent to your registered email after you click Create Account.'
                    : 'Kode OTP akan dikirimkan ke alamat email yang kamu daftarkan setelah menekan tombol Buat Akun.' ?>
            </p>

            <p>
                <?= $bahasaInggris
                    ? 'Make sure your email is active and accessible. The OTP code is valid for 1 minute.'
                    : 'Pastikan email aktif dan dapat diakses. Kode OTP berlaku selama 1 menit.' ?>
            </p>
        </div>

        <button type="submit" class="btn-register" id="btnDaftar">
            <?= $bahasaInggris ? 'Create Account' : 'Buat Akun' ?>
        </button>
    </form>

    <div class="links">
        <?= $bahasaInggris ? 'Already have an account?' : 'Sudah punya akun?' ?>
        <a href="<?= site_url('login') ?>"><?= $bahasaInggris ? 'Sign in' : 'Masuk' ?></a>
        <br>
        <a href="<?= site_url('/') ?>">← <?= $bahasaInggris ? 'Back to Home' : 'Kembali ke Beranda' ?></a>
    </div>

    <div class="note">
        🔒 <?= $bahasaInggris
            ? 'Keep your password private to protect your account.'
            : 'Jaga kerahasiaan kata sandimu untuk melindungi akun.' ?>
    </div>
</main>

<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        button.textContent = isHidden ? '🙈' : '👁️';

        button.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    }

    const bahasaInggris = <?= $bahasaInggris ? 'true' : 'false' ?>;

    // ==========================================
    // PEMERIKSAAN KEKUATAN KATA SANDI
    // ==========================================

    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('konfirmasi_password');
    const strengthText = document.getElementById('strengthText');
    const passwordMatch = document.getElementById('passwordMatch');

    let passwordStrength = 0;

    function periksaKekuatanPassword() {
        const password = passwordInput.value;

        const kriteria = {
            length: password.length >= 8,
            upper: /[A-Z]/.test(password) && /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            symbol: /[^A-Za-z0-9]/.test(password)
        };

        const daftarKriteria = [
            ['criteriaLength', kriteria.length],
            ['criteriaUpper', kriteria.upper],
            ['criteriaNumber', kriteria.number],
            ['criteriaSymbol', kriteria.symbol]
        ];

        daftarKriteria.forEach(([id, valid]) => {
            const elemen = document.getElementById(id);

            elemen.classList.toggle('valid', valid);

            elemen.querySelector('.criteria-icon').textContent =
                valid ? '✓' : '○';
        });

        const jumlahValid = Object.values(kriteria).filter(Boolean).length;

        const segmen = [
            document.getElementById('strength1'),
            document.getElementById('strength2'),
            document.getElementById('strength3'),
            document.getElementById('strength4')
        ];

        segmen.forEach(elemen => {
            elemen.className = 'strength-segment';
        });

        if (password.length === 0) {
            passwordStrength = 0;
            strengthText.textContent = bahasaInggris ? 'Not entered' : 'Belum diisi';
            strengthText.style.color = '#94a3b8';
            return;
        }

        let tingkat;
        let warna;
        let jumlahSegmen;

        if (!kriteria.length || jumlahValid <= 1) {
            tingkat = bahasaInggris ? 'Weak' : 'Lemah';
            warna = '#dc2626';
            jumlahSegmen = 1;
            passwordStrength = 1;

        } else if (jumlahValid <= 3) {
            tingkat = bahasaInggris ? 'Medium' : 'Sedang';
            warna = '#d18b19';
            jumlahSegmen = 3;
            passwordStrength = 2;

        } else {
            tingkat = bahasaInggris ? 'Strong' : 'Kuat';
            warna = '#16a34a';
            jumlahSegmen = 4;
            passwordStrength = 3;
        }

        strengthText.textContent = tingkat;
        strengthText.style.color = warna;

        for (let i = 0; i < jumlahSegmen; i++) {
            segmen[i].classList.add(
                passwordStrength === 1 ? 'weak' :
                passwordStrength === 2 ? 'medium' : 'strong'
            );
        }
    }

    function periksaKonfirmasiPassword() {
        const password = passwordInput.value;
        const konfirmasi = confirmPasswordInput.value;

        if (!konfirmasi) {
            passwordMatch.textContent = '';
            passwordMatch.className = 'password-match';
            return true;
        }

        if (password === konfirmasi) {
            passwordMatch.textContent = bahasaInggris
                ? '✓ Passwords match'
                : '✓ Kata sandi cocok';

            passwordMatch.className = 'password-match valid';
            return true;
        }

        passwordMatch.textContent = bahasaInggris
            ? '✕ Passwords do not match'
            : '✕ Kata sandi tidak cocok';

        passwordMatch.className = 'password-match invalid';
        return false;
    }

    passwordInput.addEventListener('input', function() {
        periksaKekuatanPassword();
        periksaKonfirmasiPassword();
    });

    confirmPasswordInput.addEventListener('input', periksaKonfirmasiPassword);

    // ==========================================
    // ELEMEN VERIFIKASI WAJAH
    // ==========================================

    const video = document.getElementById('videoWajah');
    const cameraPreview = document.getElementById('cameraPreview');
    const capturedPreview = document.getElementById('capturedPreview');
    const hasilFoto = document.getElementById('hasilFoto');
    const inputFoto = document.getElementById('foto_wajah');
    const inputDescriptor = document.getElementById('face_descriptor');
    const btnKamera = document.getElementById('btnKamera');
    const btnUlang = document.getElementById('btnUlang');
    const btnDaftar = document.getElementById('btnDaftar');
    const statusKamera = document.getElementById('statusKamera');
    const scanSteps = document.getElementById('scanSteps');
    const formDaftar = document.getElementById('formDaftar');

    let streamKamera = null;
    let pemindaianAktif = false;
    let pemindaianBerhasil = false;
    let sedangMemproses = false;
    let modelsLoaded = false;
    let modelPromise = null;
    let timerPemindaian = null;

    let baselineNose = null;
    let currentStep = 0;
    let jumlahGerakan = 0;
    let jumlahKembaliDepan = 0;
    let jumlahWajahAwal = 0;

    // FrameFind: deteksi kacamata dan masker
    let glassesDetector = null;
    let maskDetector = null;
    let frameFindPromise = null;
    let frameFindLoaded = false;
    let canvasFrameFind = null;

    let penghalangAman = false;
    let pemeriksaanPenghalangBerjalan = false;
    let waktuPemeriksaanPenghalang = 0;

    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api/model';
    const langkah = ['stepLeft', 'stepRight', 'stepFront', 'stepFinish'];

    function teks(id) {
        const daftar = {
            memuat: bahasaInggris ? 'Loading face recognition system...' : 'Memuat sistem pengenalan wajah...',
            kameraAktif: bahasaInggris ? 'Camera is active. Checking your face...' : 'Kamera aktif. Sedang memeriksa wajah...',
            tidakAdaWajah: bahasaInggris ? 'Face not detected. Move your face into the center.' : 'Wajah belum terdeteksi. Posisikan wajah di tengah kamera.',
            banyakWajah: bahasaInggris ? 'More than one face detected. Only one person may be visible.' : 'Terdeteksi lebih dari satu wajah. Hanya boleh ada satu orang di kamera.',
            depan: bahasaInggris ? 'Face the camera directly and hold your position.' : 'Hadapkan wajah lurus ke kamera dan tahan posisi.',
            kiri: bahasaInggris ? 'Now turn your head to the left.' : 'Sekarang tolehkan kepala ke kiri.',
            kanan: bahasaInggris ? 'Good. Now turn your head to the right.' : 'Bagus. Sekarang tolehkan kepala ke kanan.',
            kembali: bahasaInggris ? 'Face the camera again and hold your position.' : 'Kembali menghadap kamera dan tahan posisi.',
            berhasil: bahasaInggris ? 'Face scan completed. Your reference photo has been prepared.' : 'Pemindaian wajah berhasil. Foto referensi dan data wajah sudah disiapkan.',
            penghalang: bahasaInggris
                ? 'Glasses or a face mask detected. Remove them before continuing.'
                : 'Kacamata atau masker terdeteksi. Lepaskan terlebih dahulu sebelum melanjutkan.',
            periksa: bahasaInggris
                ? 'Checking face visibility. Please look at the camera.'
                : 'Sedang memeriksa kejelasan wajah. Silakan hadap kamera.',
            tidakJelas: bahasaInggris
                ? 'Your face could not be checked clearly. Adjust your position and lighting.'
                : 'Wajah belum dapat diperiksa dengan jelas. Atur posisi dan pencahayaan.'
        };

        return daftar[id] || '';
    }

    function tampilkanStatus(pesanStatus, jenis = '') {
        statusKamera.textContent = pesanStatus;
        statusKamera.className = 'camera-status ' + jenis;
    }

    function aturLangkah(index) {
        langkah.forEach((id, i) => {
            const elemen = document.getElementById(id);
            elemen.classList.remove('active', 'done');

            if (i < index) {
                elemen.classList.add('done');
                elemen.querySelector('.step-icon').textContent = '✓';
            } else {
                elemen.querySelector('.step-icon').textContent = i + 1;
            }

            if (i === index) elemen.classList.add('active');
        });
    }

    async function muatModel() {
        if (modelsLoaded) return;

        if (!window.faceapi) {
            throw new Error(bahasaInggris
                ? 'Face recognition library failed to load. Check your internet connection.'
                : 'Pustaka pengenalan wajah gagal dimuat. Periksa koneksi internet.');
        }

        if (!modelPromise) {
            modelPromise = Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
            ]);
        }

        await modelPromise;
        modelsLoaded = true;
    }

    async function muatFrameFind() {
        if (frameFindLoaded) return;
        if (frameFindPromise) return frameFindPromise;

        frameFindPromise = (async () => {
            const modul = await import('https://esm.sh/@framefind/core?bundle');

            if (!modul.GlassesDetector || !modul.MaskDetector) {
                throw new Error('FrameFind detector tidak ditemukan.');
            }

            glassesDetector = new modul.GlassesDetector({
                threshold: 0.5,
                smoothingWindow: 5
            });

            maskDetector = new modul.MaskDetector({
                threshold: 0.5,
                smoothingWindow: 5
            });

            await Promise.all([
                glassesDetector.load(),
                maskDetector.load()
            ]);

            canvasFrameFind = document.createElement('canvas');
            frameFindLoaded = true;
        })();

        try {
            await frameFindPromise;
        } catch (error) {
            frameFindPromise = null;
            glassesDetector?.dispose();
            maskDetector?.dispose();
            glassesDetector = null;
            maskDetector = null;
            throw error;
        }
    }

    async function periksaPenghalangWajah() {
        if (!frameFindLoaded || !video.videoWidth || !video.videoHeight) {
            return { aman: false, alasan: 'belum siap' };
        }

        const [hasilKacamata, hasilMasker] = await Promise.all([
            glassesDetector.detectFromVideoFrame(video, canvasFrameFind),
            maskDetector.detectFromVideoFrame(video, canvasFrameFind)
        ]);

        if (!hasilKacamata.faceDetected || !hasilMasker.faceDetected) {
            return { aman: false, alasan: 'tidak jelas' };
        }

        const memakaiKacamata =
            hasilKacamata.glasses === true &&
            hasilKacamata.probability >= 0.5;

        const memakaiMasker =
            hasilMasker.label === 'with_mask' ||
            hasilMasker.label === 'incorrect_mask' ||
            hasilMasker.mask === true;

        if (memakaiKacamata || memakaiMasker) {
            return { aman: false, alasan: 'penghalang' };
        }

        return { aman: true, alasan: '' };
    }

    async function aktifkanKamera() {
        hentikanKamera();

        pemindaianBerhasil = false;
        pemindaianAktif = false;
        sedangMemproses = false;

        baselineNose = null;
        currentStep = 0;
        jumlahGerakan = 0;
        jumlahKembaliDepan = 0;
        jumlahWajahAwal = 0;

        penghalangAman = false;
        pemeriksaanPenghalangBerjalan = false;
        waktuPemeriksaanPenghalang = 0;

        inputFoto.value = '';
        inputDescriptor.value = '';

        if (hasilFoto.src && hasilFoto.src.startsWith('blob:')) {
            URL.revokeObjectURL(hasilFoto.src);
        }

        hasilFoto.src = '';
        capturedPreview.style.display = 'none';
        cameraPreview.style.display = 'none';
        scanSteps.style.display = 'none';

        btnKamera.disabled = true;
        btnKamera.textContent = bahasaInggris ? 'Loading...' : 'Memuat sistem...';
        btnUlang.style.display = 'none';

        tampilkanStatus(teks('memuat'));

        try {
            await Promise.all([
                muatModel(),
                muatFrameFind()
            ]);

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                throw new Error(bahasaInggris
                    ? 'Your browser does not support camera access.'
                    : 'Browser tidak mendukung akses kamera.');
            }

            streamKamera = await navigator.mediaDevices.getUserMedia({
                audio: false,
                video: {
                    facingMode: 'user',
                    width: { ideal: 640 },
                    height: { ideal: 480 }
                }
            });

            video.srcObject = streamKamera;

            await new Promise((resolve, reject) => {
                if (video.readyState >= 1) {
                    resolve();
                    return;
                }

                video.onloadedmetadata = resolve;
                video.onerror = reject;
            });

            await video.play();

            cameraPreview.style.display = 'block';
            scanSteps.style.display = 'block';
            btnKamera.style.display = 'none';
            btnUlang.style.display = 'none';

            btnKamera.disabled = false;
            pemindaianAktif = true;
            currentStep = 0;

            aturLangkah(0);
            tampilkanStatus(teks('periksa'), 'warning-text');

            mulaiPemindaian();

        } catch (error) {
            console.error(error);
            hentikanKamera();

            btnKamera.disabled = false;
            btnKamera.textContent = bahasaInggris ? 'Start Face Scan' : 'Mulai Pemindaian Wajah';
            btnKamera.style.display = 'block';

            let pesanError = bahasaInggris
                ? 'Camera or face detection model failed to load. Check your internet connection and camera permission.'
                : 'Kamera atau model deteksi wajah gagal dimuat. Periksa koneksi internet dan izin kamera.';

            if (error.name === 'NotAllowedError') {
                pesanError = bahasaInggris
                    ? 'Camera access was denied. Allow camera access in your browser settings.'
                    : 'Akses kamera ditolak. Izinkan penggunaan kamera melalui pengaturan browser.';
            } else if (error.name === 'NotFoundError') {
                pesanError = bahasaInggris
                    ? 'No camera was found on this device.'
                    : 'Kamera tidak ditemukan pada perangkat ini.';
            } else if (error.message) {
                pesanError = error.message;
            }

            tampilkanStatus(pesanError, 'error-text');
        }
    }

    function hentikanKamera() {
        pemindaianAktif = false;

        if (timerPemindaian) {
            clearTimeout(timerPemindaian);
            timerPemindaian = null;
        }

        if (streamKamera) {
            streamKamera.getTracks().forEach(track => track.stop());
            streamKamera = null;
        }

        video.srcObject = null;
    }

    function hitungPosisiHidung(landmarks) {
        const points = landmarks.positions;
        const mataKiri = points.slice(36, 42);
        const mataKanan = points.slice(42, 48);
        const hidung = points[30];

        const rataRataX = array =>
            array.reduce((total, point) => total + point.x, 0) / array.length;

        const kiri = rataRataX(mataKiri);
        const kanan = rataRataX(mataKanan);
        const tengah = (kiri + kanan) / 2;
        const lebarMata = Math.abs(kanan - kiri);

        if (!lebarMata) return 0;

        return (hidung.x - tengah) / lebarMata;
    }

    // Gerakan wajah: depan -> kiri -> kanan -> depan.
    // Tidak ada kewajiban berkedip.
    function perbaruiLangkah(detection) {
        const posisiHidung = hitungPosisiHidung(detection.landmarks);

        if (currentStep === 0) {
            jumlahWajahAwal++;
            tampilkanStatus(teks('depan'));

            if (jumlahWajahAwal >= 3) {
                baselineNose = posisiHidung;
                currentStep = 1;
                jumlahGerakan = 0;
                aturLangkah(currentStep);
                tampilkanStatus(teks('kiri'));
            }

        } else if (currentStep === 1) {
            tampilkanStatus(teks('kiri'));
            const perubahan = posisiHidung - baselineNose;

            if (perubahan >= 0.14) {
                jumlahGerakan++;

                if (jumlahGerakan >= 2) {
                    jumlahGerakan = 0;
                    currentStep = 2;
                    aturLangkah(currentStep);
                    tampilkanStatus(teks('kanan'));
                }
            } else {
                jumlahGerakan = 0;
            }

        } else if (currentStep === 2) {
            tampilkanStatus(teks('kanan'));
            const perubahan = posisiHidung - baselineNose;

            if (perubahan <= -0.14) {
                jumlahGerakan++;

                if (jumlahGerakan >= 2) {
                    jumlahGerakan = 0;
                    currentStep = 3;
                    aturLangkah(currentStep);
                    tampilkanStatus(teks('kembali'));
                }
            } else {
                jumlahGerakan = 0;
            }

        } else if (currentStep === 3) {
            tampilkanStatus(teks('kembali'));

            if (Math.abs(posisiHidung - baselineNose) <= 0.10) {
                jumlahKembaliDepan++;

                if (jumlahKembaliDepan >= 3) {
                    selesaikanPemindaian();
                }
            } else {
                jumlahKembaliDepan = 0;
            }
        }
    }

    async function mulaiPemindaian() {
        if (!pemindaianAktif || sedangMemproses) return;

        sedangMemproses = true;

        try {
            if (video.readyState < 2 || !video.videoWidth) return;

            const sekarang = Date.now();

            if (
                !pemeriksaanPenghalangBerjalan &&
                sekarang - waktuPemeriksaanPenghalang >= 700
            ) {
                pemeriksaanPenghalangBerjalan = true;
                waktuPemeriksaanPenghalang = sekarang;

                try {
                    const hasilPenghalang = await periksaPenghalangWajah();
                    penghalangAman = hasilPenghalang.aman;

                    if (!penghalangAman) {
                        jumlahGerakan = 0;
                        jumlahKembaliDepan = 0;

                        tampilkanStatus(
                            hasilPenghalang.alasan === 'penghalang'
                                ? teks('penghalang')
                                : teks('tidakJelas'),
                            'warning-text'
                        );
                    }
                } finally {
                    pemeriksaanPenghalangBerjalan = false;
                }
            }

            if (!penghalangAman) return;

            const detections = await faceapi
                .detectAllFaces(
                    video,
                    new faceapi.TinyFaceDetectorOptions({
                        inputSize: 416,
                        scoreThreshold: 0.25
                    })
                )
                .withFaceLandmarks();

            if (!pemindaianAktif) return;

            if (detections.length === 0) {
                penghalangAman = false;
                jumlahGerakan = 0;
                jumlahKembaliDepan = 0;
                jumlahWajahAwal = 0;

                tampilkanStatus(teks('tidakAdaWajah'), 'warning-text');

            } else if (detections.length > 1) {
                penghalangAman = false;
                jumlahGerakan = 0;
                jumlahKembaliDepan = 0;
                jumlahWajahAwal = 0;

                tampilkanStatus(teks('banyakWajah'), 'error-text');

            } else {
                const detection = detections[0];

                if (detection.detection.score < 0.30) {
                    penghalangAman = false;
                    jumlahGerakan = 0;
                    jumlahKembaliDepan = 0;

                    tampilkanStatus(
                        bahasaInggris
                            ? 'Face is not clear enough. Move closer to the camera.'
                            : 'Wajah belum terlihat jelas. Dekatkan wajah ke kamera.',
                        'warning-text'
                    );
                } else {
                    perbaruiLangkah(detection);
                }
            }

        } catch (error) {
            console.error(error);
            penghalangAman = false;

            tampilkanStatus(
                bahasaInggris
                    ? 'Face detection error. Please adjust your face and try again.'
                    : 'Terjadi kendala saat mendeteksi wajah. Atur posisi wajah dan coba lagi.',
                'error-text'
            );

        } finally {
            sedangMemproses = false;

            if (pemindaianAktif) {
                timerPemindaian = setTimeout(mulaiPemindaian, 150);
            }
        }
    }

    async function selesaikanPemindaian() {
        if (!pemindaianAktif || pemindaianBerhasil) return;

        pemindaianAktif = false;

        if (timerPemindaian) {
            clearTimeout(timerPemindaian);
            timerPemindaian = null;
        }

        tampilkanStatus(
            bahasaInggris
                ? 'Checking your face one last time...'
                : 'Memeriksa wajah sekali lagi sebelum mengambil foto...',
            'warning-text'
        );

        try {
            const pemeriksaanAkhir = await periksaPenghalangWajah();

            if (!pemeriksaanAkhir.aman) {
                throw new Error(
                    pemeriksaanAkhir.alasan === 'penghalang'
                        ? teks('penghalang')
                        : teks('tidakJelas')
                );
            }

            const hasil = await faceapi
                .detectSingleFace(
                    video,
                    new faceapi.TinyFaceDetectorOptions({
                        inputSize: 416,
                        scoreThreshold: 0.25
                    })
                )
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!hasil) {
                throw new Error(
                    bahasaInggris
                        ? 'Face could not be read. Please repeat the scan.'
                        : 'Wajah tidak dapat dibaca. Silakan ulangi pemindaian.'
                );
            }

            const descriptor = Array.from(hasil.descriptor);

            if (descriptor.length !== 128) {
                throw new Error(
                    bahasaInggris
                        ? 'Invalid face descriptor data.'
                        : 'Data descriptor wajah tidak valid.'
                );
            }

            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;

            const context = canvas.getContext('2d');
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const blob = await new Promise(resolve => {
                canvas.toBlob(resolve, 'image/jpeg', 0.9);
            });

            if (!blob) {
                throw new Error(
                    bahasaInggris
                        ? 'Failed to create face photo.'
                        : 'Foto wajah gagal dibuat.'
                );
            }

            if (blob.size > 5 * 1024 * 1024) {
                throw new Error(
                    bahasaInggris
                        ? 'Photo size exceeds 5 MB. Please repeat the scan.'
                        : 'Ukuran foto lebih dari 5 MB. Silakan ulangi pemindaian.'
                );
            }

            const file = new File(
                [blob],
                'foto_referensi_wajah.jpg',
                { type: 'image/jpeg' }
            );

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);

            inputFoto.files = dataTransfer.files;
            inputDescriptor.value = JSON.stringify(descriptor);
            hasilFoto.src = URL.createObjectURL(blob);

            pemindaianBerhasil = true;
            hentikanKamera();

            cameraPreview.style.display = 'none';
            capturedPreview.style.display = 'block';

            langkah.forEach(id => {
                const elemen = document.getElementById(id);
                elemen.classList.remove('active');
                elemen.classList.add('done');
                elemen.querySelector('.step-icon').textContent = '✓';
            });

            btnUlang.style.display = 'block';
            btnUlang.disabled = false;

            tampilkanStatus(teks('berhasil'), 'success-text');

        } catch (error) {
            console.error(error);

            pemindaianBerhasil = false;
            inputFoto.value = '';
            inputDescriptor.value = '';

            hentikanKamera();

            btnUlang.style.display = 'block';
            btnUlang.disabled = false;

            tampilkanStatus(
                error.message || (
                    bahasaInggris
                        ? 'Face scan failed. Please try again.'
                        : 'Pemindaian gagal. Silakan ulangi.'
                ),
                'error-text'
            );
        }
    }

    function ulangiPemindaian() {
        inputFoto.value = '';
        inputDescriptor.value = '';
        pemindaianBerhasil = false;

        if (hasilFoto.src && hasilFoto.src.startsWith('blob:')) {
            URL.revokeObjectURL(hasilFoto.src);
        }

        hasilFoto.src = '';
        aktifkanKamera();
    }

    btnKamera.addEventListener('click', aktifkanKamera);
    btnUlang.addEventListener('click', ulangiPemindaian);

    // ==========================================
    // VALIDASI SEBELUM FORM DIKIRIM
    // ==========================================

    formDaftar.addEventListener('submit', function(event) {

        periksaKekuatanPassword();

        if (passwordInput.value.length < 8) {
            event.preventDefault();
            passwordInput.focus();

            alert(
                bahasaInggris
                    ? 'Password must contain at least 8 characters.'
                    : 'Kata sandi harus memiliki minimal 8 karakter.'
            );

            return;
        }

        if (passwordStrength !== 3) {
            event.preventDefault();
            passwordInput.focus();

            alert(
                bahasaInggris
                    ? 'Please create a strong password by completing all four requirements.'
                    : 'Silakan buat kata sandi yang kuat dengan memenuhi keempat kriteria.'
            );

            return;
        }

        if (!periksaKonfirmasiPassword()) {
            event.preventDefault();
            confirmPasswordInput.focus();
            return;
        }

        if (
            !pemindaianBerhasil ||
            !inputFoto.files.length ||
            !inputDescriptor.value
        ) {
            event.preventDefault();

            tampilkanStatus(
                bahasaInggris
                    ? 'Complete the face scan before creating your account.'
                    : 'Selesaikan pemindaian wajah terlebih dahulu sebelum membuat akun.',
                'error-text'
            );

            document.querySelector('.biometric-box').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        btnDaftar.disabled = true;

        btnDaftar.textContent = bahasaInggris
            ? 'Sending registration...'
            : 'Mengirim pendaftaran...';

        hentikanKamera();
    });

    window.addEventListener('beforeunload', hentikanKamera);
</script>

</body>
</html>
