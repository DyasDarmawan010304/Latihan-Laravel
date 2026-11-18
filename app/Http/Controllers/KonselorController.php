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

        $catatan->tanggapan = $data['tanggapan'];
        $catatan->status = 'menunggu';
        $catatan->disetujui_pada = null;
        $catatan->save();

        return redirect()->route('konselor.show', $catatan)
            ->with('sukses', 'Tanggapan disimpan. Belum tampil ke siswa sampai kamu menyetujuinya.');
    }

    public function setujui(Catatan $catatan)
    {
        if (blank($catatan->tanggapan)) {
            return back()->with('galat', 'Tulis tanggapan dulu sebelum menyetujui.');
        }

        $catatan->status = 'disetujui';
        $catatan->disetujui_pada = now();
        $catatan->save();

        return redirect()->route('konselor.show', $catatan)
            ->with('sukses', 'Tanggapan disetujui dan sekarang bisa dilihat siswa.');
    }
}