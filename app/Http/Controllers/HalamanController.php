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
        $daftar = auth()->user()->catatan;

        return view('catatan', ['daftar' => $daftar]);
    }

    public function formCatatan()
    {
        return view('catatan-tambah');
    }

    public function simpanCatatan(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|max:100',
            'isi'   => 'required',
            ],[
            'judul.required' => 'Judul wajib diisi.',
            'judul.max'      => 'Judul maksimal 100 karakter.',
            'isi.required'    => 'Isi catatan wajib diisi.',
            ]);

            $data['user_id'] = auth()->id();

            Catatan::create($data);

            return redirect('/catatan');
    }

    public function detailCatatan($id)
    {
        $catatan = auth()->user()->catatan()->findOrFail($id);

        return view('catatan-detail', ['catatan' => $catatan]);
    }

}
