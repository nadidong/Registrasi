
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

    <title>
        <?= $bahasaInggris ? 'Create New Password' : 'Buat Password Baru' ?> | BPJAMSOSTEK
    </title>

    <link rel="icon" type="image/svg+xml"
          href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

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
            padding: 70px 20px 25px;
            background: linear-gradient(135deg, #eaf6ff, #f5fff8);
            color: #243447;
        }

        .reset-card {
            width: 100%;
            max-width: 480px;
            padding: 35px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(7,81,138,.12);
            margin: auto;
        }

        .brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 145px;
            height: 65px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .brand-text h2 {
            color: #07518a;
            font-size: 20px;
            font-weight: bold;
        }

        .brand-text p {
            color: #687787;
            font-size: 12px;
            margin-top: 5px;
        }

        h1 {
            color: #07518a;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .message {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .error {
            color: #b42318;
            background: #fff0f0;
            border: 1px solid #ffd5d5;
        }

        .success {
            color: #18723b;
            background: #eaf8ef;
            border: 1px solid #c7ebd2;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        input:not([type="file"]) {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            color: #243447;
            background: white;
        }

        input:focus {
            border-color: #0878c9;
            box-shadow: 0 0 0 3px rgba(8,120,201,.1);
        }

        input::placeholder {
            color: #9aa8b5;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            font-size: 19px;
            cursor: pointer;
            padding: 4px;
        }

        /* INDIKATOR KEKUATAN KATA SANDI */

        .password-strength {
            margin-top: 12px;
            padding: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        .strength-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            font-size: 12px;
        }

        .strength-label span:first-child {
            color: #64748b;
            font-weight: normal;
        }

        #strengthText {
            font-weight: bold;
            color: #94a3b8;
        }

        .strength-bar {
            display: flex;
            gap: 5px;
            height: 7px;
            margin-bottom: 13px;
        }

        .strength-segment {
            flex: 1;
            background: #e2e8f0;
            border-radius: 10px;
            transition: background .2s;
        }

        .strength-segment.weak {
            background: #dc2626;
        }

        .strength-segment.medium {
            background: #e5a33b;
        }

        .strength-segment.strong {
            background: #16a34a;
        }

        .password-criteria {
            display: grid;
            gap: 8px;
        }

        .password-criteria div {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #94a3b8;
            font-size: 12px;
            font-weight: normal;
        }

        .password-criteria div.valid {
            color: #16803d;
        }

        .criteria-icon {
            width: 15px;
            font-weight: bold;
            text-align: center;
        }

        .password-match {
            display: block;
            margin-top: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .password-match.valid {
            color: #16803d;
        }

        .password-match.invalid {
            color: #b42318;
        }

        .hint {
            display: block;
            margin-top: 6px;
            color: #7b8b99;
            font-size: 12px;
            line-height: 1.5;
        }

        .btn-reset {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #0878c9;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: background .2s;
        }

        .btn-reset:hover:not(:disabled) {
            background: #07518a;
        }

        .btn-reset:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .security-note {
            margin-top: 25px;
            padding: 12px;
            background: #fff8db;
            border-radius: 10px;
            color: #765d00;
            font-size: 12px;
            line-height: 1.6;
        }

        .links {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.8;
            margin-top: 22px;
        }

        .links a {
            color: #0878c9;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

        @media(max-width:480px) {
            .reset-card {
                padding: 28px 22px;
            }

            .brand-logo {
                width: 125px;
                height: 55px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<main class="reset-card">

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

    <h1>
        <?= $bahasaInggris ? 'Create New Password' : 'Buat Password Baru' ?>
    </h1>

    <p class="description">
        <?= $bahasaInggris
            ? 'Create a new password for your membership account so you can log in again.'
            : 'Silakan buat password baru untuk akun kepesertaan Anda agar dapat kembali masuk ke sistem.' ?>
    </p>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="message error" role="alert">
            <?= esc($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="message success" role="status">
            <?= esc($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="message error" role="alert">
            <ul style="padding-left:20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form
        id="formResetPassword"
        action="<?= site_url('reset-password') ?>"
        method="post"
    >

        <?= csrf_field() ?>

        <!-- PASSWORD BARU -->
        <div class="form-group">

            <label for="password">
                <?= $bahasaInggris ? 'New Password' : 'Password Baru' ?>
                <span style="color:red">*</span>
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    maxlength="72"
                    placeholder="<?= $bahasaInggris
                        ? 'Create a new password'
                        : 'Buat password baru' ?>"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password',this)"
                    aria-label="Tampilkan password"
                >👁️</button>
            </div>

            <div class="password-strength">

                <div class="strength-label">
                    <span>
                        <?= $bahasaInggris
                            ? 'Password strength'
                            : 'Kekuatan password' ?>
                    </span>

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
                        <span>
                            <?= $bahasaInggris
                                ? 'At least 8 characters'
                                : 'Minimal 8 karakter' ?>
                        </span>
                    </div>

                    <div id="criteriaUpper">
                        <span class="criteria-icon">○</span>
                        <span>
                            <?= $bahasaInggris
                                ? 'Uppercase and lowercase letters'
                                : 'Huruf besar dan huruf kecil' ?>
                        </span>
                    </div>

                    <div id="criteriaNumber">
                        <span class="criteria-icon">○</span>
                        <span>
                            <?= $bahasaInggris
                                ? 'Contains a number'
                                : 'Mengandung angka' ?>
                        </span>
                    </div>

                    <div id="criteriaSymbol">
                        <span class="criteria-icon">○</span>
                        <span>
                            <?= $bahasaInggris
                                ? 'Contains a symbol (e.g. @, #, !)'
                                : 'Mengandung simbol (contoh: @, #, !)' ?>
                        </span>
                    </div>

                </div>
            </div>
        </div>

        <!-- KONFIRMASI PASSWORD -->
        <div class="form-group">

            <label for="konfirmasi_password">
                <?= $bahasaInggris
                    ? 'Confirm New Password'
                    : 'Konfirmasi Password Baru' ?>
                <span style="color:red">*</span>
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="konfirmasi_password"
                    name="konfirmasi_password"
                    minlength="8"
                    maxlength="72"
                    placeholder="<?= $bahasaInggris
                        ? 'Re-enter your new password'
                        : 'Masukkan ulang password baru' ?>"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('konfirmasi_password',this)"
                    aria-label="Tampilkan password"
                >👁️</button>
            </div>

            <small id="passwordMatch" class="password-match"></small>

        </div>

        <button type="submit" class="btn-reset" id="btnReset" disabled>
            <?= $bahasaInggris
                ? 'Save New Password'
                : 'Simpan Password Baru' ?>
        </button>

    </form>

    <div class="security-note">
        🔒
        <?= $bahasaInggris
            ? 'Keep your new password private. Do not share it with anyone.'
            : 'Pastikan password baru berbeda dari password sebelumnya dan jangan membagikannya kepada siapa pun.' ?>
    </div>

    <div class="links">
        <a href="<?= site_url('login') ?>">
            ← <?= $bahasaInggris ? 'Back to Login' : 'Kembali ke Login' ?>
        </a>
    </div>

</main>

<script>
    const bahasaInggris = <?= $bahasaInggris ? 'true' : 'false' ?>;

    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        button.textContent = isHidden ? '🙈' : '👁️';

        button.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    }

    // ==========================================
    // PEMERIKSAAN KEKUATAN PASSWORD
    // ==========================================

    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('konfirmasi_password');
    const strengthText = document.getElementById('strengthText');
    const passwordMatch = document.getElementById('passwordMatch');
    const btnReset = document.getElementById('btnReset');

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

            periksaKonfirmasiPassword();
            perbaruiTombol();
            return;
        }

        let tingkat;
        let jumlahSegmen;

        if (!kriteria.length || jumlahValid <= 1) {
            tingkat = bahasaInggris ? 'Weak' : 'Lemah';
            jumlahSegmen = 1;
            passwordStrength = 1;

        } else if (jumlahValid <= 3) {
            tingkat = bahasaInggris ? 'Medium' : 'Sedang';
            jumlahSegmen = 3;
            passwordStrength = 2;

        } else {
            tingkat = bahasaInggris ? 'Strong' : 'Kuat';
            jumlahSegmen = 4;
            passwordStrength = 3;
        }

        strengthText.textContent = tingkat;

        strengthText.style.color =
            passwordStrength === 1 ? '#dc2626' :
            passwordStrength === 2 ? '#d18b19' : '#16a34a';

        for (let i = 0; i < jumlahSegmen; i++) {
            segmen[i].classList.add(
                passwordStrength === 1 ? 'weak' :
                passwordStrength === 2 ? 'medium' : 'strong'
            );
        }

        periksaKonfirmasiPassword();
        perbaruiTombol();
    }

    // ==========================================
    // PEMERIKSAAN KONFIRMASI PASSWORD
    // ==========================================

    function periksaKonfirmasiPassword() {
        const password = passwordInput.value;
        const konfirmasi = confirmPasswordInput.value;

        if (!konfirmasi) {
            passwordMatch.textContent = '';
            passwordMatch.className = 'password-match';

            perbaruiTombol();
            return false;
        }

        if (password === konfirmasi) {
            passwordMatch.textContent = bahasaInggris
                ? '✓ Passwords match'
                : '✓ Password cocok';

            passwordMatch.className = 'password-match valid';

            perbaruiTombol();
            return true;
        }

        passwordMatch.textContent = bahasaInggris
            ? '✕ Passwords do not match'
            : '✕ Password tidak cocok';

        passwordMatch.className = 'password-match invalid';

        perbaruiTombol();
        return false;
    }

    // ==========================================
    // TOMBOL SIMPAN PASSWORD
    // ==========================================

    function perbaruiTombol() {
        const passwordCocok =
            passwordInput.value.length > 0 &&
            confirmPasswordInput.value.length > 0 &&
            passwordInput.value === confirmPasswordInput.value;

        btnReset.disabled = !(
            passwordStrength === 3 &&
            passwordCocok
        );
    }

    passwordInput.addEventListener('input', function() {
        periksaKekuatanPassword();
    });

    confirmPasswordInput.addEventListener('input', function() {
        periksaKonfirmasiPassword();
    });

    // ==========================================
    // VALIDASI SEBELUM FORM DIKIRIM
    // ==========================================

    document.getElementById('formResetPassword')
        .addEventListener('submit', function(event) {

            periksaKekuatanPassword();

            if (passwordStrength !== 3) {
                event.preventDefault();
                passwordInput.focus();

                alert(
                    bahasaInggris
                        ? 'Please create a strong password by completing all four requirements.'
                        : 'Silakan buat password yang kuat dengan memenuhi keempat kriteria.'
                );

                return;
            }

            if (!periksaKonfirmasiPassword()) {
                event.preventDefault();
                confirmPasswordInput.focus();

                alert(
                    bahasaInggris
                        ? 'Password confirmation does not match.'
                        : 'Konfirmasi password tidak cocok.'
                );

                return;
            }

            btnReset.disabled = true;

            btnReset.textContent = bahasaInggris
                ? 'Saving Password...'
                : 'Menyimpan Password...';
        });
</script>

</body>
</html>
