
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================================
// 1. HALAMAN UTAMA DAN PENGUJIAN
// ==========================================================

$routes->get('/', 'Home::index');
$routes->get('login-pengelola', 'Home::loginPengelola');

$routes->get('tes-database', 'TesDatabase::index');
$routes->get('tes-email', 'TesEmail::index');


// ==========================================================
// 2. AUTENTIKASI PESERTA
// ==========================================================

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');

$routes->get('verifikasi-wajah-login', 'Auth::formVerifikasiWajahLogin');
$routes->post('verifikasi-wajah-login', 'Auth::verifikasiWajahLogin');


// ==========================================================
// 3. AUTENTIKASI PETUGAS
// ==========================================================

$routes->get('login-petugas', 'Auth::petugas');
$routes->post('login-petugas', 'Auth::loginPetugas');


// ==========================================================
// 4. PENDAFTARAN AKUN PESERTA DAN OTP
// ==========================================================

$routes->get('daftar-akun', 'Daftar::index');
$routes->post('daftar-akun', 'Daftar::kirimOtpEmail');

$routes->get('verifikasi-otp', 'Daftar::formVerifikasiOtp');
$routes->post('verifikasi-otp', 'Daftar::verifikasiOtp');

$routes->post('kirim-ulang-otp', 'Daftar::kirimUlangOtp');


// ==========================================================
// 5. LUPA PASSWORD DAN RESET PASSWORD
// ==========================================================

$routes->get('lupa-password', 'Auth::lupaPassword');
$routes->post('lupa-password', 'Auth::prosesLupaPassword');

$routes->get('verifikasi-otp-password', 'Auth::formVerifikasiOtpPassword');
$routes->post('verifikasi-otp-password', 'Auth::verifikasiOtpPassword');

$routes->get('reset-password', 'Auth::formResetPassword');
$routes->post('reset-password', 'Auth::prosesResetPassword');


// ==========================================================
// 6. LOGOUT
// ==========================================================

$routes->get('logout', 'Auth::logout');


// ==========================================================
// 7. DASHBOARD PESERTA
// ==========================================================

$routes->get('peserta/dashboard', 'Peserta::dashboard');


// ==========================================================
// 8. DATA KEPESERTAAN PESERTA
// ==========================================================

$routes->get('peserta/data-kepesertaan', 'DataPeserta::index');
$routes->post('peserta/data-kepesertaan/simpan', 'DataPeserta::simpan');
$routes->post('peserta/data-kepesertaan/ajukan-kpj', 'DataPeserta::ajukanKPJ');


// ==========================================================
// 9. PERUBAHAN EMAIL PESERTA
// ==========================================================

$routes->get('peserta/ubah-email', 'EmailPeserta::index');

$routes->post('peserta/email/kirim-otp', 'EmailPeserta::kirimOtp');

$routes->get('peserta/email/verifikasi', 'EmailPeserta::verifikasi');
$routes->post('peserta/email/verifikasi', 'EmailPeserta::prosesVerifikasi');


// ==========================================================
// 10. REGISTRASI ULANG PESERTA
// ==========================================================

$routes->get('peserta/registrasi-ulang', 'RegistrasiUlang::index');
$routes->get('peserta/registrasi-ulang/perbaiki/(:num)', 'RegistrasiUlang::index/$1');

$routes->post(
    'peserta/registrasi-ulang/kirim-otp-data-diri',
    'RegistrasiUlang::kirimOtpDataDiri'
);

$routes->post(
    'peserta/registrasi-ulang/verifikasi-otp-data-diri',
    'RegistrasiUlang::verifikasiOtpDataDiri'
);

$routes->post('peserta/registrasi-ulang/simpan', 'RegistrasiUlang::simpan');


// ==========================================================
// 11. KONTAK DARURAT PESERTA
// ==========================================================

$routes->get('peserta/kontak-darurat', 'Peserta::kontakDarurat');
$routes->post('peserta/kontak-darurat', 'Peserta::simpanKontakDarurat');


// ==========================================================
// 12. STATUS, DETAIL, DAN DOKUMEN PENGAJUAN PESERTA
// ==========================================================

$routes->get('peserta/status-verifikasi', 'StatusVerifikasi::index');

$routes->get(
    'peserta/detail-pengajuan/(:num)',
    'StatusVerifikasi::detailPengajuan/$1'
);

$routes->get(
    'peserta/dokumen/(:num)',
    'StatusVerifikasi::lihatDokumen/$1'
);

$routes->get(
    'peserta/kpj/(:num)',
    'StatusVerifikasi::lihatKpj/$1'
);


// ==========================================================
// 13. DASHBOARD PETUGAS
// ==========================================================

$routes->get('petugas/dashboard', 'Petugas::dashboard');


// ==========================================================
// 14. DATA PESERTA PETUGAS
// ==========================================================

$routes->get('petugas/data-peserta', 'Petugas::dataPeserta');

$routes->get(
    'petugas/detail-peserta/(:num)',
    'Petugas::detailPeserta/$1'
);


// ==========================================================
// 15. PENGAJUAN REGISTRASI ULANG PETUGAS
// ==========================================================

$routes->get('petugas/pengajuan', 'Petugas::pengajuan');

$routes->get(
    'petugas/detail-pengajuan/(:num)',
    'Petugas::detailPengajuan/$1'
);


// ==========================================================
// 16. APPROVAL PETUGAS
// ==========================================================

$routes->get('petugas/approval', 'Petugas::approval');


// ==========================================================
// 17. DOKUMEN DAN KPJ PENGAJUAN PETUGAS
// ==========================================================

$routes->get(
    'petugas/dokumen/(:num)',
    'Petugas::lihatDokumen/$1'
);

$routes->get(
    'petugas/lihat-dokumen/(:num)',
    'Petugas::lihatDokumen/$1'
);

$routes->get(
    'petugas/lihat-dokumen-kpj/(:num)',
    'Petugas::lihatDokumenKpj/$1'
);


// ==========================================================
// 18. PROSES VERIFIKASI PETUGAS
// ==========================================================

$routes->post('petugas/verifikasi/(:num)', 'Petugas::verifikasi/$1');


// ==========================================================
// 19. PERBAIKAN PASSWORD DUMMY
// ==========================================================

$routes->get(
    'perbaiki-password-dummy',
    'PerbaikiPassword::index'
);


// ==========================================================
// 20. PENGATURAN BAHASA
// ==========================================================

$routes->get('bahasa/(:segment)', 'Bahasa::ubah/$1');
