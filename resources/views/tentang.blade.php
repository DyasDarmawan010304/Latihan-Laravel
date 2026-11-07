@extends('layouts.utama')

@section('judul', 'Tentang')

@section('isi')
    <h1>Ini tentang</h1>
    <p>Halo, {{ $nama }}!</p>

    <ul>
    @foreach ($hobi as $item)
        <li>{{ $item }}</li>
    @endforeach
</ul>   
@endsection