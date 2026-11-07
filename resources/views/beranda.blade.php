@extends('layouts.utama')

@section('judul', 'Beranda')

@section('isi')
    <h1>Ini beranda</h1>
    <p>Halo, {{ $nama }}!</p>

    <ul>
    @foreach ($hobi as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>
@endsection