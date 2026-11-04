<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function beranda()
    {
        return 'Ini beranda';
    }

    public function tentang()
    {
        return 'Ini halaman tentang';
    }
    public function sapa($nama)
    {
        return 'Halo, ' . $nama;
    }
}
