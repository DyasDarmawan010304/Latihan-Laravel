@extends('layouts.app')

@section('judul', 'Tambah Catatan')

@section('isi')
    <h1>Tambah Catatan</h1>

    <form method="POST" action="/catatan">
        @csrf

        <p>
            <label>Judul</label><br>
            <input type="text" name="judul">
        </p>

        <p>
            <label>Isi</label><br>
            <textarea name="isi" rows="5"></textarea>
        </p>

        <button type="submit">Simpan</button>
    </form>
@endsection