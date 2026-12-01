<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Database;

class ResetPassword extends BaseController
{
    /**
     * Mengirim OTP ke email terbaru yang tersimpan pada akun peserta.
     */
    public function kirimOtp()
    {
        $email = trim((string) $this->request->getPost('email'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan alamat email yang valid.');
        }

        $userModel = new UserModel();

        $user = $userModel
            ->where('email', $email)
            ->where('role', 'peserta')
            ->first();

        if (! $user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email tidak ditemukan pada akun peserta.');
        }

        $db = Database::connect();

        // Batalkan OTP lama milik peserta ini.
        $db->table('password_resets')
            ->where('user_id', $user['id'])
            ->delete();

        // Buat OTP baru sebanyak 6 digit.
        $otp = (string) random_int(100000, 999999);

        $waktuSekarang = date('Y-m-d H:i:s');
        $waktuKedaluwarsa = date('Y-m-d H:i:s', time() + 300);

        // Simpan OTP dalam bentuk hash.
        $db->table('password_resets')->insert([
            'user_id'   => $user['id'],
            'otp_hash'  => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at' => $waktuKedaluwarsa,
            'attempts'  => 0,
            'created_at' => $waktuSekarang,
        ]);

        if ($db->affectedRows() < 1) {
            return redirect()->back()
                ->with('error', 'Kode OTP gagal dibuat. Silakan coba kembali.');
        }

        // Kirim OTP ke email terbaru yang ditemukan di database.
        $emailService = \Config\Services::email();

        $emailService->clear(true);
        $emailService->setMailType('html');
        $emailService->setTo($user['email']);
        $emailService->setSubject('Kode OTP Reset Password - BPJAMSOSTEK');

        $emailService->setMessage('
            <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:25px;color:#333;">
                <h2 style="color:#0878c9;">BPJAMSOSTEK</h2>
                <h3>Permintaan Reset Kata Sandi</h3>

                <p>Halo ' . esc($user['nama']) . ',</p>

                <p>Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.</p>

                <div style="background:#f1f7fc;padding:20px;text-align:center;border-radius:8px;">
                    <p style="margin:0 0 10px;">Kode OTP Anda:</p>
                    <h1 style="color:#0878c9;letter-spacing:8px;margin:0;">' . esc($otp) . '</h1>
                </div>

                <p>Kode ini berlaku selama <b>5 menit</b>.</p>

                <p>Jangan berikan kode OTP ini kepada siapa pun.</p>

                <p>Jika Anda tidak meminta reset kata sandi, abaikan email ini.</p>

                <hr>

                <small style="color:#777;">Email otomatis BPJAMSOSTEK Registrasi Ulang.</small>
            </div>
        ');

        if (! $emailService->send()) {
            $db->table('password_resets')
                ->where('user_id', $user['id'])
                ->delete();

            log_message('error', 'Gagal mengirim OTP reset password: ' . $emailService->printDebugger(['headers']));

            return redirect()->back()
                ->withInput()
                ->with('error', 'Email OTP gagal dikirim. Periksa konfigurasi email atau coba kembali.');
        }

        // Bersihkan proses reset sebelumnya.
        session()->remove([
            'password_reset_pending_user_id',
            'password_reset_verified_user_id',
            'password_reset_verified_until',
        ]);

        session()->set('password_reset_pending_user_id', $user['id']);

        return redirect()->to(site_url('verifikasi-otp-password'))
            ->with('success', 'Kode OTP berhasil dikirim ke email akun Anda.');
    }

    /**
     * Menampilkan halaman verifikasi OTP.
     */
    public function formOtp()
    {
        if (! session()->get('password_reset_pending_user_id')) {
            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Silakan masukkan email terlebih dahulu.');
        }

        return view('auth/verifikasi_otp_password');
    }

    /**
     * Memeriksa OTP dan membatasi percobaan maksimal 5 kali.
     */
    public function verifikasiOtp()
    {
        $userId = session()->get('password_reset_pending_user_id');

        if (! $userId) {
            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Silakan mulai proses reset password kembali.');
        }

        $otp = trim((string) $this->request->getPost('otp'));

        if (! preg_match('/^[0-9]{6}$/', $otp)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Masukkan OTP yang terdiri dari 6 angka.');
        }

        $db = Database::connect();

        $reset = $db->table('password_resets')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (! $reset) {
            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'OTP tidak ditemukan. Silakan minta OTP baru.');
        }

        if ((int) $reset['attempts'] >= 5) {
            $db->table('password_resets')
                ->where('id', $reset['id'])
                ->delete();

            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Batas percobaan OTP sudah habis. Silakan minta OTP baru.');
        }

        if (strtotime($reset['expires_at']) < time()) {
            $db->table('password_resets')
                ->where('id', $reset['id'])
                ->delete();

            session()->remove('password_reset_pending_user_id');

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'OTP sudah kedaluwarsa. Silakan minta OTP baru.');
        }

        // OTP salah: tambah jumlah percobaan.
        if (! password_verify($otp, $reset['otp_hash'])) {
            $percobaan = (int) $reset['attempts'] + 1;

            $db->table('password_resets')
                ->where('id', $reset['id'])
                ->update([
                    'attempts' => $percobaan,
                ]);

            if ($percobaan >= 5) {
                $db->table('password_resets')
                    ->where('id', $reset['id'])
                    ->delete();

                session()->remove('password_reset_pending_user_id');

                return redirect()->to(site_url('lupa-password'))
                    ->with('error', 'Batas 5 kali percobaan telah habis. Silakan minta OTP baru.');
            }

            $sisa = 5 - $percobaan;

            return redirect()->back()
                ->withInput()
                ->with('error', 'OTP salah. Sisa percobaan: ' . $sisa . ' kali.');
        }

        // OTP benar: langsung hapus agar tidak bisa digunakan kembali.
        $db->table('password_resets')
            ->where('id', $reset['id'])
            ->delete();

        session()->regenerate(true);

        session()->remove('password_reset_pending_user_id');

        session()->set([
            'password_reset_verified_user_id' => $userId,
            'password_reset_verified_until' => time() + 600,
        ]);

        return redirect()->to(site_url('reset-password'))
            ->with('success', 'OTP berhasil diverifikasi. Silakan buat kata sandi baru.');
    }

