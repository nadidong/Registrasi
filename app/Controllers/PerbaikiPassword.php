<?php

namespace App\Controllers;

use App\Models\UserModel;

class PerbaikiPassword extends BaseController
{
    public function index()
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(404);
        }

        $akun = [];

        for ($i = 1; $i <= 5; $i++) {
            $nik = env("DUMMY_NIK_$i");
            $password = env("DUMMY_PASSWORD_$i");

            if (!empty($nik) && !empty($password)) {
                $akun[$nik] = $password;
            }
        }

        if (empty($akun)) {
            return 'Data akun dummy tidak ditemukan di .env.';
        }

        $model = new UserModel();
        $berhasil = 0;

        foreach ($akun as $nik => $password) {
            $user = $model->where('nik', $nik)->first();

            if ($user && $user['role'] === 'peserta') {
                $model->update($user['id'], [
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ]);

                $berhasil++;
            }
        }

        return "Proses selesai. $berhasil akun dummy berhasil diperbarui.";
    }
}
