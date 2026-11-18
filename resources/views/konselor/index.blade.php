@extends('layouts.utama')

@section('judul', 'Kiriman Siswa')

@section('isi')
    <h1>Kiriman Siswa</h1>

    @forelse ($daftar as $item)
        <p>
            <strong>{{ $item->judul }}</strong>
            oleh {{ $item->user->name ?? 'tanpa pemilik' }}
            @if ($item->tanggapan) [{{ $item->status }}] @endif
            <a href="{{ route('konselor.show', $item) }}">Buka</a>
        </p>
    @empty
        <p>Belum ada kiriman.</p>
    @endforelse
@endsection