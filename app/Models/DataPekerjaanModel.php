<?php

namespace App\Models;

use CodeIgniter\Model;

class DataPekerjaanModel extends Model
{
    protected $table            = 'data_pekerjaan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'pengajuan_id',
        'status_pekerjaan',
        'nama_perusahaan',
        'jabatan',
        'alamat_perusahaan',
        'no_telp_perusahaan',
        'nama_pemilik_rekening',
        'nama_bank',
        'nomor_rekening',
        'created_at'
    ];

    protected $useTimestamps = false;
}
