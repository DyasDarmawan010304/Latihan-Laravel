<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;



class HalamanController extends Controller
{
    public function beranda()
    {
        return view('beranda', [
            'nama' => '${nama}',
            'hobi' => ['Coding', 'Membaca', 'Musik'],
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'nama' => '${nama}',
            'hobi' => ['Coding', 'Membaca', 'Musik'],
        ]);
    }

}
