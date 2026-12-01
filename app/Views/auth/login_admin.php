
<?php

helper('url');
include_once APPPATH . 'Views/layout/bahasa.php';

$bahasa = session()->get('bahasa') ?? 'id';
$bahasaInggris = $bahasa === 'en';

?>

<!DOCTYPE html>
<html lang="<?= $bahasaInggris ? 'en' : 'id' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $bahasaInggris ? 'Administrator Login' : 'Login Admin' ?>
        | BPJAMSOSTEK
    </title>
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
            padding: 40px 20px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            border: 1px solid #e3ebf0;
            box-shadow: 0 8px 28px rgba(0, 65, 110, 0.10);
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

        .label {
            display: inline-block;
            background: #e2f3ff;
            color: #0877bd;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        h1 {
            color: #0877bd;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .description {
            color: #687787;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .message {
            padding: 12px;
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
            color: #263746;
            font-size: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d5e0e8;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            color: #263746;
            background: #ffffff;
        }

        input:focus {
            border-color: #0878c9;
            box-shadow: 0 0 0 3px rgba(8, 120, 201, 0.10);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            font-size: 18px;
            cursor: pointer;
        }

        a {
            color: #0878c9;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #0877bd;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-login:hover {
            background: #05649f;
        }

        .back {
            text-align: center;
            font-size: 14px;
            line-height: 1.7;
            margin-top: 22px;
        }

        .note {
            margin-top: 25px;
            padding: 12px;
            background: #e5f4ff;
            border: 1px solid #c8e5f8;
            border-radius: 8px;
            color: #07518a;
            font-size: 12px;
            line-height: 1.6;
        }

        footer {
            background: #07518a;
            color: #ffffff;
            text-align: center;
            padding: 18px;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }

            h1 {
                font-size: 25px;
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

    <section class="login-card">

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

        <span class="label">
            <?= $bahasaInggris ? 'ADMINISTRATOR ONLY' : 'AREA KHUSUS ADMIN' ?>
        </span>

        <h1>
            <?= $bahasaInggris ? 'Administrator Login' : 'Masuk sebagai Admin' ?>
        </h1>

        <p class="description">
            <?= $bahasaInggris
                ? 'Sign in using your administrator NIK and password to manage the registration re-verification system.'
                : 'Silakan masuk menggunakan NIK dan kata sandi administrator untuk mengelola sistem registrasi ulang kepesertaan.' ?>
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

        <form action="<?= site_url('login-admin') ?>" method="post">

            <?= csrf_field() ?>

            <div class="form-group">

                <label for="nik">
                    <?= $bahasaInggris
                        ? 'Administrator NIK (16 digits)'
                        : 'NIK Administrator (16 digit)' ?>
                </label>

                <input
                    type="text"
                    id="nik"
                    name="nik"
                    inputmode="numeric"
                    pattern="[0-9]{16}"
                    minlength="16"
                    maxlength="16"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                    autocomplete="username"
                    placeholder="<?= $bahasaInggris
                        ? 'Enter 16-digit NIK'
                        : 'Masukkan NIK 16 digit' ?>"
                    value="<?= esc(old('nik') ?? '') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">
                    <?= $bahasaInggris ? 'Password' : 'Kata Sandi' ?>
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="<?= $bahasaInggris
                            ? 'Enter your password'
                            : 'Masukkan kata sandi' ?>"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan kata sandi"
                    >👁️</button>

                </div>

            </div>

            <button type="submit" class="btn-login">
                <?= $bahasaInggris
                    ? 'Sign In as Administrator'
                    : 'Masuk sebagai Admin' ?>
            </button>

        </form>

        <p class="back">
            <a href="<?= site_url('login-pengelola') ?>">
                ← <?= $bahasaInggris ? 'Back to Manager Login' : 'Kembali ke Login Pengelola' ?>
            </a>
        </p>

        <div class="note">
            🔒
            <?= $bahasaInggris
                ? 'This page is intended for authorized administrators only.'
                : 'Halaman ini hanya diperuntukkan bagi administrator yang memiliki akses.' ?>
        </div>

    </section>

</main>

<footer>
    &copy; <?= date('Y') ?> BPJAMSOSTEK —
    <?= $bahasaInggris
        ? 'Registration Re-Verification'
        : 'Registrasi Ulang Kepesertaan' ?>
</footer>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const button = document.querySelector('.toggle-password');

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '🙈';
        button.setAttribute('aria-label', 'Sembunyikan kata sandi');
    } else {
        input.type = 'password';
        button.textContent = '👁️';
        button.setAttribute('aria-label', 'Tampilkan kata sandi');
    }
}
</script>

</body>
</html>
