<?php

// ======================================================
// HELPER
// ======================================================

$ambil = function ($data, $kolom, $default = '-') {
    if (is_array($data)) {
        $nilai = $data[$kolom] ?? $default;
    } elseif (is_object($data)) {
        $nilai = $data->$kolom ?? $default;
    } else {
        $nilai = $default;
    }

    return ($nilai === null || trim((string) $nilai) === '')
        ? $default
        : $nilai;
};

$tampilkan = function ($value) {
    if ($value === null || trim((string) $value) === '') {
        return '-';
    }

    return esc($value);
};

$formatTanggal = function ($value) {
    if (empty($value) || $value === '-') {
        return '-';
    }

    $waktu = strtotime($value);
    return $waktu ? date('d-m-Y', $waktu) : $value;
};

$hitungPersen = function ($lama, $baru, $jenis = 'teks') {
    if (
        $lama === null || $baru === null ||
        trim((string) $lama) === '' ||
        trim((string) $baru) === '' ||
        $lama === '-' || $baru === '-'
    ) {
        return null;
    }

    if ($jenis === 'tanggal') {
        $tanggalLama = strtotime($lama);
        $tanggalBaru = strtotime($baru);

        if (!$tanggalLama || !$tanggalBaru) {
            return null;
        }

        return date('Y-m-d', $tanggalLama) === date('Y-m-d', $tanggalBaru)
            ? 100
            : 0;
    }

    similar_text(
        strtolower(trim((string) $lama)),
        strtolower(trim((string) $baru)),
        $persen
    );

    return round($persen);
};

// ======================================================
// DATA PESERTA LAMA
// ======================================================

$namaLama = $ambil($pengajuan, 'nama');
$nikLama = $ambil($pengajuan, 'nik');
$emailLama = $ambil($pengajuan, 'email_lama');
$hpLama = $ambil($pengajuan, 'no_hp_lama');
$alamatLama = $ambil($pengajuan, 'alamat_lama');
$kpjLama = $ambil($pengajuan, 'nomor_kpj');
$tanggalLahirLama = $ambil($pengajuan, 'tanggal_lahir_peserta');

// ======================================================
// DATA PENGAJUAN BARU
// ======================================================

$namaBaru = $ambil($dataDiri, 'nama_lengkap');
$tempatLahirBaru = $ambil($dataDiri, 'tempat_lahir');
$tanggalLahirBaru = $ambil($dataDiri, 'tanggal_lahir');
$nikBaru = $ambil($dataDiri, 'nik');

$emailBaru = $ambil(
    $detail,
    'email_baru',
    $ambil($dataDiri, 'email')
);

$hpBaru = $ambil(
    $detail,
    'no_hp_baru',
    $ambil($dataDiri, 'no_hp')
);

$alamatBaru = $ambil(
    $detail,
    'alamat_baru',
    $ambil($dataDiri, 'domisili')
);

$status = $ambil($pengajuan, 'status');
$idPengajuan = $ambil($pengajuan, 'id');

// ======================================================
// DATA PENDUKUNG
// ======================================================

$keluarga = $keluarga ?? [];
$kontakDarurat = $kontakDarurat ?? [];
$pekerjaan = $pekerjaan ?? [];
$rekening = $rekening ?? [];
$kepesertaan = $kepesertaan ?? [];
$dokumen = $dokumen ?? [];
$riwayat = $riwayat ?? [];
$detailKPJ = $detailKPJ ?? [];

// ======================================================
// MENYIAPKAN DAFTAR KPJ BARU
// ======================================================

$daftarKpjBaru = [];

if (!empty($detailKPJ)) {
    foreach ($detailKPJ as $itemKPJ) {
        $nomorKPJ = $ambil($itemKPJ, 'nomor_kpj', '');

        if ($nomorKPJ !== '' && $nomorKPJ !== '-') {
            $daftarKpjBaru[] = [
                'nomor_urut' => $ambil(
                    $itemKPJ,
                    'nomor_urut',
                    count($daftarKpjBaru) + 1
                ),
                'nomor_kpj' => $nomorKPJ,
            ];
        }
    }
}

if (empty($daftarKpjBaru)) {
    $nomorKPJUtama = $ambil(
        $kepesertaan,
        'nomor_kpj_utama',
        $ambil($dataDiri, 'nomor_kpj_utama', '')
    );

    if ($nomorKPJUtama !== '' && $nomorKPJUtama !== '-') {
        $daftarKpjBaru[] = [
            'nomor_urut' => 1,
            'nomor_kpj' => $nomorKPJUtama,
        ];
    }

    foreach (['nomor_kpj_1', 'nomor_kpj_2', 'nomor_kpj_3'] as $index => $kolomKPJ) {
        $nomorKPJ = $ambil(
            $kepesertaan,
            $kolomKPJ,
            $ambil($dataDiri, $kolomKPJ, '')
        );

        if ($nomorKPJ !== '' && $nomorKPJ !== '-') {
            $daftarKpjBaru[] = [
                'nomor_urut' => count($daftarKpjBaru) + 1,
                'nomor_kpj' => $nomorKPJ,
            ];
        }
    }
}

