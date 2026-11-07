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
            <a href="/catatan">Catatan</a> |
            <a href="/catatan/tambah">Tambah Catatan</a>
        </nav>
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