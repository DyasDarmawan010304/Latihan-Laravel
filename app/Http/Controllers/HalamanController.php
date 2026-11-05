<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HalamanController extends Controller
{
    public function beranda()
    {
        return view('beranda', [
            'nama' => 'Dyas',
            'hobi' => ['Coding', 'Membaca', 'Musik'],
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'nama' => 'Dyas',
            'hobi' => ['Coding', 'Membaca', 'Musik'],
        ]);
    }
    public function sapa($nama)
    {
        return 'Halo, ' . $nama;
    }
}
