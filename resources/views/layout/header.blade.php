<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Aplikasi Manajemen Data Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">
    <h1>Manajemen Data Buku</h1>

    @auth
    <div style="text-align: center;margin: bottom 10px;">
        <p>Anda login sebagai: <strong>{{ auth()->user()->email }}</strong></p>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" class="tombol">Logout</button>
        </form>
    </div>

        <!-- NAVIGATION -->
        <ul class="nav">
            <li><a href="/kategori">Kategori</a></li>
            <li><a href="/penerbit">Penerbit</a></li>
            <li><a href="/buku">Buku</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        </ul>
    @endauth

    @guest
        <p>Silakan <a href="{{ route('login') }}">login</a> terlebih dahulu.</p>
    @endguest

    <hr>
</div>

</body>
</html>