usort($daftarKpjBaru, function ($a, $b) {
    return (int) $a['nomor_urut'] <=> (int) $b['nomor_urut'];
});

// ======================================================
// PERBANDINGAN BERDASARKAN KATEGORI PENGAJUAN
// ======================================================

$snapshotLama = $snapshotLama ?? [];

$dataUtamaLama = $snapshotLama['data_utama'] ?? [];
$dataPengajuanLama = $snapshotLama['data_pengajuan'] ?? [];

$pesertaLama = $dataUtamaLama['peserta'] ?? [];
$userLama = $dataUtamaLama['user'] ?? [];

$detailDataDiriLama = $dataPengajuanLama['detail_data_diri'] ?? [];
$keluargaLama = $dataPengajuanLama['susunan_keluarga'] ?? [];
$pekerjaanLama = $dataPengajuanLama['data_pekerjaan'] ?? [];
$kpjLamaDetail = $dataPengajuanLama['detail_kpj_pengajuan'] ?? [];

$detailLama = $dataPengajuanLama['detail_pengajuan'] ?? [];

// ------------------------------------------------------
// MEMBACA KATEGORI PENGAJUAN
// ------------------------------------------------------

$jenisPengajuan = $ambil($pengajuan, 'jenis_pengajuan', '');

$jenisPengajuan = strtolower(trim((string) $jenisPengajuan));

$kategoriPengajuan = [];

// Data Pribadi dan Kepesertaan
if (str_contains($jenisPengajuan, 'data pribadi')) {
    $kategoriPengajuan[] = 'data_pribadi_kepesertaan';
}

// Susunan Keluarga
if (str_contains($jenisPengajuan, 'susunan keluarga')) {
    $kategoriPengajuan[] = 'susunan_keluarga';
}

// Data Pekerjaan
if (str_contains($jenisPengajuan, 'pekerjaan')) {
    $kategoriPengajuan[] = 'pekerjaan';
}

// Data Rekening
if (str_contains($jenisPengajuan, 'rekening')) {
    $kategoriPengajuan[] = 'rekening';
}

// ------------------------------------------------------
// FUNGSI MEMBUAT BARIS PERBANDINGAN
// ------------------------------------------------------

$buatBaris = function ($label, $lama, $baru, $jenis = 'teks') {
    return [
        'label' => $label,
        'lama' => $lama,
        'baru' => $baru,
        'jenis' => $jenis,
    ];
};

$perbandinganKategori = [];

// ------------------------------------------------------
// 1. DATA PRIBADI DAN KEPESERTAAN
// ------------------------------------------------------

if (in_array('data_pribadi_kepesertaan', $kategoriPengajuan, true)) {

    $barisDataPribadi = [
        $buatBaris(
            'Nama Lengkap',
            $ambil($userLama, 'nama'),
            $ambil($dataDiri, 'nama_lengkap')
        ),

        $buatBaris(
            'NIK',
            $ambil($userLama, 'nik'),
            $ambil($dataDiri, 'nik')
        ),

        $buatBaris(
            'Tempat Lahir',
            $ambil($detailDataDiriLama, 'tempat_lahir'),
            $ambil($dataDiri, 'tempat_lahir')
        ),

        $buatBaris(
            'Tanggal Lahir',
            $ambil($pesertaLama, 'tanggal_lahir'),
            $ambil($dataDiri, 'tanggal_lahir'),
            'tanggal'
        ),

        $buatBaris(
            'Nama Ibu Kandung',
            $ambil($detailDataDiriLama, 'nama_ibu_kandung'),
            $ambil($dataDiri, 'nama_ibu_kandung')
        ),

        $buatBaris(
            'Email',
            $ambil($userLama, 'email'),
            $ambil($detail, 'email_baru', $ambil($dataDiri, 'email'))
        ),

        $buatBaris(
            'Nomor HP',
            $ambil($userLama, 'no_hp'),
            $ambil($detail, 'no_hp_baru', $ambil($dataDiri, 'no_hp'))
        ),

        $buatBaris(
            'Alamat KTP',
            $ambil($detailDataDiriLama, 'alamat_ktp'),
            $ambil($dataDiri, 'alamat_ktp')
        ),

        $buatBaris(
            'Alamat Domisili',
            $ambil($pesertaLama, 'alamat'),
            $ambil($detail, 'alamat_baru', $ambil($dataDiri, 'domisili'))
        ),

        $buatBaris(
            'Nomor KK',
            $ambil($detailDataDiriLama, 'no_kk'),
            $ambil($dataDiri, 'no_kk')
        ),
    ];

    // Membandingkan KPJ berdasarkan nomor urut.
    $barisKpj = [];

    $kpjLamaByUrut = [];

    foreach ($kpjLamaDetail as $item) {
        $urut = (int) $ambil($item, 'nomor_urut', 0);

        if ($urut > 0) {
            $kpjLamaByUrut[$urut] = $ambil($item, 'nomor_kpj');
        }
    }

    if (empty($kpjLamaByUrut)) {
        $kpjLamaByUrut[1] = $ambil($pesertaLama, 'nomor_kpj');
    }

    foreach ($daftarKpjBaru as $item) {
        $urut = (int) $item['nomor_urut'];

        $barisKpj[] = $buatBaris(
            'Nomor KPJ ' . $urut,
            $kpjLamaByUrut[$urut] ?? '-',
            $item['nomor_kpj']
        );
    }

    $perbandinganKategori[] = [
        'judul' => 'Data Diri',
        'baris' => $barisDataPribadi,
    ];

    if (!empty($barisKpj)) {
        $perbandinganKategori[] = [
            'judul' => 'Data Kepesertaan',
            'baris' => $barisKpj,
        ];
    }
}

