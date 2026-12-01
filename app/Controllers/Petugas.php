<?php

namespace App\Controllers;

class Petugas extends BaseController
{
    private function cekAksesPetugas()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'petugas'
        ) {
            return redirect()->to(site_url('login-petugas'));
        }

        return null;
    }

    /**
     * Mengambil snapshot data peserta.
     *
     * Jika $pengajuanId kosong:
     * - Menggabungkan data dari seluruh pengajuan diterima.
     * - Data terbaru diprioritaskan.
     * - Data lama melengkapi kolom yang masih kosong.
     * - Daftar keluarga, kontak, dan dokumen mengambil
     *   pengajuan terbaru yang memiliki data.
     * - Nomor KPJ digabung tanpa duplikasi.
     *
     * Jika $pengajuanId diisi:
     * - Data hanya diambil dari pengajuan tersebut.
     */
    private function ambilSnapshotDataPeserta(
        $db,
        int $pesertaId,
        ?int $pengajuanId = null
    ): array {
        // ==============================================
        // DATA UTAMA PESERTA
        // ==============================================

        $peserta = $db->table('peserta')
            ->where('id', $pesertaId)
            ->get()
            ->getRowArray() ?? [];

        $user = [];

        if (!empty($peserta['user_id'])) {
            $user = $db->table('users')
                ->where('id', $peserta['user_id'])
                ->get()
                ->getRowArray() ?? [];
        }

        $kontakDaruratAktif = [];

        if ($db->tableExists('kontak_darurat')) {
            $kontakDaruratAktif = $db->table('kontak_darurat')
                ->where('peserta_id', $pesertaId)
                ->get()
                ->getRowArray() ?? [];
        }

        // ==============================================
        // TENTUKAN SUMBER PENGAJUAN
        // ==============================================

        if ($pengajuanId === null) {
            $daftarPengajuan = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->where('status', 'diterima')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            $pengajuan = $db->table('registrasi_ulang')
                ->where('id', $pengajuanId)
                ->where('peserta_id', $pesertaId)
                ->get()
                ->getRowArray();

            $daftarPengajuan = $pengajuan ? [$pengajuan] : [];
        }

        $pengajuanTerakhir = $daftarPengajuan[0] ?? [];

        $sumberPengajuanId = !empty($pengajuanTerakhir['id'])
            ? (int) $pengajuanTerakhir['id']
            : null;

        // ==============================================
        // SIAPKAN DATA TAMBAHAN
        // ==============================================

        $detailPengajuan = [];
        $detailDataDiri = [];
        $susunanKeluarga = [];
        $kontakDaruratPengajuan = [];
        $dataPekerjaan = [];
        $dokumenPengajuan = [];
        $detailKPJ = [];

        // ==============================================
        // FUNGSI GABUNG DATA BARIS
        // DATA TERBARU TIDAK DITIMPA DATA LAMA
        // ==============================================

        $gabungkanBaris = function (
            array &$tujuan,
            array $sumber
        ): void {
            foreach ($sumber as $kolom => $nilai) {
                $nilaiSekarang = trim(
                    (string) ($tujuan[$kolom] ?? '')
                );

                $nilaiSumber = trim(
                    (string) ($nilai ?? '')
                );

                if ($nilaiSekarang === '' && $nilaiSumber !== '') {
                    $tujuan[$kolom] = $nilai;
                }
            }
        };

        // ==============================================
        // AMBIL DATA DARI SELURUH PENGAJUAN
        // ==============================================

        foreach ($daftarPengajuan as $itemPengajuan) {
            $idSumber = (int) ($itemPengajuan['id'] ?? 0);

            if ($idSumber <= 0) {
                continue;
            }

            // ------------------------------------------
            // DETAIL PENGAJUAN
            // ------------------------------------------

            if ($db->tableExists('detail_pengajuan')) {
                $baris = $db->table('detail_pengajuan')
                    ->where('registrasi_ulang_id', $idSumber)
                    ->get()
                    ->getRowArray();

                if (!empty($baris)) {
                    $gabungkanBaris($detailPengajuan, $baris);
                }
            }

            // ------------------------------------------
            // DETAIL DATA DIRI
            // ------------------------------------------

            if ($db->tableExists('detail_data_diri')) {
                $baris = $db->table('detail_data_diri')
                    ->where('pengajuan_id', $idSumber)
                    ->get()
                    ->getRowArray();

                if (!empty($baris)) {
                    $gabungkanBaris($detailDataDiri, $baris);
                }
            }

            // ------------------------------------------
            // DATA PEKERJAAN DAN REKENING
            // ------------------------------------------

            if ($db->tableExists('data_pekerjaan')) {
                $baris = $db->table('data_pekerjaan')
                    ->where('pengajuan_id', $idSumber)
                    ->get()
                    ->getRowArray();

                if (!empty($baris)) {
                    $gabungkanBaris($dataPekerjaan, $baris);
                }
            }

            // ------------------------------------------
            // SUSUNAN KELUARGA
            // AMBIL DAFTAR TERBARU YANG TERSEDIA
            // ------------------------------------------

            if (
                empty($susunanKeluarga) &&
                $db->tableExists('susunan_keluarga')
            ) {
                $daftar = $db->table('susunan_keluarga')
                    ->where('pengajuan_id', $idSumber)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($daftar)) {
                    $susunanKeluarga = $daftar;
                }
            }

            // ------------------------------------------
            // KONTAK DARURAT PENGAJUAN
            // ------------------------------------------

            if (
                empty($kontakDaruratPengajuan) &&
                $db->tableExists('kontak_darurat_pengajuan')
            ) {
                $daftar = $db->table('kontak_darurat_pengajuan')
                    ->where('pengajuan_id', $idSumber)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($daftar)) {
                    $kontakDaruratPengajuan = $daftar;
                }
            }

            // ------------------------------------------
            // DOKUMEN PENGAJUAN
            // ------------------------------------------

            if (
                empty($dokumenPengajuan) &&
                $db->tableExists('dokumen_pengajuan')
            ) {
                $daftar = $db->table('dokumen_pengajuan')
                    ->where('pengajuan_id', $idSumber)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($daftar)) {
                    $dokumenPengajuan = $daftar;
                }
            }

            // ------------------------------------------
            // DETAIL KPJ
            // GABUNGKAN NOMOR KPJ TANPA DUPLIKASI
            // ------------------------------------------

            if ($db->tableExists('detail_kpj_pengajuan')) {
                $daftar = $db->table('detail_kpj_pengajuan')
                    ->where('pengajuan_id', $idSumber)
                    ->orderBy('nomor_urut', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($daftar as $itemKPJ) {
                    $nomorBaru = trim(
                        (string) ($itemKPJ['nomor_kpj'] ?? '')
                    );

                    if ($nomorBaru === '') {
                        continue;
                    }

                    $sudahAda = false;

                    foreach ($detailKPJ as $kpjLama) {
                        $nomorLama = trim(
                            (string) ($kpjLama['nomor_kpj'] ?? '')
                        );

                        if ($nomorLama === $nomorBaru) {
                            $sudahAda = true;
                            break;
                        }
                    }

                    if (!$sudahAda) {
                        $detailKPJ[] = $itemKPJ;
                    }
                }
            }
        }

        // ==============================================
        // URUTKAN DETAIL KPJ
        // ==============================================

        usort($detailKPJ, function ($a, $b) {
            return (int) ($a['nomor_urut'] ?? 0)
                <=> (int) ($b['nomor_urut'] ?? 0);
        });

        return [
            'data_utama' => [
                'peserta' => $peserta,
                'user' => $user,
                'kontak_darurat_aktif' => $kontakDaruratAktif,
            ],

            'data_pengajuan' => [
                'sumber_pengajuan_id' => $sumberPengajuanId,
                'detail_pengajuan' => $detailPengajuan,
                'detail_data_diri' => $detailDataDiri,
                'susunan_keluarga' => $susunanKeluarga,
                'kontak_darurat_pengajuan' => $kontakDaruratPengajuan,
                'data_pekerjaan' => $dataPekerjaan,
                'detail_kpj_pengajuan' => $detailKPJ,
                'dokumen_pengajuan' => $dokumenPengajuan,
            ],
        ];
    }

    // ==================================================
    // DASHBOARD PETUGAS
    // ==================================================

    public function dashboard()
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        return view('petugas/dashboard', [
            'namaPetugas' => session()->get('nama') ?? 'Petugas',

            'totalPengajuan' => $db->table('registrasi_ulang')
                ->countAllResults(),

            'selesaiVerifikasi' => $db->table('registrasi_ulang')
                ->whereIn('status', [
                    'selesai_verifikasi',
                    'menunggu_approval',
                    'diterima',
                    'ditolak'
                ])
                ->countAllResults(),

            'menungguApproval' => $db->table('registrasi_ulang')
                ->where('status', 'menunggu_approval')
                ->countAllResults(),

            'sudahApproval' => $db->table('registrasi_ulang')
                ->where('status', 'diterima')
                ->countAllResults(),

            'ditolak' => $db->table('registrasi_ulang')
                ->where('status', 'ditolak')
                ->countAllResults(),

            'perluPerbaikan' => $db->table('registrasi_ulang')
                ->where('status', 'perlu_perbaikan')
                ->countAllResults(),

            'menungguPemeriksaanUlang' => $db->table('registrasi_ulang')
                ->where('status', 'menunggu_pemeriksaan_ulang')
                ->countAllResults(),
        ]);
    }

    // ==================================================
    // DAFTAR PENGAJUAN
    // ==================================================

    public function pengajuan()
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $pengajuan = $db->table('registrasi_ulang r')
            ->select('
                r.id,
                r.peserta_id,
                r.jenis_pengajuan,
                r.keterangan,
                r.tanggal_pengajuan,
                r.status,
                r.catatan_petugas,
                p.nomor_kpj,
                p.tanggal_lahir,
                p.alamat AS alamat_lama,
                u.nik,
                u.nama,
                u.email AS email_lama,
                u.no_hp AS no_hp_lama,
                d.alamat_baru,
                d.no_hp_baru,
                d.email_baru,
                d.nama_kontak_baru AS nama_keluarga,
                d.hubungan_baru AS hubungan,
                d.no_hp_darurat_baru AS no_hp_keluarga,
                d.email_darurat_baru AS email_keluarga
            ')
            ->join('peserta p', 'p.id = r.peserta_id')
            ->join('users u', 'u.id = p.user_id')
            ->join(
                'detail_pengajuan d',
                'd.registrasi_ulang_id = r.id',
                'left'
            )
            ->whereIn('r.status', [
                'menunggu',
                'menunggu_pemeriksaan_ulang',
                'selesai_verifikasi'
            ])
            ->orderBy('r.tanggal_pengajuan', 'DESC')
            ->get()
            ->getResultArray();

        $dokumenPerPengajuan = [];
        $riwayatPerPengajuan = [];

        if ($db->tableExists('dokumen_pengajuan')) {
            $dokumen = $db->table('dokumen_pengajuan')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($dokumen as $file) {
                $dokumenPerPengajuan[$file['pengajuan_id']][] = $file;
            }
        }

        if ($db->tableExists('riwayat_status')) {
            $riwayat = $db->table('riwayat_status rs')
                ->select('
                    rs.id,
                    rs.registrasi_ulang_id,
                    rs.status_sebelumnya,
                    rs.status_baru,
                    rs.catatan,
                    rs.petugas_id,
                    rs.created_at,
                    u.nama AS nama_petugas
                ')
                ->join('users u', 'u.id = rs.petugas_id', 'left')
                ->orderBy('rs.created_at', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($riwayat as $item) {
                $riwayatPerPengajuan[$item['registrasi_ulang_id']][] = $item;
            }
        }

        foreach ($pengajuan as &$item) {
            $item['dokumen'] = $dokumenPerPengajuan[$item['id']] ?? [];
            $item['riwayat'] = $riwayatPerPengajuan[$item['id']] ?? [];
        }

        unset($item);

        return view('petugas/pengajuan', [
            'pengajuan' => $pengajuan,
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }

    // ==================================================
    // DAFTAR APPROVAL
    // ==================================================

    public function approval()
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $pengajuan = $db->table('registrasi_ulang r')
            ->select('
                r.id,
                r.peserta_id,
                r.jenis_pengajuan,
                r.keterangan,
                r.tanggal_pengajuan,
                r.status,
                r.catatan_petugas,
                r.tanggal_verifikasi,
                p.nomor_kpj,
                u.nik,
                u.nama,
                u.email AS email_lama,
                u.no_hp AS no_hp_lama
            ')
            ->join('peserta p', 'p.id = r.peserta_id')
            ->join('users u', 'u.id = p.user_id')
            ->where('r.status', 'menunggu_approval')
            ->orderBy('r.tanggal_verifikasi', 'ASC')
            ->get()
            ->getResult();

        return view('petugas/approval', [
            'pengajuan' => $pengajuan,
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }

    // ==================================================
    // DETAIL PENGAJUAN
    // ==================================================

    public function detailPengajuan($id)
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $pengajuan = $db->table('registrasi_ulang r')
            ->select('
                r.*,
                p.nomor_kpj,
                p.tanggal_lahir AS tanggal_lahir_peserta,
                p.alamat AS alamat_lama,
                p.user_id,
                u.nik,
                u.nama,
                u.email AS email_lama,
                u.no_hp AS no_hp_lama
            ')
            ->join('peserta p', 'p.id = r.peserta_id')
            ->join('users u', 'u.id = p.user_id')
            ->where('r.id', $id)
            ->get()
            ->getRowArray();

        if (!$pengajuan) {
            return redirect()->to(site_url('petugas/pengajuan'))
                ->with('error', 'Pengajuan tidak ditemukan.');
        }

        $detail = $db->table('detail_pengajuan')
            ->where('registrasi_ulang_id', $id)
            ->get()
            ->getRowArray();

        $dataDiri = [];

        if ($db->tableExists('detail_data_diri')) {
            $dataDiri = $db->table('detail_data_diri')
                ->where('pengajuan_id', $id)
                ->get()
                ->getRowArray() ?? [];
        }

        $keluarga = [];

        if ($db->tableExists('susunan_keluarga')) {
            $keluarga = $db->table('susunan_keluarga')
                ->where('pengajuan_id', $id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        }

        $kontakDarurat = [];

        if ($db->tableExists('kontak_darurat_pengajuan')) {
            $kontakDarurat = $db->table('kontak_darurat_pengajuan')
                ->where('pengajuan_id', $id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        }

        $pekerjaan = [];

        if ($db->tableExists('data_pekerjaan')) {
            $pekerjaan = $db->table('data_pekerjaan')
                ->where('pengajuan_id', $id)
                ->get()
                ->getRowArray() ?? [];
        }

        $dokumen = [];

        if ($db->tableExists('dokumen_pengajuan')) {
            $dokumen = $db->table('dokumen_pengajuan')
                ->where('pengajuan_id', $id)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        }

        $detailKPJ = [];

        if ($db->tableExists('detail_kpj_pengajuan')) {
            $detailKPJ = $db->table('detail_kpj_pengajuan')
                ->where('pengajuan_id', $id)
                ->orderBy('nomor_urut', 'ASC')
                ->get()
                ->getResultArray();
        }

        $riwayat = [];

        if ($db->tableExists('riwayat_status')) {
            $riwayat = $db->table('riwayat_status rs')
                ->select('rs.*, u.nama AS nama_petugas')
                ->join('users u', 'u.id = rs.petugas_id', 'left')
                ->where('rs.registrasi_ulang_id', $id)
                ->orderBy('rs.created_at', 'ASC')
                ->get()
                ->getResultArray();
        }

        // ==============================================
        // DATA REKENING
        // ==============================================

        $rekening = [
            'nama_pemilik_rekening' => $pekerjaan['nama_pemilik_rekening'] ?? '',
            'nama_bank' => $pekerjaan['nama_bank'] ?? '',
            'nomor_rekening' => $pekerjaan['nomor_rekening']
                ?? $dataDiri['nomor_rekening']
                ?? '',
        ];

        // ==============================================
        // DATA KEPESERTAAN
        // ==============================================

        $kepesertaan = [
            'nomor_kpj_utama' => $dataDiri['nomor_kpj_utama']
                ?? $pengajuan['nomor_kpj']
                ?? '',
            'nomor_kpj_1' => '',
            'nomor_kpj_2' => '',
            'nomor_kpj_3' => '',
        ];

        foreach ($detailKPJ as $itemKPJ) {
            $urutan = (int) ($itemKPJ['nomor_urut'] ?? 0);
            $nomor = trim((string) ($itemKPJ['nomor_kpj'] ?? ''));

            if ($nomor === '') {
                continue;
            }

            if ($urutan === 1) {
                $kepesertaan['nomor_kpj_1'] = $nomor;

                if (trim((string) $kepesertaan['nomor_kpj_utama']) === '') {
                    $kepesertaan['nomor_kpj_utama'] = $nomor;
                }
            } elseif ($urutan === 2) {
                $kepesertaan['nomor_kpj_2'] = $nomor;
            } elseif ($urutan === 3) {
                $kepesertaan['nomor_kpj_3'] = $nomor;
            }
        }

        // ==============================================
        // SNAPSHOT DATA LAMA PESERTA
        // ==============================================

        $snapshotLama = $this->ambilSnapshotDataPeserta(
            $db,
            (int) $pengajuan['peserta_id']
        );

        return view('petugas/detail_pengajuan', [
            'pengajuan' => $pengajuan,
            'detail' => $detail ?? [],
            'dataDiri' => $dataDiri,
            'keluarga' => $keluarga,
            'kontakDarurat' => $kontakDarurat,
            'pekerjaan' => $pekerjaan,
            'rekening' => $rekening,
            'kepesertaan' => $kepesertaan,
            'detailKPJ' => $detailKPJ,
            'dokumen' => $dokumen,
            'riwayat' => $riwayat,
            'snapshotLama' => $snapshotLama,
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }

    // ==================================================
    // LIHAT DOKUMEN
    // ==================================================

    public function lihatDokumen($id)
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $dokumen = $db->table('dokumen_pengajuan')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan.'
            );
        }

        $namaFile = basename($dokumen['nama_file']);
        $path = WRITEPATH . 'uploads/dokumen_pengajuan/' . $namaFile;

        if (!is_file($path) || !is_readable($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'File dokumen tidak ditemukan.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);

        $mimeDiizinkan = [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ];

        if (!in_array($mime, $mimeDiizinkan, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Format dokumen tidak diizinkan.'
            );
        }

        $response = $this->response
            ->download($path, null, true)
            ->setFileName($namaFile)
            ->setContentType($mime)
            ->inline();

        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->noCache();

        return $response;
    }

    // ==================================================
    // LIHAT DOKUMEN KPJ
    // ==================================================

    public function lihatDokumenKpj($id)
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $kpj = $db->table('detail_kpj_pengajuan')
            ->where('id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$kpj) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Dokumen KPJ tidak ditemukan.'
            );
        }

        $namaFile = basename($kpj['nama_file'] ?? '');

        if ($namaFile === '') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Nama file KPJ tidak tersedia.'
            );
        }

        $path = WRITEPATH . 'uploads/dokumen_pengajuan/' . $namaFile;

        if (!is_file($path) || !is_readable($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'File dokumen KPJ tidak ditemukan.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($path);

        $mimeDiizinkan = [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ];

        if (!in_array($mime, $mimeDiizinkan, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Format dokumen KPJ tidak diizinkan.'
            );
        }

        $response = $this->response
            ->download($path, null, true)
            ->setFileName($namaFile)
            ->setContentType($mime)
            ->inline();

        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->noCache();

        return $response;
    }

    // ==================================================
    // VERIFIKASI PENGAJUAN
    // ==================================================

    public function verifikasi($id)
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        if (!$this->request->is('post')) {
            return redirect()->to(site_url('petugas/pengajuan'));
        }

        $db = \Config\Database::connect();

        $pengajuan = $db->table('registrasi_ulang')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$pengajuan) {
            return redirect()->to(site_url('petugas/pengajuan'))
                ->with('error', 'Pengajuan tidak ditemukan.');
        }

        $statusSekarang = $pengajuan['status'];
        $statusBaru = $this->request->getPost('status');
        $catatan = trim(
            (string) $this->request->getPost('catatan_petugas')
        );

        $alurStatus = [
            'menunggu' => [
                'selesai_verifikasi',
                'perlu_perbaikan'
            ],
            'menunggu_pemeriksaan_ulang' => [
                'selesai_verifikasi',
                'perlu_perbaikan'
            ],
            'selesai_verifikasi' => [
                'menunggu_approval'
            ],
            'menunggu_approval' => [
                'diterima',
                'ditolak'
            ],
        ];

        if (
            !isset($alurStatus[$statusSekarang]) ||
            !in_array($statusBaru, $alurStatus[$statusSekarang], true)
        ) {
            return redirect()->back()
                ->with('error', 'Perubahan status tidak sesuai alur verifikasi.');
        }

        if (
            in_array($statusBaru, ['perlu_perbaikan', 'ditolak'], true) &&
            $catatan === ''
        ) {
            return redirect()->back()
                ->with('error', 'Catatan wajib diisi untuk tindakan ini.');
        }

        $peserta = $db->table('peserta')
            ->where('id', $pengajuan['peserta_id'])
            ->get()
            ->getRowArray();

        if (!$peserta) {
            return redirect()->back()
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        $detail = $db->table('detail_pengajuan')
            ->where('registrasi_ulang_id', $id)
            ->get()
            ->getRowArray();

        $waktu = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            if ($statusBaru === 'diterima') {
                // ======================================
                // 1. SIMPAN SNAPSHOT DATA LAMA
                // ======================================

                $dataLama = $this->ambilSnapshotDataPeserta(
                    $db,
                    (int) $peserta['id']
                );

                $dataDiri = [];

                if ($db->tableExists('detail_data_diri')) {
                    $dataDiri = $db->table('detail_data_diri')
                        ->where('pengajuan_id', $id)
                        ->get()
                        ->getRowArray() ?? [];
                }

                // ======================================
                // 2. PERBARUI DATA PESERTA
                // ======================================

                $dataPeserta = [];

                if (
                    trim((string) ($detail['alamat_baru'] ?? '')) !== ''
                ) {
                    $dataPeserta['alamat'] = $detail['alamat_baru'];
                }

                $tanggalLahirBaru = trim(
                    (string) ($dataDiri['tanggal_lahir'] ?? '')
                );

                if ($tanggalLahirBaru !== '') {
                    $dataPeserta['tanggal_lahir'] = $tanggalLahirBaru;
                }

                if (!empty($dataPeserta)) {
                    $db->table('peserta')
                        ->where('id', $peserta['id'])
                        ->update($dataPeserta);
                }

                // ======================================
                // PERBARUI DATA USER DAN KONTAK
                // ======================================

                if ($detail) {
                    $dataUser = [];

                    if (
                        trim((string) ($detail['no_hp_baru'] ?? '')) !== ''
                    ) {
                        $dataUser['no_hp'] = $detail['no_hp_baru'];
                    }

                    if (
                        trim((string) ($detail['email_baru'] ?? '')) !== ''
                    ) {
                        $dataUser['email'] = $detail['email_baru'];
                    }

                    if (!empty($dataUser)) {
                        $db->table('users')
                            ->where('id', $peserta['user_id'])
                            ->update($dataUser);
                    }

                    $dataDarurat = [];

                    if (
                        trim((string) ($detail['nama_kontak_baru'] ?? '')) !== ''
                    ) {
                        $dataDarurat['nama_kontak'] =
                            $detail['nama_kontak_baru'];
                    }

                    if (
                        trim((string) ($detail['hubungan_baru'] ?? '')) !== ''
                    ) {
                        $dataDarurat['hubungan'] =
                            $detail['hubungan_baru'];
                    }

                    if (
                        trim((string) ($detail['no_hp_darurat_baru'] ?? '')) !== ''
                    ) {
                        $dataDarurat['no_hp'] =
                            $detail['no_hp_darurat_baru'];
                    }

                    if (
                        trim((string) ($detail['email_darurat_baru'] ?? '')) !== ''
                    ) {
                        $dataDarurat['email'] =
                            $detail['email_darurat_baru'];
                    }

                    if (!empty($dataDarurat)) {
                        $kontakLama = $db->table('kontak_darurat')
                            ->where('peserta_id', $peserta['id'])
                            ->get()
                            ->getRowArray();

                        if ($kontakLama) {
                            $db->table('kontak_darurat')
                                ->where('id', $kontakLama['id'])
                                ->update($dataDarurat);
                        } else {
                            $dataDarurat['peserta_id'] = $peserta['id'];

                            $db->table('kontak_darurat')
                                ->insert($dataDarurat);
                        }
                    }
                }

                // ======================================
                // PERBARUI KPJ UTAMA
                // ======================================

                if ($db->tableExists('detail_kpj_pengajuan')) {
                    $kpjUtama = $db->table('detail_kpj_pengajuan')
                        ->where('pengajuan_id', $id)
                        ->where('nomor_urut', 1)
                        ->get()
                        ->getRowArray();

                    $nomorKPJUtama = trim(
                        (string) ($kpjUtama['nomor_kpj'] ?? '')
                    );

                    if ($nomorKPJUtama !== '') {
                        $db->table('peserta')
                            ->where('id', $peserta['id'])
                            ->update([
                                'nomor_kpj' => $nomorKPJUtama,
                            ]);
                    }
                }

                // ======================================
                // 3. AMBIL SNAPSHOT DATA BARU
                // ======================================

                $dataBaru = $this->ambilSnapshotDataPeserta(
                    $db,
                    (int) $peserta['id'],
                    (int) $id
                );

                // ======================================
                // 4. SIMPAN DATA LAMA DAN DATA BARU
                // ======================================

                $recordRiwayat = [
                    'peserta_id' => (int) $peserta['id'],
                    'registrasi_ulang_id' => (int) $id,
                    'data_lama' => json_encode(
                        $dataLama,
                        JSON_UNESCAPED_UNICODE |
                        JSON_UNESCAPED_SLASHES
                    ),
                    'data_baru' => json_encode(
                        $dataBaru,
                        JSON_UNESCAPED_UNICODE |
                        JSON_UNESCAPED_SLASHES
                    ),
                    'created_at' => $waktu,
                ];

                $riwayatSudahAda = $db->table('riwayat_data_peserta')
                    ->where('registrasi_ulang_id', $id)
                    ->get()
                    ->getRowArray();

                if ($riwayatSudahAda) {
                    $db->table('riwayat_data_peserta')
                        ->where('id', $riwayatSudahAda['id'])
                        ->update($recordRiwayat);
                } else {
                    $db->table('riwayat_data_peserta')
                        ->insert($recordRiwayat);
                }
            }

            // ==========================================
            // 5. PERBARUI STATUS PENGAJUAN
            // ==========================================

            $db->table('registrasi_ulang')
                ->where('id', $id)
                ->update([
                    'status' => $statusBaru,
                    'catatan_petugas' => $catatan !== ''
                        ? $catatan
                        : null,
                    'diverifikasi_oleh' => session()->get('user_id'),
                    'tanggal_verifikasi' => $waktu,
                    'updated_at' => $waktu,
                ]);

            // ==========================================
            // 6. CATAT RIWAYAT STATUS
            // ==========================================

            $db->table('riwayat_status')->insert([
                'registrasi_ulang_id' => $id,
                'status_sebelumnya' => $statusSekarang,
                'status_baru' => $statusBaru,
                'catatan' => $catatan !== '' ? $catatan : null,
                'petugas_id' => session()->get('user_id'),
                'created_at' => $waktu,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan perubahan pengajuan.'
                );
            }

            $db->transCommit();

            if (
                $statusBaru === 'menunggu_approval' ||
                $statusSekarang === 'menunggu_approval'
            ) {
                return redirect()->to(site_url('petugas/approval'))
                    ->with('success', 'Perubahan status berhasil disimpan.');
            }

            return redirect()->to(site_url('petugas/pengajuan'))
                ->with('success', 'Perubahan status berhasil disimpan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Proses pengajuan gagal: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with(
                    'error',
                    'Proses gagal disimpan. Silakan periksa kembali.'
                );
        }
    }

    // ==================================================
    // DATA PESERTA
    // ==================================================

    public function dataPeserta()
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        $peserta = $db->table('peserta p')
            ->select("
                p.id,
                p.id AS peserta_id,

                COALESCE(
                    (
                        SELECT GROUP_CONCAT(
                            DISTINCT TRIM(dkp.nomor_kpj)
                            ORDER BY dkp.nomor_urut ASC
                            SEPARATOR ', '
                        )
                        FROM registrasi_ulang rkp
                        JOIN detail_kpj_pengajuan dkp
                            ON dkp.pengajuan_id = rkp.id
                        WHERE rkp.peserta_id = p.id
                            AND rkp.status = 'diterima'
                            AND TRIM(COALESCE(dkp.nomor_kpj, '')) != ''
                    ),
                    NULLIF(TRIM(p.nomor_kpj), ''),
                    '-'
                ) AS nomor_kpj,

                p.tanggal_lahir,
                p.alamat,
                u.nik,
                u.nama,
                u.email,
                u.no_hp,

                (
                    SELECT r.status
                    FROM registrasi_ulang r
                    WHERE r.peserta_id = p.id
                    ORDER BY r.id DESC
                    LIMIT 1
                ) AS status_pengajuan
            ")
            ->join('users u', 'u.id = p.user_id')
            ->orderBy('u.nama', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($peserta as &$row) {
            $row['status_label'] = match (
                $row['status_pengajuan'] ?? ''
            ) {
                'menunggu' => 'Menunggu Pemeriksaan',
                'menunggu_pemeriksaan_ulang' => 'Menunggu Pemeriksaan Ulang',
                'selesai_verifikasi' => 'Selesai Verifikasi',
                'menunggu_approval' => 'Menunggu Approval',
                'diterima' => 'Disetujui',
                'ditolak' => 'Ditolak',
                'perlu_perbaikan' => 'Perlu Perbaikan',
                default => 'Belum Ada Pengajuan',
            };
        }

        unset($row);

        return view('petugas/data_peserta', [
            'peserta' => $peserta,
            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }

    // ==================================================
    // DETAIL PESERTA
    // ==================================================

    /**
     * Detail lengkap peserta:
     * identitas, kepesertaan, keluarga, pekerjaan,
     * rekening, dokumen, dan riwayat perubahan.
     */
    public function detailPeserta($id)
    {
        $akses = $this->cekAksesPetugas();

        if ($akses !== null) {
            return $akses;
        }

        $db = \Config\Database::connect();

        // ==============================================
        // 1. DATA UTAMA PESERTA
        // ==============================================

        $peserta = $db->table('peserta p')
            ->select('
                p.*,
                p.id AS peserta_id,
                u.id AS user_id,
                u.nik,
                u.nama,
                u.email,
                u.no_hp
            ')
            ->join('users u', 'u.id = p.user_id')
            ->where('p.id', (int) $id)
            ->get()
            ->getRowArray();

        if (!$peserta) {
            return redirect()->to(site_url('petugas/data-peserta'))
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        // ==============================================
        // 2. RIWAYAT PENGAJUAN DITERIMA
        // ==============================================

        $daftarPengajuanDiterima = $db->table('registrasi_ulang')
            ->where('peserta_id', (int) $id)
            ->where('status', 'diterima')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $pengajuanAktif = $daftarPengajuanDiterima[0] ?? [];

        // ==============================================
        // 3. SNAPSHOT GABUNGAN SEMUA KATEGORI
        // ==============================================

        $snapshotAktif = $this->ambilSnapshotDataPeserta(
            $db,
            (int) $id
        );

        $dataDiri = $snapshotAktif['data_pengajuan']['detail_data_diri']
            ?? [];

        $detailPengajuan = $snapshotAktif['data_pengajuan']['detail_pengajuan']
            ?? [];

        $susunanKeluarga = $snapshotAktif['data_pengajuan']['susunan_keluarga']
            ?? [];

        $kontakDaruratPengajuan =
            $snapshotAktif['data_pengajuan']['kontak_darurat_pengajuan']
            ?? [];

        $pekerjaan = $snapshotAktif['data_pengajuan']['data_pekerjaan']
            ?? [];

        $detailKPJAktif =
            $snapshotAktif['data_pengajuan']['detail_kpj_pengajuan']
            ?? [];

        // ==============================================
        // 4. KONTAK DARURAT AKTIF
        // ==============================================

        $kontakDarurat = [];

        if ($db->tableExists('kontak_darurat')) {
            $kontakDarurat = $db->table('kontak_darurat')
                ->where('peserta_id', (int) $id)
                ->get()
                ->getRowArray() ?? [];
        }

        if (
            empty($kontakDarurat) &&
            !empty($kontakDaruratPengajuan)
        ) {
            $kontakDarurat = $kontakDaruratPengajuan[0];
        }

        // ==============================================
        // 5. SELURUH NOMOR KPJ DARI PENGAJUAN DITERIMA
        // ==============================================

        $kpjPeserta = [];

        if (
            $db->tableExists('detail_kpj_pengajuan') &&
            $db->tableExists('registrasi_ulang')
        ) {
            $kpjPeserta = $db->table('detail_kpj_pengajuan dkp')
                ->select('
                    dkp.id,
                    dkp.pengajuan_id,
                    dkp.nomor_urut,
                    dkp.nomor_kpj,
                    dkp.nama_file,
                    dkp.created_at,
                    r.jenis_pengajuan,
                    r.tanggal_pengajuan,
                    r.status
                ')
                ->join(
                    'registrasi_ulang r',
                    'r.id = dkp.pengajuan_id'
                )
                ->where('r.peserta_id', (int) $id)
                ->where('r.status', 'diterima')
                ->orderBy('r.id', 'DESC')
                ->orderBy('dkp.nomor_urut', 'ASC')
                ->get()
                ->getResultArray();
        }

        $daftarNomorKpj = [];

        foreach ($kpjPeserta as $itemKpj) {
            $nomor = trim(
                (string) ($itemKpj['nomor_kpj'] ?? '')
            );

            if ($nomor !== '') {
                $daftarNomorKpj[] = $nomor;
            }
        }

        $daftarNomorKpj = array_values(
            array_unique($daftarNomorKpj)
        );

        if (empty($daftarNomorKpj)) {
            $nomorLama = trim(
                (string) ($peserta['nomor_kpj'] ?? '')
            );

            if ($nomorLama !== '') {
                $daftarNomorKpj[] = $nomorLama;
            }
        }

        $peserta['daftar_nomor_kpj'] = $daftarNomorKpj;

        $peserta['nomor_kpj'] = !empty($daftarNomorKpj)
            ? implode(', ', $daftarNomorKpj)
            : '-';

        // ==============================================
        // 6. DOKUMEN PENDUKUNG
        // ==============================================

        $dokumenPeserta = [];

        if ($db->tableExists('dokumen_pengajuan')) {
            $dokumenPeserta = $db->table('dokumen_pengajuan d')
                ->select('
                    d.id,
                    d.pengajuan_id,
                    d.jenis_dokumen,
                    d.nama_file,
                    d.created_at,
                    r.jenis_pengajuan,
                    r.tanggal_pengajuan,
                    r.status
                ')
                ->join(
                    'registrasi_ulang r',
                    'r.id = d.pengajuan_id'
                )
                ->where('r.peserta_id', (int) $id)
                ->orderBy('r.id', 'DESC')
                ->orderBy('d.id', 'ASC')
                ->get()
                ->getResultArray();
        }

        $dokumenKpjPeserta = $kpjPeserta;

        // ==============================================
        // 7. INFORMASI REKENING
        // ==============================================

        $rekening = [
            'nama_pemilik_rekening' =>
                $pekerjaan['nama_pemilik_rekening'] ?? '',

            'nama_bank' =>
                $pekerjaan['nama_bank'] ?? '',

            'nomor_rekening' =>
                $pekerjaan['nomor_rekening']
                ?? $dataDiri['nomor_rekening']
                ?? '',
        ];

        // ==============================================
        // 8. RIWAYAT PENGAJUAN
        // ==============================================

        $riwayat = $db->table('registrasi_ulang r')
            ->select('
                r.*,
                u.nama AS nama_petugas
            ')
            ->join(
                'users u',
                'u.id = r.diverifikasi_oleh',
                'left'
            )
            ->where('r.peserta_id', (int) $id)
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();

        // ==============================================
        // 9. RIWAYAT PERUBAHAN DATA PESERTA
        // ==============================================

        $riwayatDataPeserta = [];

        if ($db->tableExists('riwayat_data_peserta')) {
            $riwayatDataPeserta = $db->table('riwayat_data_peserta')
                ->where('peserta_id', (int) $id)
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

            foreach ($riwayatDataPeserta as &$itemRiwayat) {
                $itemRiwayat['data_lama'] = json_decode(
                    $itemRiwayat['data_lama'] ?? '{}',
                    true
                ) ?? [];

                $itemRiwayat['data_baru'] = json_decode(
                    $itemRiwayat['data_baru'] ?? '{}',
                    true
                ) ?? [];
            }

            unset($itemRiwayat);
        }

        // ==============================================
        // 10. TAMPILKAN DETAIL PESERTA
        // ==============================================

        return view('petugas/detail_peserta', [
            'peserta' => $peserta,

            'snapshotAktif' => $snapshotAktif,
            'pengajuanAktif' => $pengajuanAktif,

            'detailPengajuan' => $detailPengajuan,
            'dataDiri' => $dataDiri,
            'susunanKeluarga' => $susunanKeluarga,
            'kontakDaruratPengajuan' => $kontakDaruratPengajuan,
            'kontakDarurat' => $kontakDarurat,

            'pekerjaan' => $pekerjaan,
            'rekening' => $rekening,

            'detailKPJAktif' => $detailKPJAktif,
            'kpjPeserta' => $kpjPeserta,

            'dokumenPeserta' => $dokumenPeserta,
            'dokumenKpjPeserta' => $dokumenKpjPeserta,

            'riwayat' => $riwayat,
            'riwayatDataPeserta' => $riwayatDataPeserta,

            'namaPetugas' => session()->get('nama') ?? 'Petugas',
        ]);
    }
}
