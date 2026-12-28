<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Ruang Kampus</title>
</head>
<body>

    <h1>Daftar Ruang Kampus</h1>

    @auth
        <p>
            Login sebagai: {{ Auth::user()->name }}
            ({{ Auth::user()->role }})
        </p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    <hr>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @yield('content')

</body>
</html>