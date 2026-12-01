<?php

namespace App\Controllers;

class Bahasa extends BaseController
{
    public function ubah($bahasa = 'id')
    {
        // Batasi pilihan bahasa yang tersedia
        if (!in_array($bahasa, ['id', 'en'], true)) {
            $bahasa = 'id';
        }

        // Simpan pilihan bahasa ke session
        session()->set('bahasa', $bahasa);

        // Kembali ke halaman beranda
        return redirect()->to(base_url('/'));
    }
}