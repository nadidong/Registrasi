<?php

namespace App\Controllers;

use App\Models\PesertaModel;
use App\Models\UserModel;

class DataPeserta extends BaseController
{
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

    
    /**
     * Menampilkan profil kepesertaan.
     * Mengambil data dari pengajuan-pengajuan yang sudah diterima.
     */
    public function index()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = session()->get('user_id');

        $userModel = new UserModel();
        $pesertaModel = new PesertaModel();
        $db = \Config\Database::connect();

        $user = $userModel->find($userId);

        $peserta = $pesertaModel
            ->where('user_id', $userId)
            ->first();

        if (!$user || !$peserta) {
            return redirect()->to(site_url('peserta/dashboard'))
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        // Data default.
        $identitas = [];
        $susunanKeluarga = [];
        $kontakDarurat = [];
        $dataPekerjaan = [];
        $dokumenPengajuan = [];
        $detailKPJ = [];
        $detailPengajuan = [];
        $pengajuanDisetujui = null;

        // Ambil seluruh pengajuan yang sudah diterima.
        $daftarPengajuanDisetujui = $db->table('registrasi_ulang')
            ->where('peserta_id', $peserta['id'])
            ->where('status', 'diterima')
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        if (!empty($daftarPengajuanDisetujui)) {

            // Pengajuan terakhir untuk informasi status.
            $pengajuanDisetujui = $daftarPengajuanDisetujui[0];

            $pengajuanIds = array_column(
                $daftarPengajuanDisetujui,
                'id'
            );

            // ==================================================
            // 1. IDENTITAS
            // Ambil identitas terakhir yang benar-benar terisi.
            // ==================================================

            $identitasPribadi = $db->table('detail_data_diri')
                ->whereIn('pengajuan_id', $pengajuanIds)
                ->where('nama_lengkap IS NOT NULL', null, false)
                ->where('nama_lengkap !=', '')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray() ?? [];

            // Ambil data identitas dari pengajuan terbaru.
            $identitasTerbaru = $db->table('detail_data_diri')
                ->where('pengajuan_id', $pengajuanDisetujui['id'])
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray() ?? [];

            // Gunakan identitas yang sudah terisi sebagai dasar.
            $identitas = $identitasPribadi;

            // Gabungkan data terbaru yang tidak kosong.
            // Nilai NULL atau kosong tidak boleh menghapus
            // identitas yang sebelumnya sudah tersimpan.
            foreach ($identitasTerbaru as $kolom => $nilai) {
                if (
                    $nilai !== null &&
                    trim((string) $nilai) !== ''
                ) {
                    $identitas[$kolom] = $nilai;
                }
            }

            // ==================================================
            // 2. SUSUNAN KELUARGA
            // Ambil pengajuan terakhir yang memiliki data.
            // ==================================================

            foreach ($daftarPengajuanDisetujui as $pengajuan) {

                $hasilKeluarga = $db->table('susunan_keluarga')
                    ->where('pengajuan_id', $pengajuan['id'])
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($hasilKeluarga)) {
                    $susunanKeluarga = $hasilKeluarga;
                    break;
                }
            }

            // ==================================================
            // 3. KONTAK DARURAT
            // ==================================================

            foreach ($daftarPengajuanDisetujui as $pengajuan) {

                $hasilKontak = $db->table('kontak_darurat_pengajuan')
                    ->where('pengajuan_id', $pengajuan['id'])
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();

                if (!empty($hasilKontak)) {
                    $kontakDarurat = $hasilKontak;
                    break;
                }
            }

            // ==================================================
            // 4. PEKERJAAN DAN REKENING
            // ==================================================

            foreach ($daftarPengajuanDisetujui as $pengajuan) {

                $hasilPekerjaan = $db->table('data_pekerjaan')
                    ->where('pengajuan_id', $pengajuan['id'])
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();

                if (!empty($hasilPekerjaan)) {
                    $dataPekerjaan = $hasilPekerjaan;
                    break;
                }
            }

            // ==================================================
            // 5. DOKUMEN
            // Ambil dokumen dari seluruh pengajuan yang diterima.
            // ==================================================

            $dokumenPengajuan = [];

            foreach ($daftarPengajuanDisetujui as $pengajuan) {

                $hasilDokumen = $db->table('dokumen_pengajuan')
                    ->where('pengajuan_id', $pengajuan['id'])
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($hasilDokumen)) {
                    $dokumenPengajuan = array_merge(
                        $dokumenPengajuan,
                        $hasilDokumen
                    );
                }
            }

            // ==================================================
            // 6. DETAIL KPJ
            // ==================================================

            foreach ($daftarPengajuanDisetujui as $pengajuan) {

                $hasilKPJ = $db->table('detail_kpj_pengajuan')
                    ->where('pengajuan_id', $pengajuan['id'])
                    ->orderBy('nomor_urut', 'ASC')
                    ->get()
                    ->getResultArray();

                if (!empty($hasilKPJ)) {
                    $detailKPJ = $hasilKPJ;
                    break;
                }
            }

            // ==================================================
            // 7. NOMOR KPJ UTAMA
            // ==================================================

            foreach ($detailKPJ as $itemKPJ) {

                if (
                    (int) ($itemKPJ['nomor_urut'] ?? 0) === 1 &&
                    trim((string) ($itemKPJ['nomor_kpj'] ?? '')) !== ''
                ) {
                    $nomorKPJUtama = trim(
                        (string) $itemKPJ['nomor_kpj']
                    );

                    $peserta['nomor_kpj'] = $nomorKPJUtama;

                    if (
                        trim((string) ($identitas['nomor_kpj_utama'] ?? '')) === ''
                    ) {
                        $identitas['nomor_kpj_utama'] = $nomorKPJUtama;
                    }

                    break;
                }
            }

