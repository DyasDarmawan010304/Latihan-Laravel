<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;

class KonselorController extends Controller
{
    public function index()
    {
        $daftar = Catatan::with('user')->latest()->get();

        return view('konselor.index', ['daftar' => $daftar]);
    }

    public function show(Catatan $catatan)
    {
        return view('konselor.show', ['catatan' => $catatan]);
    }

    public function update(Request $request, Catatan $catatan)
    {
        $data = $request->validate([
            'tanggapan' => 'required|max:2000',
        ]);

        $catatan->update($data);

        return redirect()->route('konselor.show', $catatan)
            ->with('sukses', 'Tanggapan disimpan.');
    }
}