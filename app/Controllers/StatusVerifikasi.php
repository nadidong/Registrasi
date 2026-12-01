<?php

namespace App\Controllers;

use App\Models\PesertaModel;
use App\Models\RegistrasiUlangModel;

class StatusVerifikasi extends BaseController
{
    // ==================================================
    // HALAMAN STATUS & RIWAYAT
    // ==================================================
    public function index()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();

        $peserta = (new PesertaModel())
            ->where('user_id', session()->get('user_id'))
            ->first();

        $pengajuan = [];
        $riwayatByPengajuan = [];

        if ($peserta) {
            $idPeserta = (int) $peserta['id'];

            $pengajuan = (new RegistrasiUlangModel())
                ->where('peserta_id', $idPeserta)
                ->orderBy('id', 'ASC')
                ->findAll();

            // Ambil nomor KPJ dari pengajuan yang sudah diterima
            $pengajuanDiterima = $db->table('registrasi_ulang')
                ->where('peserta_id', $idPeserta)
                ->where('status', 'diterima')
                ->orderBy('tanggal_verifikasi', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            if ($pengajuanDiterima) {
                $dataKpj = $db->table('detail_kpj_pengajuan')
                    ->select('nomor_kpj')
                    ->where(
                        'pengajuan_id',
                        (int) $pengajuanDiterima['id']
                    )
                    ->orderBy('nomor_urut', 'ASC')
                    ->get()
                    ->getResultArray();

                $nomorKpjAktif = [];

                foreach ($dataKpj as $kpj) {
                    $nomor = trim((string) ($kpj['nomor_kpj'] ?? ''));

                    if ($nomor !== '') {
                        $nomorKpjAktif[] = $nomor;
                    }
                }

                if (!empty($nomorKpjAktif)) {
                    $peserta['nomor_kpj'] = implode(', ', $nomorKpjAktif);
                }
            }

            // Ambil riwayat status
            if (!empty($pengajuan)) {
                $idPengajuan = array_column($pengajuan, 'id');

                $semuaRiwayat = $db->table('riwayat_status')
                    ->whereIn('registrasi_ulang_id', $idPengajuan)
                    ->orderBy('created_at', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($semuaRiwayat as $riwayat) {
                    $id = $riwayat['registrasi_ulang_id'];

                    if (!isset($riwayatByPengajuan[$id])) {
                        $riwayatByPengajuan[$id] = [];
                    }

                    $riwayatByPengajuan[$id][] = $riwayat;
                }
            }
        }

        return view('peserta/status_verifikasi', [
            'peserta' => $peserta,
            'pengajuan' => $pengajuan,
            'riwayatByPengajuan' => $riwayatByPengajuan,
        ]);
    }

    // ==================================================
    // HALAMAN DETAIL DOKUMEN / DETAIL PENGAJUAN
    // ==================================================
    public function detailPengajuan($id)
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $peserta = (new PesertaModel())
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$peserta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data peserta tidak ditemukan.'
            );
        }

        $db = \Config\Database::connect();

        $pengajuan = $db->table('registrasi_ulang')
            ->where('id', (int) $id)
            ->where('peserta_id', $peserta['id'])
            ->get()
            ->getRowArray();

        if (!$pengajuan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Pengajuan tidak ditemukan.'
            );
        }

        $idPengajuan = (int) $pengajuan['id'];

        $dataDiri = $db->table('detail_data_diri')
            ->where('pengajuan_id', $idPengajuan)
            ->get()
            ->getRowArray() ?? [];

        $detailPengajuan = $db->table('detail_pengajuan')
            ->where('registrasi_ulang_id', $idPengajuan)
            ->get()
            ->getRowArray() ?? [];

        $kontakDarurat = $db->table('kontak_darurat_pengajuan')
            ->where('pengajuan_id', $idPengajuan)
            ->get()
            ->getRowArray() ?? [];

        $keluarga = $db->table('susunan_keluarga')
            ->where('pengajuan_id', $idPengajuan)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $dataPekerjaan = $db->table('data_pekerjaan')
            ->where('pengajuan_id', $idPengajuan)
            ->get()
            ->getRowArray() ?? [];

        $dataKpj = $db->table('detail_kpj_pengajuan')
            ->where('pengajuan_id', $idPengajuan)
            ->orderBy('nomor_urut', 'ASC')
            ->get()
            ->getResultArray();

        $dokumen = $db->table('dokumen_pengajuan')
            ->where('pengajuan_id', $idPengajuan)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $riwayat = $db->table('riwayat_status')
            ->select('riwayat_status.*, users.nama AS nama_petugas')
            ->join(
                'users',
                'users.id = riwayat_status.petugas_id',
                'left'
            )
            ->where('riwayat_status.registrasi_ulang_id', $idPengajuan)
            ->orderBy('riwayat_status.created_at', 'ASC')
            ->orderBy('riwayat_status.id', 'ASC')
            ->get()
            ->getResultArray();

        return view('peserta/detail_pengajuan', [
            'peserta' => $peserta,
            'pengajuan' => $pengajuan,
            'dataDiri' => $dataDiri,
            'detailPengajuan' => $detailPengajuan,
            'kontakDarurat' => $kontakDarurat,
            'keluarga' => $keluarga,
            'dataPekerjaan' => $dataPekerjaan,
            'dataKpj' => $dataKpj,
            'dokumen' => $dokumen,
            'riwayat' => $riwayat,
        ]);
    }

    // ==================================================
    // MEMBUKA FILE DOKUMEN PENGAJUAN
    // ==================================================
    public function lihatDokumen($id)
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $peserta = (new PesertaModel())
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$peserta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data peserta tidak ditemukan.'
            );
        }

        $db = \Config\Database::connect();

        $dokumen = $db->table('dokumen_pengajuan')
            ->select('dokumen_pengajuan.*')
            ->join(
                'registrasi_ulang',
                'registrasi_ulang.id = dokumen_pengajuan.pengajuan_id'
            )
            ->where('dokumen_pengajuan.id', (int) $id)
            ->where('registrasi_ulang.peserta_id', $peserta['id'])
            ->get()
            ->getRowArray();

        if (!$dokumen) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Dokumen tidak ditemukan.'
            );
        }

        $namaFile = basename($dokumen['nama_file']);
        $pathFile = WRITEPATH . 'uploads/dokumen_pengajuan/' . $namaFile;

        return $this->tampilkanFile($pathFile, $namaFile);
    }

    // ==================================================
    // MEMBUKA FILE KPJ
    // ==================================================
    public function lihatKpj($id)
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $peserta = (new PesertaModel())
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$peserta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data peserta tidak ditemukan.'
            );
        }

        $db = \Config\Database::connect();

        // Ambil file KPJ hanya jika pengajuan milik peserta yang login
        $kpj = $db->table('detail_kpj_pengajuan')
            ->select('detail_kpj_pengajuan.*')
            ->join(
                'registrasi_ulang',
                'registrasi_ulang.id = detail_kpj_pengajuan.pengajuan_id'
            )
            ->where('detail_kpj_pengajuan.id', (int) $id)
            ->where('registrasi_ulang.peserta_id', (int) $peserta['id'])
            ->get()
            ->getRowArray();

        if (!$kpj) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data KPJ tidak ditemukan.'
            );
        }

        $namaFile = basename($kpj['nama_file'] ?? '');

        if ($namaFile === '' || $namaFile === '.') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Nama file KPJ tidak ditemukan.'
            );
        }

        // Folder penyimpanan file KPJ
        $pathFile = WRITEPATH . 'uploads/dokumen_pengajuan/' . $namaFile;

        return $this->tampilkanFile($pathFile, $namaFile);
    }

    // ==================================================
    // MENAMPILKAN FILE GAMBAR / PDF
    // ==================================================
    private function tampilkanFile($pathFile, $namaFile)
    {
        if (!is_file($pathFile) || !is_readable($pathFile)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'File tidak ditemukan.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($pathFile);

        $formatDiizinkan = [
            'image/jpeg',
            'image/png',
            'application/pdf',
        ];

        if (!in_array($mimeType, $formatDiizinkan, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Format file tidak didukung.'
            );
        }

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($pathFile));
        header('Content-Disposition: inline; filename="' . $namaFile . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');

        readfile($pathFile);
        exit;
    }
}