    /**
     * Menampilkan halaman pembuatan kata sandi baru.
     */
    public function formReset()
    {
        $userId = session()->get('password_reset_verified_user_id');
        $batasWaktu = session()->get('password_reset_verified_until');

        if (! $userId || ! $batasWaktu || time() > $batasWaktu) {
            session()->remove([
                'password_reset_verified_user_id',
                'password_reset_verified_until',
            ]);

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Sesi reset password sudah berakhir. Silakan ulangi proses.');
        }

        return view('auth/reset_password');
    }

    /**
     * Menyimpan kata sandi baru.
     */
    public function simpanPassword()
    {
        $userId = session()->get('password_reset_verified_user_id');
        $batasWaktu = session()->get('password_reset_verified_until');

        if (! $userId || ! $batasWaktu || time() > $batasWaktu) {
            session()->remove([
                'password_reset_verified_user_id',
                'password_reset_verified_until',
            ]);

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Sesi reset password sudah berakhir. Silakan ulangi proses.');
        }

        $password = (string) $this->request->getPost('password');
        $konfirmasi = (string) $this->request->getPost('konfirmasi_password');

        if (strlen($password) < 8) {
            return redirect()->back()
                ->with('error', 'Kata sandi minimal terdiri dari 8 karakter.');
        }

        if ($password !== $konfirmasi) {
            return redirect()->back()
                ->with('error', 'Konfirmasi kata sandi tidak cocok.');
        }

        $userModel = new UserModel();

        $user = $userModel->find($userId);

        if (! $user || $user['role'] !== 'peserta') {
            session()->remove([
                'password_reset_verified_user_id',
                'password_reset_verified_until',
            ]);

            return redirect()->to(site_url('lupa-password'))
                ->with('error', 'Akun tidak ditemukan atau tidak dapat diproses.');
        }

        $berhasil = $userModel->update($userId, [
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if (! $berhasil) {
            return redirect()->back()
                ->with('error', 'Kata sandi gagal diperbarui. Silakan coba kembali.');
        }

        // Hapus seluruh sesi reset password setelah berhasil.
        session()->remove([
            'password_reset_verified_user_id',
            'password_reset_verified_until',
            'password_reset_pending_user_id',
        ]);

        return redirect()->to(site_url('login'))
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan login menggunakan kata sandi baru.');
    }
}
