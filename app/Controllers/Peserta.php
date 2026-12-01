<?php

namespace App\Controllers;

use App\Models\PesertaModel;
use App\Models\KontakDaruratModel;

class Peserta extends BaseController
{
    /**
     * Dashboard peserta.
     */
    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('login'));
        }

        if (session()->get('role') !== 'peserta') {
            return redirect()->to(site_url('login'));
        }

        $db = \Config\Database::connect();
        $pesertaModel = new PesertaModel();

        $peserta = $pesertaModel
            ->where('user_id', session()->get('user_id'))
            ->first();

        $pengajuan = null;
        $daftarPengajuan = [];

        $jumlahDiajukan = 0;
        $jumlahDiverifikasi = 0;
        $jumlahDisetujui = 0;

        if ($peserta) {
            $pesertaId = $peserta['id'];

            // Ambil pengajuan terakhir.
            $pengajuan = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            // Ambil seluruh riwayat pengajuan.
            $daftarPengajuan = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

            // 1. DIAJUKAN
            // Menghitung seluruh pengajuan, apa pun statusnya.
            // Jumlah tidak berkurang meskipun pengajuan sudah selesai.
            $jumlahDiajukan = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->countAllResults();

            // 2. DIVERIFIKASI
            // Menghitung pengajuan yang sedang berada pada tahap verifikasi.
            $jumlahDiverifikasi = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->whereIn('status', [
                    'selesai_verifikasi',
                    'menunggu_approval'
                ])
                ->countAllResults();

            // 3. DISETUJUI
            // Menghitung pengajuan yang sudah diterima.
            $jumlahDisetujui = $db->table('registrasi_ulang')
                ->where('peserta_id', $pesertaId)
                ->where('status', 'diterima')
                ->countAllResults();
        }

        return view('peserta/dashboard', [
            'peserta' => $peserta,
            'pengajuan' => $pengajuan,
            'daftarPengajuan' => $daftarPengajuan,

            'jumlahDiajukan' => $jumlahDiajukan,
            'jumlahDiverifikasi' => $jumlahDiverifikasi,
            'jumlahDisetujui' => $jumlahDisetujui,

            // Kompatibilitas dengan view lama.
            'jumlahMenungguPemeriksaan' => $jumlahDiajukan,
        ]);
    }

    /**
     * Menampilkan halaman kontak darurat.
     */
    public function kontakDarurat()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $pesertaModel = new PesertaModel();

        $peserta = $pesertaModel
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$peserta) {
            return redirect()->to(site_url('peserta/dashboard'))
                ->with('error', 'Data peserta belum ditemukan.');
        }

        $kontakModel = new KontakDaruratModel();

        $kontak = $kontakModel
            ->where('peserta_id', $peserta['id'])
            ->first();

        return view('peserta/kontak_darurat', [
            'kontak' => $kontak,
        ]);
    }

    /**
     * Menyimpan kontak darurat.
     */
    public function simpanKontakDarurat()
    {
        if (
            !session()->get('logged_in') ||
            session()->get('role') !== 'peserta'
        ) {
            return redirect()->to(site_url('login'));
        }

        $rules = [
            'nama_keluarga' => 'required|max_length[100]',
            'hubungan' => 'required|max_length[50]',
            'no_hp' => 'required|max_length[20]',
            'email' => 'permit_empty|valid_email|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Periksa kembali data kontak darurat.');
        }

        $pesertaModel = new PesertaModel();

        $peserta = $pesertaModel
            ->where('user_id', session()->get('user_id'))
            ->first();

        if (!$peserta) {
            return redirect()->to(site_url('peserta/dashboard'))
                ->with('error', 'Data peserta belum ditemukan.');
        }

        $kontakModel = new KontakDaruratModel();

        $data = [
            'peserta_id' => $peserta['id'],
            'nama_kontak' => trim($this->request->getPost('nama_keluarga')),
            'hubungan' => trim($this->request->getPost('hubungan')),
            'no_hp' => trim($this->request->getPost('no_hp')),
            'email' => trim($this->request->getPost('email')) ?: null,
        ];

        $kontakLama = $kontakModel
            ->where('peserta_id', $peserta['id'])
            ->first();

        if ($kontakLama) {
            $kontakModel->update($kontakLama['id'], $data);
        } else {
            $kontakModel->insert($data);
        }

        return redirect()->to(site_url('peserta/kontak-darurat'))
            ->with('success', 'Kontak darurat berhasil disimpan.');
    }
}
