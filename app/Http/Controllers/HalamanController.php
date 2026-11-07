<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Catatan;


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

    public function daftarCatatan()
    {
        $daftar = Catatan::all();

        return view('catatan', ['daftar' => $daftar]);
    }

    public function formCatatan()
    {
        return view('catatan-tambah');
    }

    public function simpanCatatan(Request $request)
    {
        Catatan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

    return redirect('/catatan');
    }

}
