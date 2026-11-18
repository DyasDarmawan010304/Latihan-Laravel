@extends('layouts.utama')

@section('judul', 'Detail Kiriman')

@section('isi')
    <h1>{{ $catatan->judul }}</h1>
    <p>Oleh: {{ $catatan->user->name ?? 'tanpa pemilik' }}</p>
    <p>{{ $catatan->isi }}</p>

    <hr>

    @if (session('sukses'))
        <p style="color: green;">{{ session('sukses') }}</p>
    @endif

    @if (session('galat'))
        <p style="color: red;">{{ session('galat') }}</p>
    @endif

    <p>Status: <strong>{{ $catatan->status }}</strong>
        @if ($catatan->disetujui_pada)
            (disetujui {{ $catatan->disetujui_pada->format('d M Y H:i') }})
        @endif
    </p>

    <form method="POST" action="{{ route('konselor.update', $catatan) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Tanggapan konselor</label><br>
            <textarea name="tanggapan" rows="5">{{ old('tanggapan', $catatan->tanggapan) }}</textarea>
        </p>
        @error('tanggapan')
            <div style="color: red;">{{ $message }}</div>
        @enderror

        <button type="submit">Simpan Tanggapan</button>
    </form>

    @if ($catatan->status !== 'disetujui')
        <form method="POST" action="{{ route('konselor.setujui', $catatan) }}">
            @csrf
            <button type="submit">Setujui dan Tampilkan ke Siswa</button>
        </form>
    @endif

    <p><a href="{{ route('konselor.index') }}">Kembali</a></p>
@endsection