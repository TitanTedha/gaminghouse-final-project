<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gaming House') · Gaming House</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}">
            <span>gaming<span class="brand-light">house</span><small>PLAY YOUR WAY</small></span>
        </a>
        <div class="nav-label">MENU UTAMA</div>
        @auth
            @if (auth()->user()->role === 'user')
                <a class="nav-link {{ request()->routeIs('user.bookings.index') ? 'active' : '' }}" href="{{ route('user.bookings.index') }}"><span>▦</span>Booking saya</a>
                <a class="nav-link {{ request()->routeIs('user.bookings.create') ? 'active' : '' }}" href="{{ route('user.bookings.create') }}"><span>＋</span>Buat booking</a>
            @else
                @if (auth()->user()->role === 'superadmin')
                    <a class="nav-link {{ request()->routeIs('superadmin.*') ? 'active' : '' }}" href="{{ route('superadmin.users.index') }}"><span>♙</span>Pengguna</a>
                @endif
                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}"><span>▦</span>Booking</a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><span>◈</span>Kategori</a>
                <a class="nav-link {{ request()->routeIs('admin.stations.*') ? 'active' : '' }}" href="{{ route('admin.stations.index') }}"><span>▣</span>Station</a>
                <a class="nav-link {{ request()->routeIs('admin.addons.*') ? 'active' : '' }}" href="{{ route('admin.addons.index') }}"><span>✦</span>Add-on</a>
            @endif
        @else
            <a class="nav-link active" href="{{ route('login') }}"><span>↗</span>Masuk</a>
        @endauth
        <div class="sidebar-bottom"><span class="online-dot"></span> Sistem siap digunakan</div>
    </aside>

    <main class="main">
        <header class="topbar">
            <span class="topbar-caption">GAMING HOUSE <span>/</span> @yield('eyebrow', 'DASHBOARD')</span>
            <div class="top-user">
                @auth
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}<small>{{ ucfirst(auth()->user()->role) }}</small></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout" title="Keluar">↗</button>
                    </form>
                @else
                    <a class="button button-small" href="{{ route('login') }}">Masuk</a>
                @endauth
            </div>
        </header>

        <section class="content">
            @if (session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error">
                    <strong>Periksa kembali isian Anda.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
