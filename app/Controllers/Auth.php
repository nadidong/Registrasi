<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Database;

class Auth extends BaseController
{
    // ==================================================
    // 1. HALAMAN LOGIN PESERTA
    // ==================================================
    public function index()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'peserta') {
                return $this->redirectDashboard();
            }

            session()->destroy();
        }

        return view('auth/login_peserta');
    }

    // ==================================================
    // 2. HALAMAN LOGIN PETUGAS
    // ==================================================
    public function petugas()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'petugas') {
                return $this->redirectDashboard();
            }

            session()->destroy();
        }

        return view('auth/login_petugas');
    }

    // ==================================================
    // 3. PROSES LOGIN PESERTA
    // ==================================================
    public function login()
    {
        return $this->prosesLogin('peserta');
    }

    // ==================================================
    // 4. PROSES LOGIN PETUGAS
    // ==================================================
    public function loginPetugas()
    {
        return $this->prosesLogin('petugas');
    }

    // ==================================================
    // 5. PEMERIKSAAN AKUN LOGIN
    // ==================================================
    private function prosesLogin($roleTujuan)
    {
        $rules = [
            'nik' => [
                'label' => 'NIK',
                'rules' => 'required|exact_length[16]|numeric',
            ],
            'password' => [
                'label' => 'Kata sandi',
                'rules' => 'required',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'NIK harus 16 digit dan kata sandi wajib diisi.');
        }

        $nik = trim((string) $this->request->getPost('nik'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel->where('nik', $nik)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'NIK atau kata sandi tidak sesuai.');
        }

        if ($user['role'] !== $roleTujuan) {
            $pesan = [
                'peserta' => 'Akun ini bukan akun peserta.',
                'petugas' => 'Akun ini bukan akun petugas.',
            ];

            return redirect()->back()
                ->withInput()
                ->with('error', $pesan[$roleTujuan]);
        }

        if (($user['status_akun'] ?? 'aktif') !== 'aktif') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun kamu sedang dinonaktifkan. Silakan hubungi petugas BPJS.');
        }

        // Autentikasi wajah hanya diwajibkan untuk peserta.
        if ($roleTujuan === 'peserta') {
            if (empty($user['face_descriptor'])) {
                return redirect()->back()
                    ->withInput()
                    ->with(
                        'error',
                        'Data wajah akun belum tersedia. Akun belum dapat menggunakan login wajah.'
                    );
            }

            // Hapus sesi autentikasi sementara yang lama.
            session()->remove([
                'login_wajah_pending_user_id',
                'login_wajah_pending_at',
                'login_wajah_attempts',
            ]);

            // Belum membuat logged_in. Peserta harus melewati verifikasi wajah.
            session()->regenerate();

            session()->set([
                'login_wajah_pending_user_id' => $user['id'],
                'login_wajah_pending_at'      => time(),
                'login_wajah_attempts'        => 0,
            ]);

            return redirect()->to(site_url('verifikasi-wajah-login'));
        }

        // Login petugas tetap menggunakan proses sebelumnya.
        session()->regenerate();

        session()->set([
            'user_id'   => $user['id'],
            'nik'       => $user['nik'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        return $this->redirectDashboard();
    }

    // ==================================================
    // HALAMAN AUTENTIKASI WAJAH PESERTA
    // ==================================================
    public function formVerifikasiWajahLogin()
    {
        $userId = session()->get('login_wajah_pending_user_id');
        $waktu = session()->get('login_wajah_pending_at');

        if (!$userId || !$waktu || (time() - $waktu) > 300) {
            session()->remove([
                'login_wajah_pending_user_id',
                'login_wajah_pending_at',
                'login_wajah_attempts',
            ]);

            return redirect()->to(site_url('login'))
                ->with('error', 'Sesi login telah berakhir. Silakan login kembali.');
        }

        return view('auth/verifikasi_wajah_login');
    }

    // ==================================================
    // PROSES PEMBANDINGAN WAJAH PESERTA
    // ==================================================
    public function verifikasiWajahLogin()
    {
        $userId = session()->get('login_wajah_pending_user_id');
        $waktu = session()->get('login_wajah_pending_at');
        $attempts = (int) (session()->get('login_wajah_attempts') ?? 0);

        if (!$userId || !$waktu || (time() - $waktu) > 300) {
            session()->remove([
                'login_wajah_pending_user_id',
                'login_wajah_pending_at',
                'login_wajah_attempts',
            ]);

            return redirect()->to(site_url('login'))
                ->with('error', 'Sesi autentikasi wajah telah berakhir. Silakan login kembali.');
        }

        if ($attempts >= 5) {
            session()->remove([
                'login_wajah_pending_user_id',
                'login_wajah_pending_at',
                'login_wajah_attempts',
            ]);

            return redirect()->to(site_url('login'))
                ->with('error', 'Batas percobaan autentikasi wajah telah habis. Silakan login kembali.');
        }

        $descriptorInput = (string) $this->request->getPost('face_descriptor');
        $descriptorInput = json_decode($descriptorInput, true);

        if (
            !is_array($descriptorInput) ||
            count($descriptorInput) !== 128
        ) {
            return redirect()->back()
                ->with('error', 'Data wajah tidak valid. Silakan ulangi pemindaian.');
        }

        foreach ($descriptorInput as $nilai) {
            if (!is_numeric($nilai) || !is_finite((float) $nilai)) {
                return redirect()->back()
                    ->with('error', 'Data wajah tidak valid. Silakan ulangi pemindaian.');
            }
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('id', $userId)
            ->where('role', 'peserta')
            ->where('status_akun', 'aktif')
            ->first();

        if (!$user || empty($user['face_descriptor'])) {
            session()->remove([
                'login_wajah_pending_user_id',
                'login_wajah_pending_at',
                'login_wajah_attempts',
            ]);

            return redirect()->to(site_url('login'))
                ->with('error', 'Data akun atau data wajah tidak tersedia. Silakan login kembali.');
        }

        $descriptorTersimpan = json_decode($user['face_descriptor'], true);

        if (
            !is_array($descriptorTersimpan) ||
            count($descriptorTersimpan) !== 128
        ) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Data referensi wajah akun tidak valid. Silakan hubungi petugas BPJS.');
        }

        // Hitung jarak Euclidean antara wajah langsung dan wajah referensi.
        $jumlahKuadrat = 0;

        foreach ($descriptorInput as $index => $nilai) {
            if (
                !isset($descriptorTersimpan[$index]) ||
                !is_numeric($descriptorTersimpan[$index]) ||
                !is_finite((float) $descriptorTersimpan[$index])
            ) {
                return redirect()->to(site_url('login'))
                    ->with('error', 'Data referensi wajah tidak valid. Silakan hubungi petugas BPJS.');
            }

            $selisih = (float) $nilai - (float) $descriptorTersimpan[$index];
            $jumlahKuadrat += $selisih * $selisih;
        }

        $jarakWajah = sqrt($jumlahKuadrat);

        // Ambang pencocokan awal. Nilai lebih kecil berarti wajah lebih mirip.
        $ambangKemiripan = 0.50;

        if ($jarakWajah > $ambangKemiripan) {
            $attempts++;

            session()->set('login_wajah_attempts', $attempts);

            if ($attempts >= 5) {
                session()->remove([
                    'login_wajah_pending_user_id',
                    'login_wajah_pending_at',
                    'login_wajah_attempts',
                ]);

                return redirect()->to(site_url('login'))
                    ->with('error', 'Autentikasi wajah gagal 5 kali. Silakan login kembali.');
            }

            return redirect()->back()
                ->with(
                    'error',
                    'Wajah tidak cocok dengan data saat pendaftaran. Silakan coba kembali. Sisa percobaan: '
                    . (5 - $attempts) . ' kali.'
                );
        }

        // Wajah cocok. Baru sekarang sesi login peserta dibuat.
        session()->remove([
            'login_wajah_pending_user_id',
            'login_wajah_pending_at',
            'login_wajah_attempts',
        ]);

        session()->regenerate();

        session()->set([
            'user_id'   => $user['id'],
            'nik'       => $user['nik'],
            'nama'      => $user['nama'],
            'role'      => 'peserta',
            'logged_in' => true,
        ]);

        return $this->redirectDashboard();
    }

    // ==================================================
    // 6. REDIRECT DASHBOARD BERDASARKAN ROLE
    // ==================================================
    private function redirectDashboard()
    {
        $role = session()->get('role');

        if ($role === 'petugas') {
            return redirect()->to(site_url('petugas/dashboard'));
        }

        if ($role === 'peserta') {
            return redirect()->to(site_url('peserta/dashboard'));
        }

        session()->destroy();

        return redirect()->to(site_url('login'));
    }

    // ==================================================
    // 7. LOGOUT BERDASARKAN ROLE
    // ==================================================
    public function logout()
    {
        // Simpan role sebelum sesi dihancurkan.
        $role = session()->get('role');

        // Hapus sesi login.
        session()->destroy();

        // Tentukan halaman login sesuai role sebelumnya.
        if ($role === 'petugas') {
            return redirect()->to(site_url('login-petugas'))
                ->with('success', 'Petugas berhasil logout.');
        }

        return redirect()->to(site_url('login'))
            ->with('success', 'Kamu berhasil logout.');
    }

    // ==================================================
    // 8. HALAMAN LUPA PASSWORD
    // ==================================================
    public function lupaPassword()
    {
        return view('auth/lupa_password');
    }

    // ==================================================
    // 9. KIRIM OTP LUPA PASSWORD
    // ==================================================
    public function prosesLupaPassword()
    {
        $emailInput = trim((string) $this->request->getPost('email'));

        if (!filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Format email tidak valid.');
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $emailInput)
            ->where('role', 'peserta')
            ->where('status_akun', 'aktif')
            ->first();

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Email tidak ditemukan atau akun tidak aktif. Periksa kembali email akunmu.'
                );
        }

        $db = Database::connect();

        $db->table('password_resets')
            ->where('user_id', $user['id'])
            ->delete();

        $otp = (string) random_int(100000, 999999);
        $otpHash = password_hash($otp, PASSWORD_DEFAULT);
        $waktuSekarang = time();

        $dataOtp = [
            'user_id'    => $user['id'],
            'otp_hash'   => $otpHash,
            'expires_at' => date('Y-m-d H:i:s', $waktuSekarang + 300),
            'attempts'   => 0,
            'created_at' => date('Y-m-d H:i:s', $waktuSekarang),
        ];

        $db->table('password_resets')->insert($dataOtp);

        if ($db->affectedRows() < 1) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Kode OTP gagal dibuat. Silakan coba kembali.'
                );
        }

        $emailService = \Config\Services::email();

        $emailService->clear(true);
        $emailService->setMailType('html');
        $emailService->setTo($user['email']);
        $emailService->setSubject('Kode OTP Pemulihan Kata Sandi');

        $nama = esc($user['nama']);

        $pesan = '
            <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:25px;color:#333;">
                <h2 style="color:#0878c9;">BPJAMSOSTEK</h2>
                <p>Halo <strong>' . $nama . '</strong>,</p>
                <p>Kami menerima permintaan untuk mengatur ulang kata sandi akunmu.</p>
                <p>Berikut kode OTP untuk melanjutkan proses:</p>
                <div style="background:#eef7ff;padding:20px;text-align:center;border-radius:8px;">
                    <h1 style="letter-spacing:8px;color:#0878c9;margin:0;">' . $otp . '</h1>
                </div>
                <p>Kode OTP berlaku selama <strong>5 menit</strong> dan hanya dapat digunakan satu kali.</p>
                <p>Jangan berikan kode ini kepada siapa pun. Jika kamu tidak meminta pengaturan ulang kata sandi, abaikan email ini.</p>
                <hr>
                <small style="color:#777;">Email otomatis dari sistem registrasi ulang BPJAMSOSTEK.</small>
            </div>
        ';

        $emailService->setMessage($pesan);

        if (!$emailService->send()) {
            log_message(
                'error',
                'Gagal mengirim OTP lupa password: '
                . $emailService->printDebugger(['headers'])
            );

            $db->table('password_resets')
                ->where('user_id', $user['id'])
                ->delete();

            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Email OTP gagal dikirim. Silakan coba kembali.'
                );
        }

        session()->regenerate();

        session()->set([
            'password_reset_pending_user_id' => $user['id'],
        ]);

        return redirect()->to(site_url('verifikasi-otp-password'))
            ->with(
                'success',
                'Kode OTP berhasil dikirim ke email akunmu.'
            );
    }

    // ==================================================
    // 10. HALAMAN VERIFIKASI OTP PASSWORD
    // ==================================================
    public function formVerifikasiOtpPassword()
    {
        $userId = session()->get('password_reset_pending_user_id');

        if (!$userId) {
            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Silakan minta kode OTP terlebih dahulu.'
                );
        }

        return view('auth/verifikasi_otp_password');
    }

    // ==================================================
    // 11. PROSES VERIFIKASI OTP PASSWORD
    // ==================================================
    public function verifikasiOtpPassword()
    {
        $userId = session()->get('password_reset_pending_user_id');

        if (!$userId) {
            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Sesi pemulihan password tidak ditemukan.');
        }

        $otp = trim((string) $this->request->getPost('otp'));

        if (!preg_match('/^[0-9]{6}$/', $otp)) {
            return redirect()->back()
                ->with('error', 'Masukkan kode OTP yang terdiri dari 6 digit.');
        }

        $db = Database::connect();

        $reset = $db->table('password_resets')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$reset) {
            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Kode OTP tidak tersedia. Silakan minta OTP baru.'
                );
        }

        if ((int) $reset['attempts'] >= 5) {
            $db->table('password_resets')
                ->where('user_id', $userId)
                ->delete();

            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Batas percobaan OTP telah habis. Silakan minta OTP baru.'
                );
        }

        if (strtotime($reset['expires_at']) < time()) {
            $db->table('password_resets')
                ->where('user_id', $userId)
                ->delete();

            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Kode OTP sudah kedaluwarsa. Silakan minta OTP baru.'
                );
        }

        if (!password_verify($otp, $reset['otp_hash'])) {
            $percobaan = (int) $reset['attempts'] + 1;

            $db->table('password_resets')
                ->where('id', $reset['id'])
                ->update([
                    'attempts' => $percobaan,
                ]);

            if ($percobaan >= 5) {
                $db->table('password_resets')
                    ->where('user_id', $userId)
                    ->delete();

                session()->remove('password_reset_pending_user_id');

                return redirect()->to(site_url('lupa-password'))
                    ->with(
                        'error',
                        'OTP salah 5 kali. Silakan minta kode OTP baru.'
                    );
            }

            return redirect()->back()
                ->with(
                    'error',
                    'Kode OTP tidak sesuai. Sisa percobaan: '
                    . (5 - $percobaan) . ' kali.'
                );
        }

        $db->table('password_resets')
            ->where('id', $reset['id'])
            ->delete();

        session()->regenerate();

        session()->remove('password_reset_pending_user_id');

        session()->set([
            'password_reset_verified_user_id' => $userId,
            'password_reset_verified_at'      => time(),
        ]);

        return redirect()->to(site_url('reset-password'))
            ->with(
                'success',
                'Verifikasi berhasil. Silakan buat kata sandi baru.'
            );
    }

    // ==================================================
    // 12. PEMERIKSAAN SESI RESET PASSWORD
    // ==================================================
    private function cekSesiResetPassword()
    {
        $userId = session()->get('password_reset_verified_user_id');
        $verifiedAt = session()->get('password_reset_verified_at');

        if (
            !$userId ||
            !$verifiedAt ||
            (time() - $verifiedAt) > 600
        ) {
            session()->remove([
                'password_reset_verified_user_id',
                'password_reset_verified_at',
            ]);

            return false;
        }

        return $userId;
    }

    // ==================================================
    // 13. HALAMAN BUAT PASSWORD BARU
    // ==================================================
    public function formResetPassword()
    {
        if (!$this->cekSesiResetPassword()) {
            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Sesi reset password tidak tersedia. Silakan ulangi proses.'
                );
        }

        return view('auth/reset_password');
    }

    // ==================================================
    // 14. PROSES SIMPAN PASSWORD BARU
    // ==================================================
    public function prosesResetPassword()
    {
        $userId = $this->cekSesiResetPassword();

        if (!$userId) {
            return redirect()->to(site_url('lupa-password'))
                ->with(
                    'error',
                    'Sesi reset password sudah berakhir. Silakan ulangi proses.'
                );
        }

        $password = (string) $this->request->getPost('password');
        $konfirmasi = (string) $this->request->getPost('konfirmasi_password');

        if (strlen($password) < 8) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Kata sandi baru minimal harus 8 karakter.'
                );
        }

        if ($password !== $konfirmasi) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Konfirmasi kata sandi tidak sesuai.'
                );
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('id', $userId)
            ->where('role', 'peserta')
            ->where('status_akun', 'aktif')
            ->first();

        if (!$user) {
            session()->remove([
                'password_reset_verified_user_id',
                'password_reset_verified_at',
            ]);

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Akun peserta tidak ditemukan atau tidak aktif.');
        }

        $berhasil = $userModel->update($userId, [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if (!$berhasil) {
            return redirect()->back()
                ->with('error', 'Kata sandi gagal diperbarui. Silakan coba kembali.');
        }

        session()->remove([
            'password_reset_verified_user_id',
            'password_reset_verified_at',
            'password_reset_pending_user_id',
        ]);

        return redirect()->to(site_url('login'))
            ->with(
                'success',
                'Kata sandi berhasil diperbarui. Silakan login menggunakan kata sandi baru.'
            );
    }
}
