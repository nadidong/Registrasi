<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPengajuanModel extends Model
{
    protected $table            = 'detail_pengajuan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'registrasi_ulang_id',
        'alamat_baru',
        'no_hp_baru',
        'email_baru',
        'nama_kontak_baru',
        'hubungan_baru',
        'no_hp_darurat_baru',
        'email_darurat_baru',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
