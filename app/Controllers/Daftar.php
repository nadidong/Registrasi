<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PesertaModel;

class Daftar extends BaseController
{
    // Menampilkan halaman pendaftaran
    public function index()
    {
        return view('auth/daftar');
    }

    // Menampilkan halaman verifikasi OTP
    public function formVerifikasiOtp()
    {
        $nik = session()->get('nik_pendaftaran_pending');

        if (!$nik) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Silakan isi formulir pendaftaran terlebih dahulu.');
        }

        $db = \Config\Database::connect();

        $dataOtp = $db->table('otp_pendaftaran')
            ->where('nik', $nik)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$dataOtp || empty($dataOtp['expired_email'])) {
            session()->remove('nik_pendaftaran_pending');

            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Data OTP tidak ditemukan. Silakan daftar kembali.');
        }

        // Jika kedaluwarsa, tetap tampilkan halaman OTP.
        // Data pendaftaran sementara tidak dihapus.
        $waktuKedaluwarsa = strtotime($dataOtp['expired_email']);
        $sisaWaktu = max(0, ($waktuKedaluwarsa ?: 0) - time());

        return view('auth/verifikasi_otp', [
            'sisaWaktuOtp' => $sisaWaktu
        ]);
    }

    // Memproses formulir, menyimpan data sementara, dan mengirim OTP
    public function kirimOtpEmail()
    {
        $rules = [
            'nik' => 'required|exact_length[16]|numeric',
            'nama' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
            'no_hp' => 'required|max_length[20]',
            'password' => 'required|min_length[8]|max_length[72]',
            'konfirmasi_password' => 'required|matches[password]',
            'foto_wajah' => 'uploaded[foto_wajah]|max_size[foto_wajah,5120]|ext_in[foto_wajah,jpg,jpeg,png]',
            'face_descriptor' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $nik = trim((string) $this->request->getPost('nik'));
        $nama = trim((string) $this->request->getPost('nama'));
        $email = trim((string) $this->request->getPost('email'));
        $noHp = trim((string) $this->request->getPost('no_hp'));
        $password = (string) $this->request->getPost('password');

        // Memvalidasi descriptor wajah
        $descriptorMentah = $this->request->getPost('face_descriptor');
        $descriptor = json_decode((string) $descriptorMentah, true);

        if (
            json_last_error() !== JSON_ERROR_NONE ||
            !is_array($descriptor) ||
            count($descriptor) !== 128
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Verifikasi wajah belum berhasil. Silakan ulangi proses pemindaian.');
        }

        foreach ($descriptor as $nilai) {
            if (
                !is_numeric($nilai) ||
                !is_finite((float) $nilai) ||
                abs((float) $nilai) > 2
            ) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Data verifikasi wajah tidak valid. Silakan ulangi pemindaian.');
            }
        }

        $descriptorJson = json_encode(
            array_values(array_map('floatval', $descriptor)),
            JSON_UNESCAPED_SLASHES
        );

        if ($descriptorJson === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Data verifikasi wajah gagal diproses.');
        }

        $userModel = new UserModel();

        if ($userModel->where('nik', $nik)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'NIK sudah terdaftar.');
        }

        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email sudah terdaftar.');
        }

        $foto = $this->request->getFile('foto_wajah');

        if (!$foto || !$foto->isValid() || $foto->hasMoved()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto wajah gagal diunggah. Silakan ulangi pemindaian.');
        }

        $mimeDiizinkan = [
            'image/jpeg',
            'image/png',
        ];

        if (!in_array($foto->getMimeType(), $mimeDiizinkan, true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto harus berformat JPG, JPEG, atau PNG.');
        }

        if ($foto->getSizeByUnit('mb') > 5) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ukuran foto maksimal 5 MB.');
        }

        // Membuat folder penyimpanan foto secara otomatis
        $folderFoto = WRITEPATH . 'uploads/foto_pendaftaran/';

        if (!is_dir($folderFoto)) {
            mkdir($folderFoto, 0755, true);
        }

        $namaFile = $foto->getRandomName();

        try {
            $foto->move($folderFoto, $namaFile);
        } catch (\Throwable $e) {
            log_message('error', 'Upload foto gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Foto gagal disimpan. Silakan coba kembali.');
        }

        $lokasiFoto = 'uploads/foto_pendaftaran/' . $namaFile;

        $db = \Config\Database::connect();

        // Menghapus data pendaftaran sementara sebelumnya jika ada
        $dataLama = $db->table('otp_pendaftaran')
            ->where('nik', $nik)
            ->get()
            ->getRowArray();

        if ($dataLama) {
            $this->hapusFotoSementara($dataLama['foto_wajah'] ?? null);

            $db->table('otp_pendaftaran')
                ->where('nik', $nik)
                ->delete();
        }

        // Membuat OTP enam digit dengan masa berlaku satu menit
        $kodeOtp = (string) random_int(100000, 999999);
        $otpHash = password_hash($kodeOtp, PASSWORD_DEFAULT);
        $expired = date('Y-m-d H:i:s', time() + 60);

        // Menyimpan data sementara sebelum akun dibuat
        try {
            $db->table('otp_pendaftaran')->insert([
                'nik' => $nik,
                'nama' => $nama,
                'email' => $email,
                'no_hp' => $noHp,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'foto_wajah' => $lokasiFoto,
                'face_descriptor' => $descriptorJson,
                'otp_email' => $otpHash,
                'otp_hp' => null,
                'expired_email' => $expired,
                'expired_hp' => null,
                'verifikasi_email' => 0,
                'verifikasi_hp' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            $this->hapusFotoSementara($lokasiFoto);

            log_message('error', 'Penyimpanan pendaftaran sementara gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Data pendaftaran gagal disimpan. Silakan coba kembali.');
        }

        // Mengirim OTP ke email
        $emailService = \Config\Services::email();

        $emailService->clear(true);
        $emailService->setMailType('html');
        $emailService->setTo($email);
        $emailService->setSubject('Kode OTP Registrasi Ulang BPJAMSOSTEK');
        $emailService->setMessage(
            '<h2>Verifikasi Email</h2>
            <p>Halo ' . esc($nama) . ',</p>
            <p>Gunakan kode OTP berikut untuk menyelesaikan pendaftaran:</p>
            <h1 style="letter-spacing:8px;">' . esc($kodeOtp) . '</h1>
            <p>Kode OTP berlaku selama <b>1 menit</b>.</p>
            <p>Jangan berikan kode ini kepada siapa pun.</p>'
        );

        if (!$emailService->send()) {
            log_message(
                'error',
                'Pengiriman OTP gagal: ' .
                $emailService->printDebugger(['headers'])
            );

            $db->table('otp_pendaftaran')
                ->where('nik', $nik)
                ->delete();

            $this->hapusFotoSementara($lokasiFoto);

            return redirect()->back()
                ->withInput()
                ->with('error', 'OTP gagal dikirim. Periksa koneksi email dan coba lagi.');
        }

        session()->set('nik_pendaftaran_pending', $nik);

        return redirect()->to(site_url('verifikasi-otp'))
            ->with('success', 'OTP berhasil dikirim. Silakan periksa email kamu.');
    }

    // Mengirim ulang OTP ke email yang sama
    public function kirimUlangOtp()
    {
        $nik = session()->get('nik_pendaftaran_pending');

        if (!$nik) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.');
        }

        $db = \Config\Database::connect();

        $dataOtp = $db->table('otp_pendaftaran')
            ->where('nik', $nik)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$dataOtp) {
            session()->remove('nik_pendaftaran_pending');

            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Data pendaftaran tidak ditemukan. Silakan daftar kembali.');
        }

        // OTP yang masih berlaku tidak dapat dikirim ulang
        $waktuKedaluwarsa = strtotime($dataOtp['expired_email'] ?? '');

        if ($waktuKedaluwarsa && $waktuKedaluwarsa > time()) {
            return redirect()->to(site_url('verifikasi-otp'))
                ->with('error', 'OTP sebelumnya masih berlaku. Silakan tunggu sampai kedaluwarsa.');
        }

        // Membuat OTP baru
        $kodeOtp = (string) random_int(100000, 999999);
        $otpHashBaru = password_hash($kodeOtp, PASSWORD_DEFAULT);
        $expiredBaru = date('Y-m-d H:i:s', time() + 60);

        // Simpan data OTP lama untuk pemulihan jika email gagal dikirim
        $otpLama = $dataOtp['otp_email'];
        $expiredLama = $dataOtp['expired_email'];
        $verifikasiLama = $dataOtp['verifikasi_email'];

        // Memperbarui OTP dan masa berlakunya
        $berhasilUpdate = $db->table('otp_pendaftaran')
            ->where('id', $dataOtp['id'])
            ->update([
                'otp_email' => $otpHashBaru,
                'expired_email' => $expiredBaru,
                'verifikasi_email' => 0,
            ]);

        if (!$berhasilUpdate) {
            return redirect()->to(site_url('verifikasi-otp'))
                ->with('error', 'OTP baru gagal dibuat. Silakan coba kembali.');
        }

        // Mengirim OTP baru ke email pendaftaran
        $emailService = \Config\Services::email();

        $emailService->clear(true);
        $emailService->setMailType('html');
        $emailService->setTo($dataOtp['email']);
        $emailService->setSubject('Kode OTP Baru Registrasi BPJAMSOSTEK');
        $emailService->setMessage(
            '<h2>Verifikasi Email</h2>
            <p>Halo ' . esc($dataOtp['nama']) . ',</p>
            <p>Berikut adalah kode OTP baru untuk menyelesaikan pendaftaran:</p>
            <h1 style="letter-spacing:8px;">' . esc($kodeOtp) . '</h1>
            <p>Kode OTP baru berlaku selama <b>1 menit</b>.</p>
            <p>Kode OTP sebelumnya sudah tidak berlaku.</p>
            <p>Jangan berikan kode ini kepada siapa pun.</p>'
        );

        if (!$emailService->send()) {
            log_message(
                'error',
                'Pengiriman ulang OTP gagal: ' .
                $emailService->printDebugger(['headers'])
            );

            // Mengembalikan data OTP sebelumnya agar pengguna dapat mencoba lagi
            $db->table('otp_pendaftaran')
                ->where('id', $dataOtp['id'])
                ->update([
                    'otp_email' => $otpLama,
                    'expired_email' => $expiredLama,
                    'verifikasi_email' => $verifikasiLama,
                ]);

            return redirect()->to(site_url('verifikasi-otp'))
                ->with('error', 'OTP baru gagal dikirim. Silakan coba kembali.');
        }

        return redirect()->to(site_url('verifikasi-otp'))
            ->with('success', 'OTP baru berhasil dikirim. Silakan periksa email kamu.');
    }

    // Memeriksa OTP dan membuat akun setelah OTP benar
    public function verifikasiOtp()
    {
        $nik = session()->get('nik_pendaftaran_pending');
        $kodeOtp = trim((string) $this->request->getPost('otp'));

        if (!$nik) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Sesi pendaftaran tidak ditemukan. Silakan daftar kembali.');
        }

        if (!preg_match('/^[0-9]{6}$/', $kodeOtp)) {
            return redirect()->back()
                ->with('error', 'Masukkan kode OTP enam digit dengan benar.');
        }

        $db = \Config\Database::connect();

        $dataOtp = $db->table('otp_pendaftaran')
            ->where('nik', $nik)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$dataOtp) {
            session()->remove('nik_pendaftaran_pending');

            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Data pendaftaran tidak ditemukan. Silakan daftar kembali.');
        }

        // Jika kedaluwarsa, jangan hapus data pendaftaran.
        // Pengguna masih dapat meminta OTP baru.
        if (
            empty($dataOtp['expired_email']) ||
            strtotime($dataOtp['expired_email']) <= time()
        ) {
            return redirect()->to(site_url('verifikasi-otp'))
                ->with('error', 'OTP sudah kedaluwarsa. Silakan kirim ulang OTP.');
        }

        if (
            empty($dataOtp['otp_email']) ||
            !password_verify($kodeOtp, $dataOtp['otp_email'])
        ) {
            return redirect()->back()
                ->with('error', 'Kode OTP salah. Silakan periksa kembali email kamu.');
        }

        // Memastikan descriptor wajah tersedia sebelum akun dibuat
        $descriptorTersimpan = json_decode(
            (string) ($dataOtp['face_descriptor'] ?? ''),
            true
        );

        if (
            !is_array($descriptorTersimpan) ||
            count($descriptorTersimpan) !== 128
        ) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Data verifikasi wajah tidak ditemukan. Silakan lakukan pendaftaran ulang.');
        }

        $userModel = new UserModel();
        $pesertaModel = new PesertaModel();

        if ($userModel->where('nik', $nik)->first()) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'NIK sudah terdaftar.');
        }

        if ($userModel->where('email', $dataOtp['email'])->first()) {
            return redirect()->to(site_url('daftar-akun'))
                ->with('error', 'Email sudah terdaftar.');
        }

        $db->transBegin();

        try {
            // Membuat akun peserta setelah OTP benar
            $userId = $userModel->insert([
                'nik' => $dataOtp['nik'],
                'nama' => $dataOtp['nama'],
                'email' => $dataOtp['email'],
                'no_hp' => $dataOtp['no_hp'],
                'foto_wajah' => $dataOtp['foto_wajah'],
                'face_descriptor' => $dataOtp['face_descriptor'],
                'password' => $dataOtp['password_hash'],
                'role' => 'peserta',
            ]);

            if (!$userId) {
                throw new \RuntimeException('Gagal membuat akun peserta.');
            }

            // Membuat data peserta
            if (!$pesertaModel->insert([
                'user_id' => $userId,
            ])) {
                throw new \RuntimeException('Gagal membuat data peserta.');
            }

            // Menghapus data OTP setelah akun berhasil dibuat
            $db->table('otp_pendaftaran')
                ->where('id', $dataOtp['id'])
                ->delete();

            if (!$db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            session()->remove('nik_pendaftaran_pending');

            return redirect()->to(site_url('login'))
                ->with('success', 'Akun berhasil dibuat. Silakan login.');
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Pembuatan akun peserta gagal: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Pembuatan akun gagal. Silakan coba kembali.');
        }
    }

    // Menghapus foto sementara jika pendaftaran dibatalkan atau gagal
    private function hapusFotoSementara(?string $lokasiFoto): void
    {
        if (!$lokasiFoto) {
            return;
        }

        $folderDiizinkan = 'uploads/foto_pendaftaran/';

        if (strpos($lokasiFoto, $folderDiizinkan) !== 0) {
            return;
        }

        $pathFoto = WRITEPATH . $lokasiFoto;

        if (is_file($pathFoto)) {
            unlink($pathFoto);
        }
    }
}
