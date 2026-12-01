<?php

namespace App\Controllers;

class TesDatabase extends BaseController
{
    public function index()
    {
        try {
            $db = \Config\Database::connect();
            $db->connect();

            return 'Berhasil! Website terhubung ke database db_registrasi_bpjs.';
        } catch (\Throwable $e) {
            return 'Koneksi database gagal. Periksa kembali pengaturan database di file .env.';
        }
    }
}