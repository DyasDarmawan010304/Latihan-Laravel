<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;


class CatatanController extends Controller
{
     public function index()
    {
        $daftar = auth()->user()->catatan;

        return view('catatan', ['daftar' => $daftar]);
    }

    public function create()
    {
        return view('catatan-tambah');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|max:100',
            'isi'   => 'required',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.max'      => 'Judul maksimal 100 karakter.',
            'isi.required'   => 'Isi catatan wajib diisi.',
        ]);

        $data['user_id'] = auth()->id();

        Catatan::create($data);

        return redirect('/catatan');
    }

    public function show($id)
    {
        $catatan = auth()->user()->catatan()->findOrFail($id);

        return view('catatan-detail', ['catatan' => $catatan]);
    }

}
