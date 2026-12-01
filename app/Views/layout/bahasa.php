<?php

$bahasa = session()->get('bahasa') ?? 'id';

if (!in_array($bahasa, ['id', 'en'], true)) {
    $bahasa = 'id';
}

$kamusBahasa = [
    'id' => [
        'beranda' => 'Beranda',
        'layanan' => 'Layanan',
        'informasi' => 'Informasi',
        'bantuan' => 'Bantuan',
        'kontak' => 'Kontak',
        'login' => 'Login',
        'login_peserta' => 'Login Peserta',
        'login_petugas' => 'Login Petugas',
        'daftar' => 'Daftar Akun',
        'logout' => 'Keluar',
        'dashboard' => 'Dashboard',
        'data_peserta' => 'Data Peserta',
        'registrasi_ulang' => 'Registrasi Ulang',
        'status_verifikasi' => 'Status Verifikasi',
        'riwayat' => 'Riwayat Pengajuan',
        'pengajuan' => 'Pengajuan Peserta',
        'nama' => 'Nama Lengkap',
        'nik' => 'NIK',
        'email' => 'Email',
        'no_hp' => 'Nomor HP',
        'password' => 'Kata Sandi',
        'simpan' => 'Simpan',
        'kirim' => 'Kirim',
        'batal' => 'Batal',
        'cari' => 'Cari',
        'kembali' => 'Kembali',
        'selamat_datang' => 'Selamat Datang',
        'pilih_bahasa' => 'Pilih Bahasa',
        'deskripsi_login' => 'Silakan masuk menggunakan NIK dan kata sandi untuk melanjutkan registrasi ulang data kepesertaan.',
        'placeholder_nik' => 'Masukkan 16 digit NIK',
        'placeholder_password' => 'Masukkan kata sandi',
        'lupa_password' => 'Lupa kata sandi?',
        'belum_punya_akun' => 'Belum punya akun?',
        'masuk' => 'Masuk',
        'kembali_beranda' => 'Kembali ke Beranda',
        'simulasi' => 'Simulasi Registrasi Ulang',
    ],
    'en' => [
        'beranda' => 'Home',
        'layanan' => 'Services',
        'informasi' => 'Information',
        'bantuan' => 'Help',
        'kontak' => 'Contact',
        'login' => 'Login',
        'login_peserta' => 'Participant Login',
        'login_petugas' => 'Staff Login',
        'daftar' => 'Create Account',
        'logout' => 'Logout',
        'dashboard' => 'Dashboard',
        'data_peserta' => 'Participant Data',
        'registrasi_ulang' => 'Re-registration',
        'status_verifikasi' => 'Verification Status',
        'riwayat' => 'Submission History',
        'pengajuan' => 'Participant Submissions',
        'nama' => 'Full Name',
        'nik' => 'National ID Number',
        'email' => 'Email',
        'no_hp' => 'Phone Number',
        'password' => 'Password',
        'simpan' => 'Save',
        'kirim' => 'Submit',
        'batal' => 'Cancel',
        'cari' => 'Search',
        'kembali' => 'Back',
        'selamat_datang' => 'Welcome',
        'pilih_bahasa' => 'Choose Language',
        'deskripsi_login' => 'Please sign in using your NIK and password to continue updating your membership information.',
        'placeholder_nik' => 'Enter your 16-digit NIK',
        'placeholder_password' => 'Enter your password',
        'lupa_password' => 'Forgot password?',
        'belum_punya_akun' => "Don't have an account?",
        'masuk' => 'Sign In',
        'kembali_beranda' => 'Back to Home',
        'simulasi' => 'Re-registration Simulation',
    ],
];

if (!function_exists('teks')) {
    function teks($kunci)
    {
        $bahasa = session()->get('bahasa') ?? 'id';

        if (!in_array($bahasa, ['id', 'en'], true)) {
            $bahasa = 'id';
        }

        global $kamusBahasa;

        return $kamusBahasa[$bahasa][$kunci]
            ?? $kamusBahasa['id'][$kunci]
            ?? $kunci;
    }
}