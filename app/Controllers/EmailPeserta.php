<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Database;

class EmailPeserta extends BaseController
{
    private function cekAksesPeserta()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login sebagai peserta terlebih dahulu.');
        }

        return null;
    }

    // Halaman untuk memasukkan email baru
    public function index()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $user = (new UserModel())
            ->where('id', session()->get('user_id'))
            ->where('role', 'peserta')
            ->first();

        if (!$user) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Data akun tidak ditemukan.');
        }

        return view('peserta/ubah_email', [
            'emailSekarang' => $user['email'],
        ]);
    }

    // Mengirim OTP ke email baru
    public function kirimOtp()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $emailBaru = strtolower(trim((string) $this->request->getPost('email_baru')));

        if (!filter_var($emailBaru, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Format email baru tidak valid.');
        }

        $db = Database::connect();

        $userModel = new UserModel();
        $user = $userModel
            ->where('id', session()->get('user_id'))
            ->where('role', 'peserta')
            ->first();

        if (!$user) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Akun peserta tidak ditemukan.');
        }

        if (strtolower($user['email']) === $emailBaru) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email baru tidak boleh sama dengan email sekarang.');
        }

        // Pastikan email baru belum digunakan akun lain
        $emailTerpakai = $userModel
            ->where('email', $emailBaru)
            ->first();

        if ($emailTerpakai) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email tersebut sudah digunakan akun lain.');
        }

        // Hapus OTP lama milik peserta ini
        $db->table('email_change_otps')
            ->where('user_id', $user['id'])
            ->delete();

        // Buat OTP enam digit
        $otp = (string) random_int(100000, 999999);
        $waktuSekarang = time();

        $db->table('email_change_otps')->insert([
            'user_id'    => $user['id'],
            'email_baru' => $emailBaru,
            'otp_hash'   => password_hash($otp, PASSWORD_DEFAULT),
            'expires_at' => date('Y-m-d H:i:s', $waktuSekarang + 300),
            'attempts'   => 0,
            'created_at' => date('Y-m-d H:i:s', $waktuSekarang),
        ]);

        if ($db->affectedRows() < 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'OTP gagal dibuat. Silakan coba kembali.');
        }

        // Kirim OTP ke email BARU
        $emailService = \Config\Services::email();

        $emailService->clear(true);
        $emailService->setMailType('html');
        $emailService->setTo($emailBaru);
        $emailService->setSubject('Kode OTP Perubahan Email BPJAMSOSTEK');

        $nama = esc($user['nama']);

        $pesan = '
            <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:25px;color:#333;">
                <h2 style="color:#0878c9;">BPJAMSOSTEK</h2>
                <p>Halo <strong>' . $nama . '</strong>,</p>
                <p>Kami menerima permintaan perubahan email akunmu.</p>
                <p>Masukkan kode OTP berikut untuk memverifikasi email baru:</p>

                <div style="background:#eef7ff;padding:20px;text-align:center;border-radius:8px;">
                    <h1 style="letter-spacing:8px;color:#0878c9;margin:0;">'
                        . $otp .
                    '</h1>
                </div>

                <p>Kode OTP berlaku selama <strong>5 menit</strong>.</p>
                <p>Jangan berikan kode ini kepada siapa pun.</p>
                <p>Jika kamu tidak meminta perubahan email, abaikan email ini.</p>
                <hr>
                <small style="color:#777;">Email otomatis dari sistem BPJAMSOSTEK.</small>
            </div>
        ';

        $emailService->setMessage($pesan);

        if (!$emailService->send()) {
            log_message(
                'error',
                'Gagal mengirim OTP perubahan email: ' .
                $emailService->printDebugger(['headers'])
            );

            $db->table('email_change_otps')
                ->where('user_id', $user['id'])
                ->delete();

            return redirect()->back()
                ->withInput()
                ->with('error', 'OTP gagal dikirim. Periksa email dan coba kembali.');
        }

        session()->set([
            'email_change_pending_user_id' => $user['id'],
        ]);

        return redirect()->to(site_url('peserta/email/verifikasi'))
            ->with('success', 'OTP berhasil dikirim ke email baru. Silakan periksa kotak masuk emailmu.');
    }

    // Halaman verifikasi OTP perubahan email
    public function verifikasi()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = session()->get('email_change_pending_user_id');

        if (!$userId || (int) $userId !== (int) session()->get('user_id')) {
            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'Silakan masukkan email baru terlebih dahulu.');
        }

        $db = Database::connect();

        $otpData = $db->table('email_change_otps')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$otpData) {
            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'Data OTP tidak ditemukan. Silakan minta OTP baru.');
        }

        return view('peserta/verifikasi_email', [
            'emailBaru' => $otpData['email_baru'],
        ]);
    }

    // Memeriksa OTP dan memperbarui email akun
    public function prosesVerifikasi()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = session()->get('email_change_pending_user_id');

        if (!$userId || (int) $userId !== (int) session()->get('user_id')) {
            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'Sesi perubahan email tidak ditemukan.');
        }

        $otp = trim((string) $this->request->getPost('otp'));

        if (!preg_match('/^[0-9]{6}$/', $otp)) {
            return redirect()->back()
                ->with('error', 'Masukkan OTP yang terdiri dari 6 digit.');
        }

        $db = Database::connect();

        $otpData = $db->table('email_change_otps')
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$otpData) {
            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'OTP tidak ditemukan. Silakan minta OTP baru.');
        }

        if ((int) $otpData['attempts'] >= 5) {
            $db->table('email_change_otps')
                ->where('user_id', $userId)
                ->delete();

            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'Batas percobaan OTP habis. Silakan minta OTP baru.');
        }

        if (strtotime($otpData['expires_at']) < time()) {
            $db->table('email_change_otps')
                ->where('user_id', $userId)
                ->delete();

            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'OTP sudah kedaluwarsa. Silakan minta OTP baru.');
        }

        if (!password_verify($otp, $otpData['otp_hash'])) {
            $percobaan = (int) $otpData['attempts'] + 1;

            $db->table('email_change_otps')
                ->where('id', $otpData['id'])
                ->update(['attempts' => $percobaan]);

            if ($percobaan >= 5) {
                $db->table('email_change_otps')
                    ->where('user_id', $userId)
                    ->delete();

                session()->remove('email_change_pending_user_id');

                return redirect()->to(site_url('peserta/ubah-email'))
                    ->with('error', 'OTP salah 5 kali. Silakan minta OTP baru.');
            }

            return redirect()->back()
                ->with('error', 'OTP tidak sesuai. Sisa percobaan: ' . (5 - $percobaan) . ' kali.');
        }

        // Periksa kembali apakah email sudah digunakan akun lain
        $userModel = new UserModel();

        $emailTerpakai = $userModel
            ->where('email', $otpData['email_baru'])
            ->where('id !=', $userId)
            ->first();

        if ($emailTerpakai) {
            $db->table('email_change_otps')
                ->where('user_id', $userId)
                ->delete();

            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/ubah-email'))
                ->with('error', 'Email tersebut sudah digunakan akun lain. Silakan gunakan email berbeda.');
        }

        // Perbarui email dan hapus OTP dalam satu transaksi
        $db->transBegin();

        try {
            $db->table('users')
                ->where('id', $userId)
                ->update([
                    'email' => $otpData['email_baru'],
                ]);

            $db->table('email_change_otps')
                ->where('user_id', $userId)
                ->delete();

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaksi perubahan email gagal.');
            }

            $db->transCommit();

            session()->remove('email_change_pending_user_id');

            return redirect()->to(site_url('peserta/data-kepesertaan'))
                ->with('successEmail', 'Email akun berhasil diperbarui. OTP untuk reset password berikutnya akan dikirim ke email baru.');
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Perubahan email gagal: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Email gagal diperbarui. Silakan coba kembali.');
        }
    }
}