            // ==================================================
            // 8. DETAIL PENGAJUAN TERBARU
            // ==================================================

            $detailPengajuan = $db->table('detail_pengajuan')
                ->where(
                    'registrasi_ulang_id',
                    $pengajuanDisetujui['id']
                )
                ->get()
                ->getRowArray() ?? [];
        }

        // ==================================================
        // 9. VERIFIKASI KPJ TERPISAH
        // ==================================================

        $verifikasiKPJ = $db->table('verifikasi_kpj')
            ->where('peserta_id', $peserta['id'])
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        return view('peserta/data_peserta', [
            'user' => $user,
            'peserta' => $peserta,
            'identitas' => $identitas,
            'susunanKeluarga' => $susunanKeluarga,
            'kontakDarurat' => $kontakDarurat,
            'dataPekerjaan' => $dataPekerjaan,
            'dokumenPengajuan' => $dokumenPengajuan,
            'detailKPJ' => $detailKPJ,
            'detailPengajuan' => $detailPengajuan,
            'pengajuanDisetujui' => $pengajuanDisetujui,
            'verifikasiKPJ' => $verifikasiKPJ,
        ]);
    }


    /**
     * Pengajuan nomor KPJ dan kartu KPJ.
     */
    public function ajukanKPJ()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        $userId = session()->get('user_id');

        $pesertaModel = new PesertaModel();

        $peserta = $pesertaModel
            ->where('user_id', $userId)
            ->first();

        if (!$peserta) {
            return redirect()->back()
                ->with('error', 'Data peserta tidak ditemukan.');
        }

        $nomorKPJ = trim((string) $this->request->getPost('nomor_kpj'));
        $fileKPJ = $this->request->getFile('kartu_kpj');

        $rules = [
            'nomor_kpj' => 'required|min_length[8]|max_length[30]',
            'kartu_kpj' => [
                'rules' => 'uploaded[kartu_kpj]|max_size[kartu_kpj,5120]|ext_in[kartu_kpj,jpg,jpeg,png,pdf]|mime_in[kartu_kpj,image/jpeg,image/png,application/pdf]',
                'errors' => [
                    'uploaded' => 'Kartu KPJ wajib diunggah.',
                    'max_size' => 'Ukuran kartu KPJ maksimal 5 MB.',
                    'ext_in' => 'Format kartu KPJ harus JPG, JPEG, PNG, atau PDF.',
                    'mime_in' => 'Isi file kartu KPJ tidak sesuai format yang diizinkan.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errorsKPJ', $this->validator->getErrors());
        }

        if (!$fileKPJ || !$fileKPJ->isValid() || $fileKPJ->hasMoved()) {
            return redirect()->back()
                ->withInput()
                ->with('errorKPJ', 'File kartu KPJ tidak valid. Silakan unggah kembali.');
        }

        $db = \Config\Database::connect();

        $pengajuanAktif = $db->table('verifikasi_kpj')
            ->where('peserta_id', $peserta['id'])
            ->where('status', 'menunggu')
            ->countAllResults();

        if ($pengajuanAktif > 0) {
            return redirect()->back()
                ->with('errorKPJ', 'Pengajuan KPJ kamu masih menunggu pemeriksaan petugas.');
        }

        if (!empty($peserta['nomor_kpj'])) {
            return redirect()->back()
                ->with('infoKPJ', 'Nomor KPJ sudah terdaftar pada data kepesertaan kamu.');
        }

        $folderUpload = WRITEPATH . 'uploads/dokumen_pengajuan/';

        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0775, true);
        }

        $namaFile = $fileKPJ->getRandomName();
        $waktu = date('Y-m-d H:i:s');

        $db->transBegin();

        try {
            if (!$fileKPJ->move($folderUpload, $namaFile)) {
                throw new \RuntimeException('File kartu KPJ gagal diunggah.');
            }

            $berhasil = $db->table('verifikasi_kpj')->insert([
                'peserta_id' => $peserta['id'],
                'nomor_kpj' => $nomorKPJ,
                'nama_file' => $namaFile,
                'status' => 'menunggu',
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

            if (!$berhasil || !$db->transStatus()) {
                throw new \RuntimeException('Pengajuan KPJ gagal disimpan.');
            }

            $db->transCommit();

            return redirect()->to(site_url('peserta/data-kepesertaan'))
                ->with('successKPJ', 'Pengajuan nomor KPJ berhasil dikirim. Silakan tunggu pemeriksaan petugas.');

        } catch (\Throwable $e) {
            $db->transRollback();

            $pathFile = $folderUpload . $namaFile;

            if (is_file($pathFile)) {
                unlink($pathFile);
            }

            log_message('error', 'Pengajuan KPJ gagal: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('errorKPJ', 'Pengajuan KPJ gagal dikirim. Silakan coba kembali.');
        }
    }

    /**
     * Pengajuan perubahan data dilakukan melalui menu Registrasi Ulang.
     * Tidak ada perubahan profil langsung dari halaman ini.
     */
    public function simpan()
    {
        if ($redirect = $this->cekAksesPeserta()) {
            return $redirect;
        }

        return redirect()->to(site_url('peserta/registrasi-ulang'))
            ->with('info', 'Silakan ajukan perubahan data melalui menu Registrasi Ulang.');
    }
}
