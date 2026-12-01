<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('beranda');
    }

    public function loginPengelola(): string
    {
        return view('login_pilihan');
    }
}
