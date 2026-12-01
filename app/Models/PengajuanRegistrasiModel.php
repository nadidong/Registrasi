<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanRegistrasiModel extends Model
{
    protected $table            = 'registrasi_ulang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'peserta_id',
        'jenis_pengajuan',
        'keterangan',
        'tanggal_pengajuan',
        'status',
        'catatan_petugas',
        'diverifikasi_oleh',
        'tanggal_verifikasi',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
