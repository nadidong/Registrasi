<?php

namespace App\Controllers;

use App\Models\PesertaModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class RegistrasiUlang extends BaseController
{
    protected $db;

    private $kategoriValid = [
        'data_pribadi_kepesertaan',
        'susunan_keluarga',
        'pekerjaan',
        'rekening',
    ];

    private const BATAS_FILE = 5242880;

    private const EKSTENSI_FILE = [
        'jpg',
        'jpeg',
        'png',
        'pdf',
    ];

    private const SESSION_EMAIL_PENDING = 'registrasi_ulang_data_diri_email_pending';
    private const SESSION_EMAIL_VERIFIED = 'registrasi_ulang_data_diri_email_verified';
    private const SESSION_OTP_VERIFIED_AT = 'registrasi_ulang_data_diri_otp_verified_at';
    private const SESSION_KTP_TEMP = 'registrasi_ulang_data_diri_ktp_temp';

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // ==================================================
    // VALIDASI AKSES PESERTA
    // ==================================================

    private function cekAksesPeserta()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        return null;
    }

    private function getPeserta()
    {
        return (new PesertaModel())
            ->where('user_id', session()->get('user_id'))
            ->first();
    }

    private function waktuSekarang(): string
    {
        return (new \DateTimeImmutable(
            'now',
            new \DateTimeZone('Asia/Jakarta')
        ))->format('Y-m-d H:i:s');
    }

    // ==================================================
    // HALAMAN REGISTRASI ULANG / PERBAIKAN DATA
    // ==================================================

    public function index($id = null)
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $peserta = $this->getPeserta();

        if (!$peserta) {
            return redirect()->to(site_url('peserta/dashboard'))
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        $pengajuanLama = null;
        $dataLama = [];
        $dokumenLama = [];
        $keluargaLama = [];
        $kpjLama = [];
        $kontakLama = [];
        $pekerjaanLama = [];
        $detailPengajuan = [];

        if ($id !== null) {
            $pengajuanLama = $this->db->table('registrasi_ulang')
                ->where('id', $id)
                ->where('peserta_id', $peserta['id'])
                ->get()
                ->getRowArray();

            if (
                !$pengajuanLama ||
                $pengajuanLama['status'] !== 'perlu_perbaikan'
            ) {
                return redirect()->to(site_url('peserta/status-verifikasi'))
                    ->with(
                        'error',
                        'Pengajuan tidak ditemukan atau tidak sedang meminta perbaikan.'
                    );
            }

            $dataLama = $this->db->table('detail_data_diri')
                ->where('pengajuan_id', $id)
                ->get()
                ->getRowArray() ?? [];

            $dokumenLama = $this->db->table('dokumen_pengajuan')
                ->where('pengajuan_id', $id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            $keluargaLama = $this->db->table('susunan_keluarga')
                ->where('pengajuan_id', $id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            $kpjLama = $this->db->table('detail_kpj_pengajuan')
                ->where('pengajuan_id', $id)
                ->orderBy('nomor_urut', 'ASC')
                ->get()
                ->getResultArray();

            $kontakLama = $this->db->table('kontak_darurat_pengajuan')
                ->where('pengajuan_id', $id)
                ->get()
                ->getRowArray() ?? [];

            $pekerjaanLama = $this->db->table('data_pekerjaan')
                ->where('pengajuan_id', $id)
                ->get()
                ->getRowArray() ?? [];

            $detailPengajuan = $this->db->table('detail_pengajuan')
                ->where('registrasi_ulang_id', $id)
                ->get()
                ->getRowArray() ?? [];
        }

        $pengajuan = $this->db->table('registrasi_ulang')
            ->where('peserta_id', $peserta['id'])
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return view('peserta/registrasi_ulang', [
            'peserta' => $peserta,
            'pengajuan' => $pengajuan,
            'pengajuanLama' => $pengajuanLama,
            'dataLama' => $dataLama,
            'dokumenLama' => $dokumenLama,
            'keluargaLama' => $keluargaLama,
            'kpjLama' => $kpjLama,
            'kontakLama' => $kontakLama,
            'pekerjaanLama' => $pekerjaanLama,
            'detailPengajuan' => $detailPengajuan,
        ]);
    }

    // ==================================================
    // ENUM JENIS DOKUMEN
    // ==================================================

    private function daftarEnumDokumen(): array
    {
        $hasil = $this->db->query(
            "SHOW COLUMNS FROM `dokumen_pengajuan` LIKE 'jenis_dokumen'"
        )->getRowArray();

        if (!$hasil || empty($hasil['Type'])) {
            throw new \RuntimeException(
                'Kolom jenis_dokumen tidak ditemukan.'
            );
        }

        preg_match_all("/'([^']*)'/", $hasil['Type'], $matches);

        return $matches[1] ?? [];
    }

    private function jenisDokumen(
        string $jenis,
        array $daftarEnum
    ): string {
        $daftarPencarian = [
            'KTP' => ['KTP'],
            'KK' => ['KK'],
            'PEKERJAAN' => [
                'DOKUMEN_LAINNYA',
                'DOKUMEN LAINNYA',
                'SURAT KETERANGAN KERJA',
                'DOKUMEN PEKERJAAN',
                'LAINNYA',
            ],
            'REKENING' => [
                'BUKU_TABUNGAN',
                'BUKU TABUNGAN',
                'REKENING',
            ],
        ];

        foreach ($daftarPencarian[$jenis] ?? [] as $nama) {
            foreach ($daftarEnum as $nilaiEnum) {
                if (strcasecmp($nama, $nilaiEnum) === 0) {
                    return $nilaiEnum;
                }
            }
        }

        throw new \RuntimeException(
            'Jenis dokumen ' . $jenis .
            ' belum tersedia pada ENUM tabel dokumen_pengajuan.'
        );
    }

    // ==================================================
    // VALIDASI DAN PENYIMPANAN FILE
    // ==================================================

    private function adaFileBaru($file): bool
    {
        return $file instanceof UploadedFile &&
            $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    private function validasiFile($file): bool
    {
        return $file instanceof UploadedFile &&
            $file->isValid() &&
            !$file->hasMoved() &&
            in_array(
                strtolower($file->getExtension()),
                self::EKSTENSI_FILE,
                true
            ) &&
            $file->getSize() <= self::BATAS_FILE;
    }

    private function simpanFile(
        $file,
        string $folderUpload,
        array &$fileBaru
    ): string {
        $namaFile = $file->getRandomName();

        if (!$file->move($folderUpload, $namaFile)) {
            throw new \RuntimeException(
                'Dokumen gagal dipindahkan ke folder penyimpanan.'
            );
        }

        $fileBaru[] = $folderUpload . $namaFile;

        return $namaFile;
    }

    private function hapusFileSementara(): void
    {
        $namaFile = session()->get(self::SESSION_KTP_TEMP);

        if ($namaFile) {
            $path = WRITEPATH . 'uploads/otp_data_diri/' . basename($namaFile);

            if (is_file($path)) {
                unlink($path);
            }
        }

        session()->remove(self::SESSION_KTP_TEMP);
    }

    private function simpanDokumenTunggal(
        int $pengajuanId,
        string $jenis,
        $file,
        string $folderUpload,
        string $waktu,
        bool $modePerbaikan,
        array &$fileBaru
    ): void {
        $dokumenLama = $this->db->table('dokumen_pengajuan')
            ->where('pengajuan_id', $pengajuanId)
            ->where('jenis_dokumen', $jenis)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if (!$this->adaFileBaru($file)) {
            if (!$dokumenLama) {
                throw new \RuntimeException(
                    'Dokumen ' . $jenis . ' wajib diunggah.'
                );
            }

            return;
        }

        if (!$this->validasiFile($file)) {
            throw new \RuntimeException(
                'File tidak valid. Gunakan JPG, JPEG, PNG, atau PDF maksimal 5 MB.'
            );
        }

        $namaFile = $this->simpanFile(
            $file,
            $folderUpload,
            $fileBaru
        );

        $this->db->table('dokumen_pengajuan')->insert([
            'pengajuan_id' => $pengajuanId,
            'jenis_dokumen' => $jenis,
            'nama_file' => $namaFile,
            'created_at' => $waktu,
        ]);
    }

    // ==================================================
    // SNAPSHOT KPJ UNTUK RIWAYAT
    // ==================================================

    private function ambilSnapshotKpj(int $pengajuanId): array
    {
        $rows = $this->db->table('detail_kpj_pengajuan')
            ->where('pengajuan_id', $pengajuanId)
            ->orderBy('nomor_urut', 'ASC')
            ->get()
            ->getResultArray();

        $snapshot = [];

        foreach ($rows as $row) {
            $nomorUrut = (int) ($row['nomor_urut'] ?? 0);

            if ($nomorUrut < 1 || $nomorUrut > 3) {
                continue;
            }

            $snapshot[$nomorUrut] = [
                'nomor_urut' => $nomorUrut,
                'nomor_kpj' => $row['nomor_kpj'] ?? '',
                'nama_file' => $row['nama_file'] ?? '',
            ];
        }

        ksort($snapshot);

        return array_values($snapshot);
    }

    private function catatRiwayatKpj(
        int $pesertaId,
        int $pengajuanId,
        array $dataLama,
        array $dataBaru,
        string $waktu
    ): void {
        if (!$this->db->tableExists('riwayat_data_peserta')) {
            throw new \RuntimeException(
                'Tabel riwayat_data_peserta tidak ditemukan. Riwayat perubahan KPJ tidak dapat disimpan.'
            );
        }

        $fieldTersedia = $this->db
            ->getFieldNames('riwayat_data_peserta');

        $dataRiwayat = [
            'peserta_id' => $pesertaId,
            'registrasi_ulang_id' => $pengajuanId,
            'data_lama' => json_encode(
                [
                    'detail_kpj_pengajuan' => $dataLama,
                ],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),
            'data_baru' => json_encode(
                [
                    'detail_kpj_pengajuan' => $dataBaru,
                ],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ),
            'created_at' => $waktu,
        ];

        $dataInsert = [];

        foreach ($dataRiwayat as $field => $value) {
            if (in_array($field, $fieldTersedia, true)) {
                $dataInsert[$field] = $value;
            }
        }

        if (
            !isset($dataInsert['peserta_id']) ||
            !isset($dataInsert['data_lama']) ||
            !isset($dataInsert['data_baru'])
        ) {
            throw new \RuntimeException(
                'Struktur tabel riwayat_data_peserta tidak sesuai. Pastikan tersedia kolom peserta_id, data_lama, dan data_baru.'
            );
        }

        $this->db->table('riwayat_data_peserta')->insert($dataInsert);

        if ($this->db->affectedRows() < 1) {
            throw new \RuntimeException(
                'Riwayat perubahan KPJ gagal dicatat.'
            );
        }
    }

    // ==================================================
    // SIMPAN PENGAJUAN BARU ATAU PERBAIKAN
    // ==================================================

    public function simpan()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');

        $user = $this->db->table('users')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->back()
                ->with('error', 'Data akun peserta tidak ditemukan.');
        }

        $peserta = $this->getPeserta();

        if (!$peserta) {
            return redirect()->back()
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        $pengajuanId = (int) $this->request->getPost('pengajuan_id');
        $modePerbaikan = $pengajuanId > 0;
        $pengajuanLama = null;

        if ($modePerbaikan) {
            $pengajuanLama = $this->db->table('registrasi_ulang')
                ->where('id', $pengajuanId)
                ->where('peserta_id', $peserta['id'])
                ->get()
                ->getRowArray();

            if (
                !$pengajuanLama ||
                $pengajuanLama['status'] !== 'perlu_perbaikan'
            ) {
                return redirect()->to(site_url('peserta/status-verifikasi'))
                    ->with(
                        'error',
                        'Pengajuan tidak dapat diperbaiki. Silakan periksa status pengajuan.'
                    );
            }
        }

        // ==================================================
        // 1. VALIDASI KATEGORI
        // ==================================================

        $kategori = $this->request->getPost('kategori');

        if (!is_array($kategori) || empty($kategori)) {
            return redirect()->back()->withInput()
                ->with('error', 'Pilih minimal satu kategori perubahan data.');
        }

        $kategori = array_values(array_unique($kategori));

        foreach ($kategori as $item) {
            if (!in_array($item, $this->kategoriValid, true)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Kategori pengajuan tidak valid.');
            }
        }

        $pilihDataPribadi = in_array('data_pribadi_kepesertaan', $kategori, true);
        $pilihKeluarga = in_array('susunan_keluarga', $kategori, true);
        $pilihPekerjaan = in_array('pekerjaan', $kategori, true);
        $pilihRekening = in_array('rekening', $kategori, true);

        $dataDiri = [];
        $dataKontak = [];
        $dataKeluarga = [];
        $dataPekerjaan = [];
        $dataRekening = [];
        $dataKPJ = [];

        // ==================================================
        // 2. DATA PRIBADI DAN KEPESERTAAN
        // OTP HANYA DIWAJIBKAN JIKA KATEGORI INI DIPILIH
        // ==================================================

        if ($pilihDataPribadi) {
            $dataDiri = [
                'nik' => trim((string) $this->request->getPost('nik')),
                'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
                'tempat_lahir' => trim((string) $this->request->getPost('tempat_lahir')),
                'tanggal_lahir' => trim((string) $this->request->getPost('tanggal_lahir')),
                'nama_ibu_kandung' => trim((string) $this->request->getPost('nama_ibu_kandung')),
                'no_hp' => trim((string) $this->request->getPost('no_hp')),
                'email' => strtolower(trim((string) $this->request->getPost('email'))),
                'alamat_ktp' => trim((string) $this->request->getPost('alamat_ktp')),
                'domisili' => trim((string) $this->request->getPost('domisili')),
            ];

            if (
                !preg_match('/^[0-9]{16}$/', $dataDiri['nik']) ||
                in_array('', $dataDiri, true) ||
                !filter_var($dataDiri['email'], FILTER_VALIDATE_EMAIL)
            ) {
                return redirect()->back()->withInput()
                    ->with('error', 'Lengkapi data diri dan pastikan NIK serta email benar.');
            }

            $emailLama = strtolower(trim($user['email'] ?? ''));

            if ($dataDiri['email'] !== $emailLama) {
                $emailDipakai = $this->db->table('users')
                    ->where('email', $dataDiri['email'])
                    ->where('id !=', $userId)
                    ->countAllResults();

                if ($emailDipakai > 0) {
                    return redirect()->back()->withInput()
                        ->with('error', 'Email tersebut sudah digunakan oleh akun lain.');
                }
            }

            $emailTerverifikasi = strtolower(trim((string) session()->get(
                self::SESSION_EMAIL_VERIFIED
            )));

            $waktuVerifikasiOtp = (int) session()->get(
                self::SESSION_OTP_VERIFIED_AT
            );

            if (
                $emailTerverifikasi !== $dataDiri['email'] ||
                !$waktuVerifikasiOtp ||
                (time() - $waktuVerifikasiOtp) > 1800
            ) {
                return redirect()->back()->withInput()
                    ->with(
                        'error',
                        'Verifikasi OTP Data Diri belum berhasil atau sudah kedaluwarsa. Silakan verifikasi kembali.'
                    );
            }

            $dataKontak = [
                'nama' => trim((string) $this->request->getPost('kontak_nama')),
                'hubungan' => trim((string) $this->request->getPost('kontak_hubungan')),
                'alamat' => trim((string) $this->request->getPost('kontak_alamat')),
                'no_hp' => trim((string) $this->request->getPost('kontak_no_hp')),
                'email' => trim((string) $this->request->getPost('kontak_email')),
            ];

            if (
                $dataKontak['nama'] === '' ||
                $dataKontak['hubungan'] === '' ||
                $dataKontak['alamat'] === '' ||
                $dataKontak['no_hp'] === ''
            ) {
                return redirect()->back()->withInput()
                    ->with('error', 'Lengkapi data kontak darurat.');
            }
        }

        // ==================================================
        // 3. SUSUNAN KELUARGA
        // ==================================================

        $noKK = '';

        if ($pilihKeluarga) {
            $noKK = trim((string) $this->request->getPost('no_kk'));
            $keluarga = $this->request->getPost('keluarga');

            if (!preg_match('/^[0-9]{16}$/', $noKK)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Nomor KK harus terdiri dari 16 angka.');
            }

            if (!is_array($keluarga) || empty($keluarga)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Tambahkan minimal satu anggota keluarga.');
            }

            foreach ($keluarga as $anggota) {
                $baris = [
                    'hubungan' => trim((string) ($anggota['hubungan'] ?? '')),
                    'nama' => trim((string) ($anggota['nama'] ?? '')),
                    'nik' => trim((string) ($anggota['nik'] ?? '')),
                    'tempat_lahir' => trim((string) ($anggota['tempat_lahir'] ?? '')),
                    'tanggal_lahir' => trim((string) ($anggota['tanggal_lahir'] ?? '')),
                    'jenis_kelamin' => trim((string) ($anggota['jenis_kelamin'] ?? '')),
                    'no_hp' => trim((string) ($anggota['no_hp'] ?? '')),
                    'email' => trim((string) ($anggota['email'] ?? '')),
                ];

                if (
                    $baris['hubungan'] === '' ||
                    $baris['nama'] === '' ||
                    !preg_match('/^[0-9]{16}$/', $baris['nik']) ||
                    $baris['tempat_lahir'] === '' ||
                    $baris['tanggal_lahir'] === '' ||
                    !in_array($baris['jenis_kelamin'], ['Laki-laki', 'Perempuan'], true) ||
                    $baris['no_hp'] === ''
                ) {
                    return redirect()->back()->withInput()
                        ->with(
                            'error',
                            'Lengkapi seluruh data anggota keluarga. NIK setiap anggota keluarga wajib terdiri dari 16 angka.'
                        );
                }

                $dataKeluarga[] = $baris;
            }
        }

        // ==================================================
        // 4. DATA PEKERJAAN
        // ==================================================

        if ($pilihPekerjaan) {
            $dataPekerjaan = [
                'status_pekerjaan' => trim((string) $this->request->getPost('status_pekerjaan')),
                'nama_perusahaan' => trim((string) $this->request->getPost('nama_perusahaan')),
                'jabatan' => trim((string) $this->request->getPost('jabatan')),
                'alamat_perusahaan' => trim((string) $this->request->getPost('alamat_perusahaan')),
                'no_telp_perusahaan' => trim((string) $this->request->getPost('no_telp_perusahaan')),
            ];

            if (!in_array(
                $dataPekerjaan['status_pekerjaan'],
                ['Aktif', 'Tidak Aktif', 'Mandiri'],
                true
            )) {
                return redirect()->back()->withInput()
                    ->with('error', 'Pilih status pekerjaan yang tersedia.');
            }
        }

        // ==================================================
        // 5. DATA REKENING BANK
        // ==================================================

        if ($pilihRekening) {
            $dataRekening = [
                'nama_pemilik_rekening' => trim((string) $this->request->getPost('nama_pemilik_rekening')),
                'nama_bank' => trim((string) $this->request->getPost('nama_bank')),
                'nomor_rekening' => trim((string) $this->request->getPost('nomor_rekening')),
            ];

            if (in_array('', $dataRekening, true)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Lengkapi informasi rekening bank.');
            }
        }

        // ==================================================
        // 6. VALIDASI KPJ 1, KPJ 2, DAN KPJ 3
        // ==================================================

        if ($pilihDataPribadi) {
            $nomorKpj = $this->request->getPost('nomor_kpj');
            $nomorKpj = is_array($nomorKpj) ? $nomorKpj : [];

            $fileKpjSemua = $this->request->getFileMultiple('dokumen_kpj');
            $fileKpjSemua = is_array($fileKpjSemua) ? $fileKpjSemua : [];

            $kpjLama = [];

            if ($modePerbaikan) {
                $kpjLama = $this->db->table('detail_kpj_pengajuan')
                    ->where('pengajuan_id', $pengajuanId)
                    ->orderBy('nomor_urut', 'ASC')
                    ->get()
                    ->getResultArray();
            }

            $kpjLamaPerUrut = [];

            foreach ($kpjLama as $lama) {
                $nomorUrutLama = (int) ($lama['nomor_urut'] ?? 0);

                if ($nomorUrutLama >= 1 && $nomorUrutLama <= 3) {
                    $kpjLamaPerUrut[$nomorUrutLama] = $lama;
                }
            }

            $semuaIndeksKpj = array_unique(array_merge(
                array_keys($nomorKpj),
                array_keys($fileKpjSemua)
            ));

            foreach ($semuaIndeksKpj as $indeks) {
                if ((int) $indeks <= 3) {
                    continue;
                }

                $nomorTambahan = trim(
                    (string) ($nomorKpj[$indeks] ?? '')
                );

                $fileTambahan = $fileKpjSemua[$indeks] ?? null;

                if (
                    $nomorTambahan !== '' ||
                    $this->adaFileBaru($fileTambahan)
                ) {
                    return redirect()->back()->withInput()
                        ->with(
                            'error',
                            'Peserta hanya dapat memiliki KPJ 1, KPJ 2, dan KPJ 3.'
                        );
                }
            }

            for ($i = 1; $i <= 3; $i++) {
                $nomor = trim(
                    (string) ($nomorKpj[$i] ?? '')
                );

                $file = $this->request->getFile(
                    'dokumen_kpj.' . $i
                );

                $nomorUrut = $i;
                $adaNomor = $nomor !== '';
                $adaFile = $this->adaFileBaru($file);

                $kpjSebelumnya = $kpjLamaPerUrut[$nomorUrut] ?? null;

                if (!$adaNomor && !$adaFile) {
                    continue;
                }

                if (!$adaNomor) {
                    return redirect()->back()->withInput()
                        ->with(
                            'error',
                            'Nomor KPJ wajib diisi jika dokumen KPJ pada slot tersebut diunggah.'
                        );
                }

                if (!$adaFile && !$kpjSebelumnya) {
                    return redirect()->back()->withInput()
                        ->with(
                            'error',
                            'Dokumen wajib diunggah untuk nomor KPJ yang baru.'
                        );
                }

                if ($adaFile && !$this->validasiFile($file)) {
                    return redirect()->back()->withInput()
                        ->with(
                            'error',
                            'Dokumen KPJ tidak valid. Gunakan JPG, JPEG, PNG, atau PDF maksimal 5 MB.'
                        );
                }

                $nomorLama = trim(
                    (string) ($kpjSebelumnya['nomor_kpj'] ?? '')
                );

                $fileLama = $kpjSebelumnya['nama_file'] ?? null;

                $dataKPJ[] = [
                    'nomor_urut' => $nomorUrut,
                    'nomor_kpj' => $nomor,
                    'file' => $adaFile ? $file : null,
                    'file_lama' => $fileLama,
                    'nomor_lama' => $nomorLama,
                    'berubah' => (
                        $nomor !== $nomorLama ||
                        $adaFile ||
                        !$kpjSebelumnya
                    ),
                ];
            }

            $ringkasanKpj = [];

            for ($i = 1; $i <= 3; $i++) {
                $ringkasanKpj[$i] = [
                    'nomor_terisi' => trim(
                        (string) ($nomorKpj[$i] ?? '')
                    ) !== '',
                    'file_terunggah' => $this->adaFileBaru(
                        $this->request->getFile('dokumen_kpj.' . $i)
                    ),
                ];
            }

            log_message(
                'debug',
                'PEMERIKSAAN SLOT KPJ: ' . json_encode($ringkasanKpj)
            );
        }

        // ==================================================
        // 7. PERSIAPAN DOKUMEN
        // ==================================================

        try {
            $daftarEnum = $this->daftarEnumDokumen();
            $aturanDokumen = [];

            if ($pilihDataPribadi) {
                $aturanDokumen[] = [
                    'field' => 'dokumen_ktp',
                    'jenis' => 'KTP',
                ];
            }

            if ($pilihKeluarga) {
                $aturanDokumen[] = [
                    'field' => 'dokumen_kk',
                    'jenis' => 'KK',
                ];
            }

            if ($pilihPekerjaan) {
                $aturanDokumen[] = [
                    'field' => 'dokumen_lainnya',
                    'jenis' => 'PEKERJAAN',
                ];
            }

            if ($pilihRekening) {
                $aturanDokumen[] = [
                    'field' => 'dokumen_buku_tabungan',
                    'jenis' => 'REKENING',
                ];
            }

            $jenisDokumenSiap = [];

            foreach ($aturanDokumen as $aturan) {
                $jenisDokumenSiap[] = [
                    'field' => $aturan['field'],
                    'jenis' => $this->jenisDokumen(
                        $aturan['jenis'],
                        $daftarEnum
                    ),
                    'file' => $this->request->getFile($aturan['field']),
                ];
            }
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()
                ->with('error', $e->getMessage());
        }

        // ==================================================
        // 8. PERSIAPAN FOLDER UPLOAD
        // ==================================================

        $folderUpload = WRITEPATH . 'uploads/dokumen_pengajuan/';

        if (!is_dir($folderUpload)) {
            if (!mkdir($folderUpload, 0775, true) && !is_dir($folderUpload)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Folder penyimpanan dokumen tidak dapat dibuat.');
            }
        }

        $fileBaru = [];
        $db = $this->db;

        $db->transBegin();

        try {
            $waktu = $this->waktuSekarang();

            $namaKategori = [
                'data_pribadi_kepesertaan' => 'Data Pribadi dan Kepesertaan',
                'susunan_keluarga' => 'Susunan Keluarga',
                'pekerjaan' => 'Data Pekerjaan',
                'rekening' => 'Rekening Bank',
            ];

            $kategoriLabel = [];

            foreach ($kategori as $item) {
                $kategoriLabel[] = $namaKategori[$item];
            }

            // ==================================================
            // 9. DATA PENGAJUAN UTAMA
            // ==================================================

            if ($modePerbaikan) {
                $statusSebelumnya = $pengajuanLama['status'];
                $statusBaru = 'menunggu';

                $db->table('registrasi_ulang')
                    ->where('id', $pengajuanId)
                    ->where('peserta_id', $peserta['id'])
                    ->update([
                        'jenis_pengajuan' => implode(', ', $kategoriLabel),
                        'keterangan' => trim((string) $this->request->getPost('keterangan')),
                        'tanggal_pengajuan' => $waktu,
                        'status' => $statusBaru,
                        'updated_at' => $waktu,
                    ]);
            } else {
                $statusSebelumnya = null;
                $statusBaru = 'menunggu';

                $db->table('registrasi_ulang')->insert([
                    'peserta_id' => $peserta['id'],
                    'jenis_pengajuan' => implode(', ', $kategoriLabel),
                    'keterangan' => trim((string) $this->request->getPost('keterangan')),
                    'tanggal_pengajuan' => $waktu,
                    'status' => $statusBaru,
                    'created_at' => $waktu,
                    'updated_at' => $waktu,
                ]);

                $pengajuanId = $db->insertID();

                if (!$pengajuanId) {
                    throw new \RuntimeException(
                        'Pengajuan utama gagal disimpan.'
                    );
                }
            }

            // ==================================================
            // 10. DETAIL DATA DIRI
            // ==================================================

            if ($pilihDataPribadi || $pilihKeluarga) {
                $detailDiri = [
                    'pengajuan_id' => $pengajuanId,
                ];

                if ($pilihDataPribadi) {
                    $detailDiri = array_merge($detailDiri, [
                        'nik' => $dataDiri['nik'],
                        'nama_lengkap' => $dataDiri['nama_lengkap'],
                        'tempat_lahir' => $dataDiri['tempat_lahir'],
                        'tanggal_lahir' => $dataDiri['tanggal_lahir'],
                        'nama_ibu_kandung' => $dataDiri['nama_ibu_kandung'],
                        'no_hp' => $dataDiri['no_hp'],
                        'alamat_ktp' => $dataDiri['alamat_ktp'],
                        'domisili' => $dataDiri['domisili'],
                    ]);
                }

                if ($pilihKeluarga) {
                    $detailDiri['no_kk'] = $noKK;
                }

                $adaDetailDiri = $db->table('detail_data_diri')
                    ->where('pengajuan_id', $pengajuanId)
                    ->countAllResults();

                if ($adaDetailDiri) {
                    $db->table('detail_data_diri')
                        ->where('pengajuan_id', $pengajuanId)
                        ->update($detailDiri);
                } else {
                    $detailDiri['created_at'] = $waktu;
                    $db->table('detail_data_diri')->insert($detailDiri);
                }
            }

            // ==================================================
            // 11. SUSUNAN KELUARGA
            // ==================================================

            if ($pilihKeluarga) {
                $db->table('susunan_keluarga')
                    ->where('pengajuan_id', $pengajuanId)
                    ->delete();

                foreach ($dataKeluarga as $anggota) {
                    $anggota['pengajuan_id'] = $pengajuanId;
                    $anggota['email'] = $anggota['email'] ?: null;
                    $anggota['created_at'] = $waktu;

                    $db->table('susunan_keluarga')->insert($anggota);
                }
            }

            // ==================================================
            // 12. KONTAK DARURAT
            // ==================================================

            if ($pilihDataPribadi) {
                $dataKontak['pengajuan_id'] = $pengajuanId;
                $dataKontak['email'] = $dataKontak['email'] ?: null;

                $adaKontak = $db->table('kontak_darurat_pengajuan')
                    ->where('pengajuan_id', $pengajuanId)
                    ->countAllResults();

                if ($adaKontak) {
                    $db->table('kontak_darurat_pengajuan')
                        ->where('pengajuan_id', $pengajuanId)
                        ->update($dataKontak);
                } else {
                    $dataKontak['created_at'] = $waktu;

                    $db->table('kontak_darurat_pengajuan')
                        ->insert($dataKontak);
                }
            }

            // ==================================================
            // 13. DATA PEKERJAAN DAN REKENING
            // ==================================================

            if ($pilihPekerjaan || $pilihRekening) {
                $dataGabungan = [
                    'pengajuan_id' => $pengajuanId,
                ];

                if ($pilihPekerjaan) {
                    $dataGabungan = array_merge($dataGabungan, $dataPekerjaan);
                }

                if ($pilihRekening) {
                    $dataGabungan = array_merge($dataGabungan, $dataRekening);
                }

                $adaPekerjaan = $db->table('data_pekerjaan')
                    ->where('pengajuan_id', $pengajuanId)
                    ->countAllResults();

                if ($adaPekerjaan) {
                    $db->table('data_pekerjaan')
                        ->where('pengajuan_id', $pengajuanId)
                        ->update($dataGabungan);
                } else {
                    $dataGabungan['created_at'] = $waktu;
                    $db->table('data_pekerjaan')->insert($dataGabungan);
                }
            }

            // ==================================================
            // 14. DETAIL PERUBAHAN DATA
            // ==================================================

            $dataDetailPengajuan = [];

            if ($pilihDataPribadi) {
                $dataDetailPengajuan = array_merge(
                    $dataDetailPengajuan,
                    [
                        'alamat_baru' => $dataDiri['domisili'],
                        'no_hp_baru' => $dataDiri['no_hp'],
                        'email_baru' => $dataDiri['email'],
                        'nama_kontak_baru' => $dataKontak['nama'],
                        'hubungan_baru' => $dataKontak['hubungan'],
                        'no_hp_darurat_baru' => $dataKontak['no_hp'],
                        'email_darurat_baru' => $dataKontak['email'] ?: null,
                    ]
                );
            }

            if (!empty($dataDetailPengajuan)) {
                $adaDetailPengajuan = $db->table('detail_pengajuan')
                    ->where('registrasi_ulang_id', $pengajuanId)
                    ->countAllResults();

                if ($adaDetailPengajuan) {
                    $db->table('detail_pengajuan')
                        ->where('registrasi_ulang_id', $pengajuanId)
                        ->update($dataDetailPengajuan);
                } else {
                    $dataDetailPengajuan['registrasi_ulang_id'] = $pengajuanId;
                    $dataDetailPengajuan['created_at'] = $waktu;

                    $db->table('detail_pengajuan')
                        ->insert($dataDetailPengajuan);
                }
            }

            // ==================================================
            // 15. DOKUMEN KTP, KK, PEKERJAAN, DAN REKENING
            // ==================================================

            foreach ($jenisDokumenSiap as $dokumen) {
                $fileDokumen = $dokumen['file'];

                if (
                    $dokumen['field'] === 'dokumen_ktp' &&
                    !$this->adaFileBaru($fileDokumen)
                ) {
                    $namaTemp = session()->get(self::SESSION_KTP_TEMP);
                    $pathTemp = $namaTemp
                        ? WRITEPATH . 'uploads/otp_data_diri/' . basename($namaTemp)
                        : null;

                    if ($pathTemp && is_file($pathTemp)) {
                        $fileDokumen = new UploadedFile(
                            $pathTemp,
                            basename($namaTemp),
                            mime_content_type($pathTemp) ?: 'application/octet-stream',
                            filesize($pathTemp),
                            UPLOAD_ERR_OK
                        );
                    }
                }

                $this->simpanDokumenTunggal(
                    $pengajuanId,
                    $dokumen['jenis'],
                    $fileDokumen,
                    $folderUpload,
                    $waktu,
                    $modePerbaikan,
                    $fileBaru
                );
            }

            // ==================================================
            // 16. SIMPAN KPJ PER SLOT + RIWAYAT PERUBAHAN
            // ==================================================

            if ($pilihDataPribadi && !empty($dataKPJ)) {
                $snapshotKpjLama = $this->ambilSnapshotKpj($pengajuanId);

                foreach ($dataKPJ as $kpj) {
                    if (empty($kpj['berubah'])) {
                        continue;
                    }

                    $nomorUrut = (int) $kpj['nomor_urut'];

                    if ($nomorUrut < 1 || $nomorUrut > 3) {
                        throw new \RuntimeException(
                            'Nomor urut KPJ tidak valid.'
                        );
                    }

                    $namaFile = $kpj['file_lama'];

                    if ($kpj['file'] instanceof UploadedFile) {
                        $namaFile = $this->simpanFile(
                            $kpj['file'],
                            $folderUpload,
                            $fileBaru
                        );
                    }

                    if (!$namaFile) {
                        throw new \RuntimeException(
                            'Dokumen KPJ ' . $nomorUrut . ' belum tersedia.'
                        );
                    }

                    $barisKpjAda = $db->table('detail_kpj_pengajuan')
                        ->where('pengajuan_id', $pengajuanId)
                        ->where('nomor_urut', $nomorUrut)
                        ->get()
                        ->getRowArray();

                    $dataKpjSimpan = [
                        'nomor_kpj' => $kpj['nomor_kpj'],
                        'nama_file' => $namaFile,
                    ];

                    if ($barisKpjAda) {
                        $db->table('detail_kpj_pengajuan')
                            ->where('pengajuan_id', $pengajuanId)
                            ->where('nomor_urut', $nomorUrut)
                            ->update($dataKpjSimpan);
                    } else {
                        $dataKpjSimpan['pengajuan_id'] = $pengajuanId;
                        $dataKpjSimpan['nomor_urut'] = $nomorUrut;
                        $dataKpjSimpan['created_at'] = $waktu;

                        $db->table('detail_kpj_pengajuan')
                            ->insert($dataKpjSimpan);
                    }
                }

                $snapshotKpjBaru = $this->ambilSnapshotKpj($pengajuanId);

                if ($snapshotKpjLama !== $snapshotKpjBaru) {
                    $this->catatRiwayatKpj(
                        (int) $peserta['id'],
                        $pengajuanId,
                        $snapshotKpjLama,
                        $snapshotKpjBaru,
                        $waktu
                    );
                }
            }

            // ==================================================
            // 17. PERBARUI EMAIL AKUN SETELAH OTP TERVERIFIKASI
            // ==================================================

            if ($pilihDataPribadi) {
                $emailBerhasilDiperbarui = $db->table('users')
                    ->where('id', $userId)
                    ->update([
                        'email' => $dataDiri['email'],
                    ]);

                if ($emailBerhasilDiperbarui === false) {
                    throw new \RuntimeException(
                        'Email akun gagal diperbarui.'
                    );
                }
            }

            // ==================================================
            // 18. RIWAYAT STATUS
            // ==================================================

            $db->table('riwayat_status')->insert([
                'registrasi_ulang_id' => $pengajuanId,
                'status_sebelumnya' => $statusSebelumnya,
                'status_baru' => $statusBaru,
                'catatan' => $modePerbaikan
                    ? 'Peserta mengirimkan perbaikan data.'
                    : 'Pengajuan registrasi ulang dibuat.',
                'petugas_id' => null,
                'created_at' => $waktu,
            ]);

            // ==================================================
            // 19. SELESAIKAN TRANSAKSI
            // ==================================================

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Terdapat data yang gagal disimpan.'
                );
            }

            $db->transCommit();

            $this->hapusFileSementara();

            session()->remove([
                self::SESSION_EMAIL_PENDING,
                self::SESSION_EMAIL_VERIFIED,
                self::SESSION_OTP_VERIFIED_AT,
            ]);

            if ($modePerbaikan) {
                return redirect()->to(site_url('peserta/status-verifikasi'))
                    ->with(
                        'success',
                        'Perbaikan berhasil dikirim. Pengajuan yang sama kembali menunggu pemeriksaan petugas.'
                    );
            }

            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with(
                    'success',
                    'Pengajuan berhasil dikirim dan menunggu verifikasi petugas.'
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            foreach ($fileBaru as $pathFile) {
                if (is_file($pathFile)) {
                    unlink($pathFile);
                }
            }

            log_message(
                'error',
                'Gagal menyimpan pengajuan registrasi ulang: ' . $e->getMessage()
            );

            return redirect()->back()->withInput()
                ->with(
                    'error',
                    'Pengajuan gagal disimpan. Silakan periksa kembali data dan dokumen.'
                );
        }
    }

    // ==================================================
    // KIRIM OTP SETELAH TOMBOL KIRIM PENGAJUAN DIKLIK
    // OTP HANYA UNTUK KATEGORI DATA PRIBADI DAN KEPESERTAAN
    // ==================================================

    public function kirimOtpDataDiri()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi peserta tidak ditemukan. Silakan login kembali.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $userId = (int) session()->get('user_id');
        $user = $this->db->table('users')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data akun peserta tidak ditemukan.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $kategori = $this->request->getPost('kategori');
        $kategori = is_array($kategori) ? $kategori : [];

        $perluDataDiri = in_array(
            'data_pribadi_kepesertaan',
            $kategori,
            true
        );

        // Kategori selain Data Pribadi dan Kepesertaan
        // tidak memerlukan OTP. Proses pengajuan dilanjutkan
        // melalui submit formulir biasa dari halaman peserta.
        if (!$perluDataDiri) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'success' => false,
                    'otpRequired' => false,
                    'message' => 'OTP hanya diperlukan untuk kategori Data Pribadi dan Kepesertaan.',
                    'csrfHash' => csrf_hash(),
                ]);
        }

        $namaTemp = null;
        $adaFileKtpBaru = false;

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $nik = trim((string) $this->request->getPost('nik'));
        $nama = trim((string) $this->request->getPost('nama_lengkap'));
        $tempatLahir = trim((string) $this->request->getPost('tempat_lahir'));
        $tanggalLahir = trim((string) $this->request->getPost('tanggal_lahir'));
        $namaIbu = trim((string) $this->request->getPost('nama_ibu_kandung'));
        $noHp = trim((string) $this->request->getPost('no_hp'));
        $alamatKtp = trim((string) $this->request->getPost('alamat_ktp'));
        $domisili = trim((string) $this->request->getPost('domisili'));

        if (
            !preg_match('/^[0-9]{16}$/', $nik) ||
            $nama === '' ||
            $tempatLahir === '' ||
            $tanggalLahir === '' ||
            $namaIbu === '' ||
            $noHp === '' ||
            $alamatKtp === '' ||
            $domisili === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Lengkapi seluruh Data Diri dan pastikan NIK serta email benar.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $emailDipakai = $this->db->table('users')
            ->where('email', $email)
            ->where('id !=', $userId)
            ->countAllResults();

        if ($emailDipakai > 0) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Email tersebut sudah digunakan oleh akun lain.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $fileKtp = $this->request->getFile('dokumen_ktp');
        $adaFileKtpBaru = $this->adaFileBaru($fileKtp);
        $pengajuanId = (int) $this->request->getPost('pengajuan_id');
        $dokumenKtpLama = null;

        if (!$adaFileKtpBaru && $pengajuanId > 0) {
            $peserta = $this->getPeserta();

            $pengajuanPerbaikan = $peserta
                ? $this->db->table('registrasi_ulang')
                    ->where('id', $pengajuanId)
                    ->where('peserta_id', $peserta['id'])
                    ->where('status', 'perlu_perbaikan')
                    ->get()
                    ->getRowArray()
                : null;

            if ($pengajuanPerbaikan) {
                $dokumenKtpLama = $this->db->table('dokumen_pengajuan')
                    ->where('pengajuan_id', $pengajuanId)
                    ->where('jenis_dokumen', 'KTP')
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();
            }
        }

        if (
            ($adaFileKtpBaru && !$this->validasiFile($fileKtp)) ||
            (!$adaFileKtpBaru && !$dokumenKtpLama)
        ) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Unggah KTP yang valid dengan format JPG, JPEG, PNG, atau PDF maksimal 5 MB. Pada perbaikan data, KTP lama dapat digunakan jika sudah tersimpan.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        // Tidak ada blok ELSE untuk kategori lain.
        // Jika sampai di sini, kategori Data Pribadi memang dipilih.

        $this->hapusFileSementara();

        if ($adaFileKtpBaru) {
            $folderTemp = WRITEPATH . 'uploads/otp_data_diri/';

            if (!is_dir($folderTemp)) {
                if (!mkdir($folderTemp, 0775, true) && !is_dir($folderTemp)) {
                    return $this->response->setStatusCode(500)->setJSON([
                        'success' => false,
                        'message' => 'Folder penyimpanan sementara tidak dapat dibuat.',
                        'csrfHash' => csrf_hash(),
                    ]);
                }
            }

            $namaTemp = $fileKtp->getRandomName();

            if (!$fileKtp->move($folderTemp, $namaTemp)) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'KTP gagal disimpan sementara. Silakan coba kembali.',
                    'csrfHash' => csrf_hash(),
                ]);
            }
        }

        $berhasil = $this->buatDanKirimOtpEmail(
            $userId,
            $email,
            $user['nama'] ?? 'Peserta'
        );

        if (!$berhasil) {
            if ($namaTemp) {
                $pathTemp = WRITEPATH . 'uploads/otp_data_diri/' . basename($namaTemp);

                if (is_file($pathTemp)) {
                    unlink($pathTemp);
                }
            }

            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => 'OTP gagal dikirim. Periksa koneksi email lalu coba kembali.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        session()->set([
            self::SESSION_EMAIL_PENDING => $email,
        ]);

        if ($namaTemp) {
            session()->set(self::SESSION_KTP_TEMP, $namaTemp);
        } else {
            session()->remove(self::SESSION_KTP_TEMP);
        }

        session()->remove([
            self::SESSION_EMAIL_VERIFIED,
            self::SESSION_OTP_VERIFIED_AT,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'email' => $email,
            'message' => 'Kode OTP berhasil dikirim. Periksa kotak masuk atau folder spam pada email kamu.',
            'csrfHash' => csrf_hash(),
        ]);
    }

    // ==================================================
    // VERIFIKASI OTP DATA DIRI
    // ==================================================

    public function verifikasiOtpDataDiri()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Sesi peserta tidak ditemukan. Silakan login kembali.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $userId = (int) session()->get('user_id');

        $emailPending = strtolower(trim((string) session()->get(
            self::SESSION_EMAIL_PENDING
        )));

        $emailForm = strtolower(trim((string) $this->request->getPost('email')));
        $kodeOtp = trim((string) $this->request->getPost('otp'));

        if (!$emailPending || $emailPending !== $emailForm) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Email berubah. Kirim ulang OTP untuk email yang terbaru.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if (!preg_match('/^[0-9]{6}$/', $kodeOtp)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Masukkan kode OTP enam digit.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $dataOtp = $this->db->table('email_change_otps')
            ->where('user_id', $userId)
            ->where('email_baru', $emailPending)
            ->get()
            ->getRowArray();

        if (!$dataOtp) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'OTP tidak ditemukan atau sudah digunakan. Silakan kirim ulang.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if ((int) $dataOtp['attempts'] >= 5) {
            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Batas percobaan OTP habis. Silakan kirim ulang OTP.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $zonaWaktu = new \DateTimeZone('Asia/Jakarta');
        $sekarang = new \DateTimeImmutable('now', $zonaWaktu);
        $kedaluwarsa = new \DateTimeImmutable(
            $dataOtp['expires_at'],
            $zonaWaktu
        );

        if ($sekarang > $kedaluwarsa) {
            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.',
                'csrfHash' => csrf_hash(),
            ]);
        }

        if (
            empty($dataOtp['otp_hash']) ||
            !password_verify($kodeOtp, $dataOtp['otp_hash'])
        ) {
            $percobaan = (int) $dataOtp['attempts'] + 1;

            if ($percobaan >= 5) {
                $this->db->table('email_change_otps')
                    ->where('id', $dataOtp['id'])
                    ->delete();

                $pesan = 'Kode OTP salah. Batas lima percobaan habis. Silakan kirim ulang.';
            } else {
                $this->db->table('email_change_otps')
                    ->where('id', $dataOtp['id'])
                    ->update([
                        'attempts' => $percobaan,
                    ]);

                $pesan = 'Kode OTP salah. Sisa percobaan: ' .
                    (5 - $percobaan) . ' kali.';
            }

            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'message' => $pesan,
                'csrfHash' => csrf_hash(),
            ]);
        }

        $this->db->table('email_change_otps')
            ->where('id', $dataOtp['id'])
            ->delete();

        session()->set([
            self::SESSION_EMAIL_VERIFIED => $emailPending,
            self::SESSION_OTP_VERIFIED_AT => time(),
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Email berhasil diverifikasi. Silakan lanjutkan pengisian formulir.',
            'csrfHash' => csrf_hash(),
        ]);
    }

    // ==================================================
    // MEMBUAT DAN MENGIRIM OTP EMAIL
    // ==================================================

    private function buatDanKirimOtpEmail(
        int $userId,
        string $emailBaru,
        string $nama
    ): bool {
        try {
            $waktuSekarang = new \DateTimeImmutable(
                'now',
                new \DateTimeZone('Asia/Jakarta')
            );

            $kodeOtp = (string) random_int(100000, 999999);
            $otpHash = password_hash($kodeOtp, PASSWORD_DEFAULT);

            $expired = $waktuSekarang
                ->modify('+5 minutes')
                ->format('Y-m-d H:i:s');

            $this->db->table('email_change_otps')
                ->where('user_id', $userId)
                ->delete();

            $this->db->table('email_change_otps')->insert([
                'user_id' => $userId,
                'email_baru' => $emailBaru,
                'otp_hash' => $otpHash,
                'expires_at' => $expired,
                'attempts' => 0,
                'created_at' => $waktuSekarang->format('Y-m-d H:i:s'),
            ]);

            $emailService = \Config\Services::email();

            $emailService->clear(true);
            $emailService->setMailType('html');
            $emailService->setTo($emailBaru);
            $emailService->setSubject(
                'Kode OTP Verifikasi Data Diri BPJAMSOSTEK'
            );

            $emailService->setMessage(
                '<h2>Verifikasi Email Data Diri</h2>
                <p>Halo ' . esc($nama) . ',</p>
                <p>Gunakan kode OTP berikut untuk memverifikasi alamat email yang kamu masukkan pada formulir Registrasi Ulang BPJAMSOSTEK:</p>
                <h1 style="letter-spacing:8px;">' . esc($kodeOtp) . '</h1>
                <p>Kode OTP berlaku selama <b>5 menit</b>.</p>
                <p>Jangan berikan kode ini kepada siapa pun.</p>
                <p>Jika kamu tidak merasa melakukan proses ini, abaikan pesan ini.</p>'
            );

            if (!$emailService->send()) {
                log_message(
                    'error',
                    'Pengiriman OTP gagal: ' .
                    $emailService->printDebugger(['headers'])
                );

                $this->db->table('email_change_otps')
                    ->where('user_id', $userId)
                    ->delete();

                return false;
            }

            return true;

        } catch (\Throwable $e) {
            log_message(
                'error',
                'Kesalahan proses OTP: ' . $e->getMessage()
            );

            try {
                $this->db->table('email_change_otps')
                    ->where('user_id', $userId)
                    ->delete();
            } catch (\Throwable $ignored) {
                log_message(
                    'error',
                    'Gagal menghapus OTP: ' . $ignored->getMessage()
                );
            }

            return false;
        }
    }

    // ==================================================
    // HALAMAN VERIFIKASI OTP PERUBAHAN EMAIL AKUN
    // ==================================================

    public function formVerifikasiEmail()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');
        $pendingUserId = (int) session()->get('email_change_pending_user_id');
        $emailBaru = session()->get('email_change_pending_email');

        if (
            !$pendingUserId ||
            $pendingUserId !== $userId ||
            !$emailBaru
        ) {
            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with(
                    'error',
                    'Tidak ada proses perubahan email yang perlu diverifikasi.'
                );
        }

        return view('peserta/verifikasi_otp_email', [
            'emailBaru' => $emailBaru,
        ]);
    }

    // ==================================================
    // MEMPROSES OTP PERUBAHAN EMAIL AKUN
    // ==================================================

    public function prosesVerifikasiEmail()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');
        $pendingUserId = (int) session()->get('email_change_pending_user_id');

        $emailBaru = strtolower(trim((string) session()->get(
            'email_change_pending_email'
        )));

        if (
            !$pendingUserId ||
            $pendingUserId !== $userId ||
            !$emailBaru
        ) {
            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with('error', 'Sesi perubahan email tidak ditemukan.');
        }

        $kodeOtp = trim((string) $this->request->getPost('otp'));

        if (!preg_match('/^[0-9]{6}$/', $kodeOtp)) {
            return redirect()->back()
                ->with('error', 'Masukkan kode OTP enam digit dengan benar.');
        }

        $dataOtp = $this->db->table('email_change_otps')
            ->where('user_id', $userId)
            ->where('email_baru', $emailBaru)
            ->get()
            ->getRowArray();

        if (!$dataOtp) {
            return redirect()->back()
                ->with('error', 'Kode OTP tidak ditemukan. Silakan kirim ulang OTP.');
        }

        if ((int) $dataOtp['attempts'] >= 5) {
            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            return redirect()->back()
                ->with('error', 'Batas percobaan OTP telah habis. Silakan kirim ulang OTP.');
        }

        $zonaWaktu = new \DateTimeZone('Asia/Jakarta');
        $sekarang = new \DateTimeImmutable('now', $zonaWaktu);
        $waktuKedaluwarsa = new \DateTimeImmutable(
            $dataOtp['expires_at'],
            $zonaWaktu
        );

        if ($sekarang > $waktuKedaluwarsa) {
            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            return redirect()->back()
                ->with('error', 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.');
        }

        if (
            empty($dataOtp['otp_hash']) ||
            !password_verify($kodeOtp, $dataOtp['otp_hash'])
        ) {
            $percobaanBaru = (int) $dataOtp['attempts'] + 1;

            if ($percobaanBaru >= 5) {
                $this->db->table('email_change_otps')
                    ->where('id', $dataOtp['id'])
                    ->delete();

                return redirect()->back()
                    ->with('error', 'Kode OTP salah. Batas lima percobaan telah habis. Silakan kirim ulang OTP.');
            }

            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->update([
                    'attempts' => $percobaanBaru,
                ]);

            return redirect()->back()
                ->with(
                    'error',
                    'Kode OTP salah. Sisa percobaan: ' .
                    (5 - $percobaanBaru) . ' kali.'
                );
        }

        $emailDipakai = $this->db->table('users')
            ->where('email', $emailBaru)
            ->where('id !=', $userId)
            ->countAllResults();

        if ($emailDipakai > 0) {
            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            return redirect()->back()
                ->with('error', 'Email tersebut sudah digunakan oleh akun lain.');
        }

        $this->db->transBegin();

        try {
            $this->db->table('users')
                ->where('id', $userId)
                ->update([
                    'email' => $emailBaru,
                ]);

            $this->db->table('email_change_otps')
                ->where('id', $dataOtp['id'])
                ->delete();

            if ($this->db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal memperbarui email akun.'
                );
            }

            $this->db->transCommit();

            $modePerbaikan = (bool) session()->get(
                'email_change_pending_perbaikan'
            );

            session()->remove([
                'email_change_pending_user_id',
                'email_change_pending_pengajuan_id',
                'email_change_pending_email',
                'email_change_pending_perbaikan',
            ]);

            if ($modePerbaikan) {
                return redirect()->to(site_url('peserta/status-verifikasi'))
                    ->with(
                        'success',
                        'Email akun berhasil diperbarui. Silakan periksa kembali pengajuan perbaikan.'
                    );
            }

            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with(
                    'success',
                    'Email akun berhasil diperbarui.'
                );

        } catch (\Throwable $e) {
            $this->db->transRollback();

            log_message(
                'error',
                'Gagal memperbarui email peserta: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with('error', 'Email gagal diperbarui. Silakan coba kembali.');
        }
    }

    // ==================================================
    // KIRIM ULANG OTP PERUBAHAN EMAIL AKUN
    // ==================================================

    public function kirimUlangOtpEmail()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');
        $pendingUserId = (int) session()->get('email_change_pending_user_id');

        $emailBaru = strtolower(trim((string) session()->get(
            'email_change_pending_email'
        )));

        if (
            !$pendingUserId ||
            $pendingUserId !== $userId ||
            !$emailBaru
        ) {
            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with('error', 'Sesi perubahan email tidak ditemukan.');
        }

        $user = $this->db->table('users')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (!$user) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Data akun peserta tidak ditemukan.');
        }

        if (strtolower(trim($user['email'] ?? '')) === $emailBaru) {
            session()->remove([
                'email_change_pending_user_id',
                'email_change_pending_pengajuan_id',
                'email_change_pending_email',
                'email_change_pending_perbaikan',
            ]);

            return redirect()->to(site_url('peserta/registrasi-ulang'))
                ->with('success', 'Email akun sudah sesuai.');
        }

        $emailDipakai = $this->db->table('users')
            ->where('email', $emailBaru)
            ->where('id !=', $userId)
            ->countAllResults();

        if ($emailDipakai > 0) {
            return redirect()->back()
                ->with('error', 'Email tersebut sudah digunakan oleh akun lain.');
        }

        $berhasilKirim = $this->buatDanKirimOtpEmail(
            $userId,
            $emailBaru,
            $user['nama'] ?? 'Peserta'
        );

        if (!$berhasilKirim) {
            return redirect()->back()
                ->with(
                    'error',
                    'OTP gagal dikirim. Silakan periksa koneksi email dan coba kembali.'
                );
        }

        return redirect()->back()
            ->with('success', 'OTP baru berhasil dikirim. Silakan periksa email kamu.');
    }
}
