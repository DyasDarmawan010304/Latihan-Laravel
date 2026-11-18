@extends('layouts.utama')

@section('judul', 'Detail Catatan')

@section('isi')
    <h1>{{ $catatan->judul }}</h1>
    <p>{{ $catatan->isi }}</p>

    <hr>

    @if ($catatan->status === 'disetujui')
        <h3>Tanggapan Konselor</h3>
        <p>{{ $catatan->tanggapan }}</p>
    @else
        <p><em>Tanggapan sedang ditinjau konselor.</em></p>
    @endif

    <p><a href="{{ route('catatan.index') }}">Kembali</a></p>
@endsection