// ------------------------------------------------------
// 2. SUSUNAN KELUARGA
// ------------------------------------------------------

if (in_array('susunan_keluarga', $kategoriPengajuan, true)) {

    $ringkasKeluarga = function ($data) use ($ambil) {
        if (empty($data)) {
            return '-';
        }

        $hasil = [];

        foreach ($data as $anggota) {
            $hasil[] = implode(' | ', [
                $ambil($anggota, 'nama'),
                $ambil($anggota, 'hubungan'),
                $ambil($anggota, 'tempat_lahir'),
                $ambil($anggota, 'tanggal_lahir'),
                $ambil($anggota, 'jenis_kelamin'),
                $ambil($anggota, 'no_hp'),
            ]);
        }

        return implode("\n", $hasil);
    };

    $perbandinganKategori[] = [
        'judul' => 'Susunan Keluarga',
        'baris' => [
            $buatBaris(
                'Jumlah Anggota Keluarga',
                (string) count($keluargaLama),
                (string) count($keluarga)
            ),

            $buatBaris(
                'Rincian Anggota Keluarga',
                $ringkasKeluarga($keluargaLama),
                $ringkasKeluarga($keluarga)
            ),
        ],
    ];
}

// ------------------------------------------------------
// 3. DATA PEKERJAAN
// ------------------------------------------------------

if (in_array('pekerjaan', $kategoriPengajuan, true)) {

    $perbandinganKategori[] = [
        'judul' => 'Data Pekerjaan',
        'baris' => [
            $buatBaris(
                'Status Pekerjaan',
                $ambil($pekerjaanLama, 'status_pekerjaan'),
                $ambil($pekerjaan, 'status_pekerjaan')
            ),

            $buatBaris(
                'Nama Perusahaan',
                $ambil($pekerjaanLama, 'nama_perusahaan'),
                $ambil($pekerjaan, 'nama_perusahaan')
            ),

            $buatBaris(
                'Jabatan',
                $ambil($pekerjaanLama, 'jabatan'),
                $ambil($pekerjaan, 'jabatan')
            ),

            $buatBaris(
                'Nomor Telepon Perusahaan',
                $ambil($pekerjaanLama, 'no_telp_perusahaan'),
                $ambil($pekerjaan, 'no_telp_perusahaan')
            ),

            $buatBaris(
                'Alamat Perusahaan',
                $ambil($pekerjaanLama, 'alamat_perusahaan'),
                $ambil($pekerjaan, 'alamat_perusahaan')
            ),
        ],
    ];
}

// ------------------------------------------------------
// 4. DATA REKENING
// ------------------------------------------------------

if (in_array('rekening', $kategoriPengajuan, true)) {

    $perbandinganKategori[] = [
        'judul' => 'Data Rekening',
        'baris' => [
            $buatBaris(
                'Nama Pemilik Rekening',
                $ambil($pekerjaanLama, 'nama_pemilik_rekening'),
                $ambil($rekening, 'nama_pemilik_rekening', $ambil($pekerjaan, 'nama_pemilik_rekening'))
            ),

            $buatBaris(
                'Nama Bank',
                $ambil($pekerjaanLama, 'nama_bank'),
                $ambil($rekening, 'nama_bank', $ambil($pekerjaan, 'nama_bank'))
            ),

            $buatBaris(
                'Nomor Rekening',
                $ambil($pekerjaanLama, 'nomor_rekening'),
                $ambil($rekening, 'nomor_rekening', $ambil($pekerjaan, 'nomor_rekening'))
            ),
        ],
    ];
}

// ======================================================
// STATUS
// ======================================================

$kelasStatus = [
    'menunggu' => 'status-menunggu',
    'perlu_perbaikan' => 'status-perbaikan',
    'menunggu_pemeriksaan_ulang' => 'status-pemeriksaan',
    'selesai_verifikasi' => 'status-selesai',
    'menunggu_approval' => 'status-approval',
    'diterima' => 'status-diterima',
    'ditolak' => 'status-ditolak',
];

$labelStatus = [
    'menunggu' => 'Menunggu Pemeriksaan',
    'perlu_perbaikan' => 'Perlu Perbaikan',
    'menunggu_pemeriksaan_ulang' => 'Menunggu Pemeriksaan Ulang',
    'selesai_verifikasi' => 'Selesai Verifikasi',
    'menunggu_approval' => 'Menunggu Approval',
    'diterima' => 'Disetujui',
    'ditolak' => 'Ditolak',
];

