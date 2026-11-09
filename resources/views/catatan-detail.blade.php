@extends('layouts.utama')

@section('judul', 'Detail Catatan')

@section('isi')
    <h1>{{ $catatan->judul }}</h1>
    <p>{{ $catatan->isi }}</p>
    <p><a href="{{ route('catatan.show', $item->id) }}">Lihat</a>
@endsection