<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('judul') - Latihan Laravel</title>
</head>
<body>
    <header>
        <h2>Latihan Laravel</h2>
        <nav>
            <a href="/beranda">Beranda</a> |
            <a href="/tentang">Tentang</a> |
            <a href="{{ route('catatan.index') }}">Catatan</a> | 
            <a href="{{ route('catatan.create') }}">Tambah Catatan</a> |
        </nav>

        @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->peran }})</span>
        @endauth

        @if (auth()->check() && auth()->user()->peran === 'konselor')
            <a href="{{ route('konselor.index') }}">Halaman Konselor</a>
        @endif

        <hr>
    </header>

    <main>
        @yield('isi')
    </main>

    <footer>
        <hr>
        <p>Dibuat untuk belajar</p>
    </footer>
</body>
</html>