@extends('layouts.utama')

@section('judul', 'Tambah Catatan')

@section('isi')
    <h1>Tambah Catatan</h1>

    <form method="POST" action="{{ route('catatan.store') }}">
        @csrf

        <p>
            <label>Judul</label><br>
            <input type="text" name="judul" value="{{ old('judul') }}">
                @error('judul')
                    <div style="color: red;">{{ $message }}</div>
                @enderror
        </p>

        <p>
            <label>Isi</label><br>
            <textarea name="isi" rows="5">{{ old('isi') }}</textarea>
                @error('isi')
                    <div style="color: red;">{{ $message }}</div>
                @enderror
        </p>

        <button type="submit">Simpan</button>
    </form>
@endsection