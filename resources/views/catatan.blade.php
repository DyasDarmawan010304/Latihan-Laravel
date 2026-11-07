@extends('layouts.utama')

@section('judul', 'Daftar Catatan')

@section('isi')
    <h1>Daftar Catatan</h1>

   @forelse ($daftar as $item)
    <h3>{{ $item->judul }}</h3>
    <p>{{ $item->isi }}</p>
    <hr>
@empty
    <p>Belum ada catatan.</p>
@endforelse
@endsection
