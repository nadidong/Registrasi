<?php

namespace App\Controllers;

use App\Models\UserModel;

class PerbaikiPassword extends BaseController
{
    public function index()
    {
        if (ENVIRONMENT === 'production') {
            return $this->response->setStatusCode(404);
        }

        $akun = [
            '3276011708900001' => 'Andi123!',
            '3276010902880002' => 'Budi123!',
            '3276016411950003' => 'Citra123!',
            '3276010605920004' => 'Dimas123!',
            '3276015301970005' => 'Eka123!',
        ];

        $model = new UserModel();

        foreach ($akun as $nik => $password) {
            $user = $model->where('nik', $nik)->first();

            if ($user && $user['role'] === 'peserta') {
                $model->update($user['id'], [
                    'password' => password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    ),
                ]);
            }
        }

        return 'Proses selesai. Silakan coba login dengan akun dummy.';
    }
}