$statusAkhir = in_array($status, ['diterima', 'ditolak'], true);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pengajuan | BPJAMSOSTEK</title>
    <link rel="icon" type="image/svg+xml" href="https://upload.wikimedia.org/wikipedia/commons/c/c3/BPJS_Ketenagakerjaan_logo.svg">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f7fc;
            color: #263746;
        }

        /* HEADER */

        .navbar {
            background: linear-gradient(110deg, #0877bd, #07518a);
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .navbar h2 {
            font-size: 21px;
        }

        .navbar p {
            font-size: 12px;
            margin-top: 6px;
            color: #e5f4ff;
        }

        .btn-back-header {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: #0877bd;
            padding: 11px 18px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            transition: background .2s;
        }

        .btn-back-header:hover {
            background: #eaf5ff;
        }

        /* CONTAINER */

        .container {
            max-width: 1550px;
            margin: 35px auto;
            padding: 0 20px 35px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            color: #07518a;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #718096;
            font-size: 13px;
            line-height: 1.8;
        }

        /* CARD */

        .card {
            background: white;
            padding: 24px;
            border: 1px solid #dceaf5;
            border-radius: 17px;
            box-shadow: 0 5px 18px rgba(7, 81, 138, 0.05);
            margin-bottom: 22px;
            min-width: 0;
        }

        .card-title {
            color: #07518a;
            font-size: 18px;
            margin-bottom: 8px;
            padding-bottom: 13px;
            border-bottom: 2px solid #e8f1f8;
        }

        .section-description {
            color: #718096;
            font-size: 12px;
            margin-bottom: 22px;
            line-height: 1.8;
        }

        .subsection {
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #edf2f7;
        }

        .subsection h4 {
            font-size: 14px;
            color: #07518a;
            margin-bottom: 17px;
        }

        /* DATA GRID */

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 28px;
        }

        .data-item {
            min-width: 0;
        }

        .data-item label {
            display: block;
            color: #718096;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .data-item p {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.7;
            overflow-wrap: anywhere;
            color: #263746;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2edf5;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 600px;
        }

        table th {
            background: #e8f5ff;
            color: #07518a;
            text-align: left;
            padding: 14px 12px;
            white-space: nowrap;
        }

        table td {
            padding: 14px 12px;
            border-bottom: 1px solid #edf2f7;
            line-height: 1.7;
            vertical-align: middle;
        }

        table tbody tr:last-child td {
            border-bottom: none;
        }

        table tbody tr:hover {
            background: #f8fbfe;
        }

        .empty {
            color: #9aa6b2;
            font-style: italic;
            font-size: 12px;
            padding: 12px 0;
        }

        .document-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 13px;
            background: #e8f5ff;
            color: #0877bd;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            font-size: 11px;
            white-space: nowrap;
        }

        .document-link:hover {
            background: #d5ebfc;
        }

        /* PERBANDINGAN DATA */

        .comparison-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .comparison-box {
            border: 1px solid #dceaf5;
            border-radius: 12px;
            padding: 20px;
            background: #fff;
            min-width: 0;
        }

        .comparison-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }

        .comparison-heading h4 {
            color: #07518a;
            font-size: 15px;
        }

        .comparison-label {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            background: #e9f1f8;
            color: #07518a;
        }

        .comparison-label.new {
            background: #d9f7e5;
            color: #187443;
        }

        .comparison-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #edf2f7;
            font-size: 12px;
        }

        .comparison-row:last-child {
            border-bottom: none;
        }

        .comparison-row span {
            color: #718096;
            flex: 0 0 40%;
            line-height: 1.6;
        }

        .comparison-row strong {
            text-align: right;
            overflow-wrap: anywhere;
            flex: 1;
            color: #263746;
            line-height: 1.6;
        }

        .kpj-comparison-list {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #e8eef5;
        }

        .kpj-comparison-list h5 {
            color: #07518a;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .kpj-comparison-item {
            padding: 11px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .kpj-comparison-item:last-child {
            border-bottom: none;
        }

        .kpj-comparison-item span {
            display: block;
            color: #718096;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .kpj-comparison-item strong {
            display: block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        /* PERSENTASE */

        .percent-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .percent-item {
            border: 1px solid #dceaf5;
            background: #f7faff;
            border-radius: 10px;
            padding: 18px;
            min-width: 0;
        }

        .percent-item span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .percent-value {
            color: #0878c9;
            font-size: 25px;
            font-weight: bold;
        }

        .percent-value.match {
            color: #16834a;
        }

        .percent-value.different {
            color: #c24135;
        }

        .percent-unavailable {
            color: #9aa6b2;
            font-size: 12px;
            font-weight: 600;
        }

        .percent-note {
            color: #718096;
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.7;
        }

        /* STATUS */

        .status-badge {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .status-menunggu,
        .status-pemeriksaan {
            background: #fff3d6;
            color: #956300;
        }

        .status-perbaikan {
            background: #fff0df;
            color: #a65b12;
        }

        .status-selesai {
            background: #d9f7e5;
            color: #187443;
        }

        .status-approval {
            background: #eeeaff;
            color: #6045a5;
        }

        .status-diterima {
            background: #d9f7e5;
            color: #187443;
        }

        .status-ditolak {
            background: #ffe1e1;
            color: #b42318;
        }

        /* FORM VERIFIKASI */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            color: #34465a;
            margin-bottom: 9px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            border: 1px solid #cbdbea;
            border-radius: 9px;
            padding: 13px 14px;
            font-size: 13px;
            outline: none;
            background: white;
            color: #263746;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #0877bd;
            box-shadow: 0 0 0 3px rgba(8, 119, 189, .08);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-note {
            color: #718096;
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.7;
        }

        .button-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #edf2f7;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 8px;
            padding: 12px 19px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s;
        }

        .btn-back {
            background: #e8f1f8;
            color: #07518a;
        }

        .btn-back:hover {
            background: #d8e9f5;
        }

        .btn-save {
            background: #0877bd;
            color: white;
        }

        .btn-save:hover {
            background: #07518a;
        }

        /* RIWAYAT */

        .history-item {
            padding: 16px 18px;
            border: 1px solid #e2edf5;
            border-left: 4px solid #0877bd;
            background: #f8fbfe;
            margin-bottom: 12px;
            border-radius: 0 9px 9px 0;
        }

        .history-item:last-child {
            margin-bottom: 0;
        }

        .history-item strong {
            display: block;
            color: #07518a;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .history-item p {
            font-size: 12px;
            color: #526477;
            margin-top: 6px;
            line-height: 1.7;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 25px 15px;
            color: #718096;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .navbar {
                padding: 18px 20px;
                flex-wrap: wrap;
            }

            .navbar h2 {
                font-size: 19px;
            }

            .container {
                margin: 25px auto;
                padding: 0 14px 25px;
            }

            .heading h1 {
                font-size: 23px;
            }

            .card {
                padding: 17px;
                border-radius: 13px;
            }

            .data-grid,
            .comparison-grid,
            .percent-grid {
                grid-template-columns: 1fr;
            }

            .comparison-box {
                padding: 16px;
            }

            .button-area {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .button-area .btn {
                width: 100%;
                text-align: center;
            }

            .btn-back-header {
                font-size: 11px;
                padding: 10px 14px;
            }
        }
    </style>
</head>

<body>

<header class="navbar">

    <div>
        <h2>BPJAMSOSTEK</h2>
        <p>Registrasi Ulang Kepesertaan</p>
    </div>

    <a href="<?= site_url('petugas/pengajuan') ?>" class="btn-back-header">
        ← Kembali ke Pengajuan
    </a>

</header>

<main class="container">

    <section class="heading">
        <h1>Detail Pengajuan</h1>
        <p>
            Informasi peserta dan pemeriksaan perubahan data kepesertaan.
            Periksa seluruh data serta dokumen pendukung sebelum menentukan
            tindak lanjut pengajuan.
        </p>
    </section>

    <!-- 1. INFORMASI PESERTA -->

    <section class="card">

        <h3 class="card-title">1. Informasi Peserta</h3>

        <p class="section-description">
            Informasi peserta yang tersimpan sebelum pengajuan perubahan data.
        </p>

        <div class="data-grid">

            <div class="data-item">
                <label>Nama Peserta</label>
                <p><?= $tampilkan($namaLama) ?></p>
            </div>

            <div class="data-item">
                <label>Nomor Induk Kependudukan (NIK)</label>
                <p><?= $tampilkan($nikLama) ?></p>
            </div>

            <div class="data-item">
                <label>Email</label>
                <p><?= $tampilkan($emailLama) ?></p>
            </div>

            <div class="data-item">
                <label>Nomor HP</label>
                <p><?= $tampilkan($hpLama) ?></p>
            </div>

            <div class="data-item">
                <label>Alamat</label>
                <p><?= $tampilkan($alamatLama) ?></p>
            </div>

            <div class="data-item">
                <label>Nomor KPJ</label>
                <p><?= $tampilkan($kpjLama) ?></p>
            </div>

        </div>

    </section>

    <!-- 2. PENGAJUAN PERUBAHAN DATA -->

    <section class="card">

        <h3 class="card-title">2. Pengajuan Perubahan Data</h3>

        <p class="section-description">
            Informasi baru dan data pendukung yang dikirimkan oleh peserta.
        </p>

        <div class="subsection">
            <h4>Data Diri</h4>

            <div class="data-grid">

                <div class="data-item">
                    <label>Nama Baru</label>
                    <p><?= $tampilkan($namaBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>NIK</label>
                    <p><?= $tampilkan($nikBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>Tempat Lahir</label>
                    <p><?= $tampilkan($tempatLahirBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>Tanggal Lahir</label>
                    <p><?= $tampilkan($formatTanggal($tanggalLahirBaru)) ?></p>
                </div>

                <div class="data-item">
                    <label>Nama Ibu Kandung</label>
                    <p><?= $tampilkan($ambil($dataDiri, 'nama_ibu_kandung')) ?></p>
                </div>

                <div class="data-item">
                    <label>Email Baru</label>
                    <p><?= $tampilkan($emailBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>Nomor HP Baru</label>
                    <p><?= $tampilkan($hpBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>Alamat KTP</label>
                    <p><?= $tampilkan($ambil($dataDiri, 'alamat_ktp')) ?></p>
                </div>

                <div class="data-item">
                    <label>Alamat Domisili</label>
                    <p><?= $tampilkan($alamatBaru) ?></p>
                </div>

                <div class="data-item">
                    <label>Nomor KK</label>
                    <p><?= $tampilkan($ambil($dataDiri, 'no_kk')) ?></p>
                </div>

            </div>
        </div>

        <div class="subsection">

            <h4>Susunan Keluarga</h4>

            <?php if (!empty($keluarga)): ?>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Hubungan</th>
                                <th>Nama</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Nomor HP</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($keluarga as $i => $anggota): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $tampilkan($ambil($anggota, 'hubungan')) ?></td>
                                    <td><?= $tampilkan($ambil($anggota, 'nama')) ?></td>
                                    <td>
                                        <?= $tampilkan($ambil($anggota, 'tempat_lahir')) ?>,
                                        <?= $tampilkan($formatTanggal($ambil($anggota, 'tanggal_lahir', ''))) ?>
                                    </td>
                                    <td><?= $tampilkan($ambil($anggota, 'jenis_kelamin')) ?></td>
                                    <td><?= $tampilkan($ambil($anggota, 'no_hp')) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <p class="empty">Tidak ada data susunan keluarga.</p>
            <?php endif; ?>

        </div>

        <div class="subsection">

            <h4>Kontak Darurat</h4>

            <?php if (!empty($kontakDarurat)): ?>

                <?php
                $kontak = isset($kontakDarurat[0])
                    ? $kontakDarurat[0]
                    : $kontakDarurat;
                ?>

                <div class="data-grid">

                    <div class="data-item">
                        <label>Nama Kontak</label>
                        <p><?= $tampilkan($ambil($kontak, 'nama')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Hubungan</label>
                        <p><?= $tampilkan($ambil($kontak, 'hubungan')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Nomor HP</label>
                        <p><?= $tampilkan($ambil($kontak, 'no_hp')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Email</label>
                        <p><?= $tampilkan($ambil($kontak, 'email')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Alamat</label>
                        <p><?= $tampilkan($ambil($kontak, 'alamat')) ?></p>
                    </div>

                </div>

            <?php else: ?>
                <p class="empty">Tidak ada data kontak darurat.</p>
            <?php endif; ?>

        </div>

        <div class="subsection">

            <h4>Data Pekerjaan</h4>

            <?php if (!empty($pekerjaan)): ?>

                <div class="data-grid">

                    <div class="data-item">
                        <label>Status Pekerjaan</label>
                        <p><?= $tampilkan($ambil($pekerjaan, 'status_pekerjaan')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Nama Perusahaan</label>
                        <p><?= $tampilkan($ambil($pekerjaan, 'nama_perusahaan')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Jabatan</label>
                        <p><?= $tampilkan($ambil($pekerjaan, 'jabatan')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Nomor Telepon Perusahaan</label>
                        <p><?= $tampilkan($ambil($pekerjaan, 'no_telp_perusahaan')) ?></p>
                    </div>

                    <div class="data-item">
                        <label>Alamat Perusahaan</label>
                        <p><?= $tampilkan($ambil($pekerjaan, 'alamat_perusahaan')) ?></p>
                    </div>

                </div>

            <?php else: ?>
                <p class="empty">Tidak ada data pekerjaan.</p>
            <?php endif; ?>

        </div>

        <div class="subsection">

            <h4>Data Rekening</h4>

            <div class="data-grid">

                <div class="data-item">
                    <label>Nama Pemilik Rekening</label>
                    <p>
                        <?= $tampilkan($ambil(
                            $rekening,
                            'nama_pemilik_rekening',
                            $ambil($pekerjaan, 'nama_pemilik_rekening')
                        )) ?>
                    </p>
                </div>

                <div class="data-item">
                    <label>Nama Bank</label>
                    <p>
                        <?= $tampilkan($ambil(
                            $rekening,
                            'nama_bank',
                            $ambil($pekerjaan, 'nama_bank')
                        )) ?>
                    </p>
                </div>

                <div class="data-item">
                    <label>Nomor Rekening</label>
                    <p>
                        <?= $tampilkan($ambil(
                            $rekening,
                            'nomor_rekening',
                            $ambil($dataDiri, 'nomor_rekening')
                        )) ?>
                    </p>
                </div>

            </div>

        </div>

        <div class="subsection">

            <h4>Data Kepesertaan</h4>

            <div class="data-grid">

                <div class="data-item">
                    <label>Nomor KPJ 1</label>
                    <p><?= $tampilkan($ambil($kepesertaan, 'nomor_kpj_1', $ambil($dataDiri, 'nomor_kpj_1'))) ?></p>
                </div>

                <div class="data-item">
                    <label>Nomor KPJ 2</label>
                    <p><?= $tampilkan($ambil($kepesertaan, 'nomor_kpj_2', $ambil($dataDiri, 'nomor_kpj_2'))) ?></p>
                </div>

                <div class="data-item">
                    <label>Nomor KPJ 3</label>
                    <p><?= $tampilkan($ambil($kepesertaan, 'nomor_kpj_3', $ambil($dataDiri, 'nomor_kpj_3'))) ?></p>
                </div>

            </div>

        </div>

        <div class="subsection">

            <h4>Dokumen Pengajuan</h4>

            <?php if (!empty($dokumen)): ?>

                <?php $nomorUrutKpjDokumen = 0; ?>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Jenis Dokumen</th>
                                <th>Nama File</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($dokumen as $i => $file): ?>

                                <?php
                                $jenisDokumen = strtoupper(trim(
                                    (string) $ambil($file, 'jenis_dokumen', '')
                                ));

                                if ($jenisDokumen === 'KPJ') {
                                    $nomorUrutKpjDokumen++;
                                    $labelDokumen = 'KPJ ' . $nomorUrutKpjDokumen;
                                } else {
                                    $labelDokumen = $jenisDokumen;
                                }
                                ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $tampilkan($labelDokumen) ?></td>
                                    <td><?= $tampilkan($ambil($file, 'nama_file')) ?></td>
                                    <td>
                                        <a
                                            class="document-link"
                                            href="<?= site_url('petugas/dokumen/' . $ambil($file, 'id')) ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            Lihat Dokumen
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <p class="empty">Tidak ada dokumen yang dilampirkan.</p>
            <?php endif; ?>

        </div>

    </section>

    <!-- 3. PERSENTASE KECOCOKAN -->

<section class="card">

    <h3 class="card-title">3. Persentase Kecocokan</h3>

    <p class="section-description">
        Perbandingan hanya menampilkan kategori data yang diajukan oleh peserta.
        Persentase digunakan sebagai informasi pendukung pemeriksaan petugas.
    </p>

    <?php if (!empty($perbandinganKategori)): ?>

        <?php foreach ($perbandinganKategori as $kategori): ?>

            <div class="subsection">

                <h4><?= esc($kategori['judul']) ?></h4>

                <div class="comparison-grid">

                    <!-- DATA LAMA -->

                    <div class="comparison-box">

                        <div class="comparison-heading">
                            <h4>Informasi Sebelumnya</h4>
                            <span class="comparison-label">Data Lama</span>
                        </div>

                        <?php foreach ($kategori['baris'] as $baris): ?>

                            <div class="comparison-row">

                                <span>
                                    <?= esc($baris['label']) ?>
                                </span>

                                <strong>
                                    <?php if ($baris['label'] === 'Rincian Anggota Keluarga'): ?>
                                        <?= nl2br($tampilkan($baris['lama'])) ?>
                                    <?php elseif ($baris['jenis'] === 'tanggal'): ?>
                                        <?= $tampilkan($formatTanggal($baris['lama'])) ?>
                                    <?php else: ?>
                                        <?= $tampilkan($baris['lama']) ?>
                                    <?php endif; ?>
                                </strong>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <!-- DATA BARU -->

                    <div class="comparison-box">

                        <div class="comparison-heading">
                            <h4>Data Pengajuan</h4>
                            <span class="comparison-label new">Data Baru</span>
                        </div>

                        <?php foreach ($kategori['baris'] as $baris): ?>

                            <div class="comparison-row">

                                <span>
                                    <?= esc($baris['label']) ?>
                                </span>

                                <strong>
                                    <?php if ($baris['label'] === 'Rincian Anggota Keluarga'): ?>
                                        <?= nl2br($tampilkan($baris['baru'])) ?>
                                    <?php elseif ($baris['jenis'] === 'tanggal'): ?>
                                        <?= $tampilkan($formatTanggal($baris['baru'])) ?>
                                    <?php else: ?>
                                        <?= $tampilkan($baris['baru']) ?>
                                    <?php endif; ?>
                                </strong>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

                <!-- HASIL PERSENTASE -->

                <div class="subsection">

                    <h4>Hasil Kecocokan <?= esc($kategori['judul']) ?></h4>

                    <div class="percent-grid">

                        <?php foreach ($kategori['baris'] as $baris): ?>

                            <?php
                            $persen = $hitungPersen(
                                $baris['lama'],
                                $baris['baru'],
                                $baris['jenis']
                            );

                            $kelasPersen = '';

                            if ($persen !== null) {
                                $kelasPersen = $persen === 100
                                    ? 'match'
                                    : 'different';
                            }
                            ?>

                            <div class="percent-item">

                                <span>
                                    <?= esc($baris['label']) ?>
                                </span>

                                <?php if ($persen === null): ?>

                                    <div class="percent-unavailable">
                                        Belum dapat dibandingkan
                                    </div>

                                <?php else: ?>

                                    <div class="percent-value <?= esc($kelasPersen) ?>">
                                        <?= $persen ?>%
                                    </div>

                                    <p class="percent-note">
                                        <?= $persen === 100
                                            ? 'Data lama dan data baru sama.'
                                            : 'Terdapat perbedaan antara data lama dan data baru.' ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <p class="form-note">
            Persentase menunjukkan tingkat kemiripan antara data lama dan data baru,
            bukan keputusan otomatis atas pengajuan. Petugas tetap perlu memeriksa
            dokumen dan informasi pendukung.
        </p>

    <?php else: ?>

        <p class="empty">
            Kategori pengajuan belum dikenali atau belum tersedia untuk dibandingkan.
            Periksa nilai jenis pengajuan pada data registrasi.
        </p>

    <?php endif; ?>

</section>

    <!-- 4. CATATAN DAN VERIFIKASI PETUGAS -->

    <section class="card">

        <h3 class="card-title">4. Catatan Petugas</h3>

        <p class="section-description">
            Tentukan tindak lanjut berdasarkan hasil pemeriksaan data dan dokumen peserta.
        </p>

        <p class="status-badge <?= esc($kelasStatus[$status] ?? '') ?>">
            Status saat ini:
            <?= esc($labelStatus[$status] ?? ucwords(str_replace('_', ' ', $status))) ?>
        </p>

        <?php if (!$statusAkhir): ?>

            <form
                action="<?= site_url('petugas/verifikasi/' . $idPengajuan) ?>"
                method="post"
            >

                <?= csrf_field() ?>

                <div class="form-group">

                    <label for="status">Tindakan Verifikasi</label>

                    <select name="status" id="status" required>

                        <option value="">Pilih Tindakan</option>

                        <?php if (in_array($status, ['menunggu', 'menunggu_pemeriksaan_ulang'], true)): ?>

                            <option value="selesai_verifikasi">
                                Selesai Verifikasi
                            </option>

                            <option value="perlu_perbaikan">
                                Perlu Perbaikan
                            </option>

                        <?php elseif ($status === 'selesai_verifikasi'): ?>

                            <option value="menunggu_approval">
                                Teruskan ke Menunggu Approval
                            </option>

                        <?php elseif ($status === 'menunggu_approval'): ?>

                            <option value="diterima">Disetujui</option>
                            <option value="ditolak">Ditolak</option>

                        <?php endif; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="catatan_petugas">Catatan Petugas</label>

                    <textarea
                        name="catatan_petugas"
                        id="catatan_petugas"
                        placeholder="Tuliskan catatan hasil pemeriksaan..."
                    ><?= esc($ambil($pengajuan, 'catatan_petugas', '')) ?></textarea>

                    <p class="form-note">
                        Catatan wajib diisi apabila memilih Perlu Perbaikan atau Ditolak.
                    </p>

                </div>

                <div class="button-area">

                    <a
                        href="<?= site_url('petugas/pengajuan') ?>"
                        class="btn btn-back"
                    >
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-save">
                        Simpan Verifikasi
                    </button>

                </div>

            </form>

        <?php else: ?>

            <p class="section-description">
                Pengajuan ini sudah selesai diproses dengan status
                <strong><?= esc($labelStatus[$status] ?? $status) ?></strong>.
            </p>

            <div class="form-group">
                <label>Catatan Petugas</label>

                <textarea readonly><?= esc($ambil($pengajuan, 'catatan_petugas', 'Tidak ada catatan.')) ?></textarea>
            </div>

            <a
                href="<?= site_url('petugas/pengajuan') ?>"
                class="btn btn-back"
            >
                Kembali ke Pengajuan
            </a>

        <?php endif; ?>

    </section>

    <!-- 5. RIWAYAT STATUS -->

    <section class="card">

        <h3 class="card-title">5. Riwayat Status Pengajuan</h3>

        <p class="section-description">
            Catatan perubahan status dan proses pengajuan dari waktu ke waktu.
        </p>

        <?php if (!empty($riwayat)): ?>

            <?php foreach ($riwayat as $item): ?>

                <div class="history-item">

                    <strong>
                        <?= esc(ucwords(str_replace(
                            '_',
                            ' ',
                            $ambil($item, 'status_baru')
                        ))) ?>
                    </strong>

                    <p>
                        Dari:
                        <?= esc(ucwords(str_replace(
                            '_',
                            ' ',
                            $ambil($item, 'status_sebelumnya', 'Pengajuan Baru')
                        ))) ?>
                    </p>

                    <p>
                        Waktu:
                        <?= esc($formatTanggal($ambil($item, 'created_at'))) ?>
                    </p>

                    <?php if ($ambil($item, 'catatan', '') !== '-'): ?>
                        <p>
                            Catatan:
                            <?= $tampilkan($ambil($item, 'catatan')) ?>
                        </p>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="empty">Belum ada riwayat perubahan status.</p>

        <?php endif; ?>

    </section>

</main>

<footer>
    BPJAMSOSTEK — Registrasi Ulang Kepesertaan
</footer>

</body>
</html>