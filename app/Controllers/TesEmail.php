<?php

namespace App\Controllers;

class TesEmail extends BaseController
{
    public function index()
    {
        $email = \Config\Services::email();

        $email->setFrom(env('email.fromEmail'), env('email.fromName'));
        $email->setTo('nadidong9@gmail.com');
        $email->setSubject('Tes Email OTP BPJAMSOSTEK');
        $email->setMessage('<h3>Berhasil!</h3><p>Gmail sudah terhubung dengan website registrasi ulang.</p>');

        if ($email->send()) {
            return 'BERHASIL! Email tes sudah dikirim.';
        }

        return '<pre>' . esc($email->printDebugger(['headers', 'subject'])) . '</pre>';
    }
}