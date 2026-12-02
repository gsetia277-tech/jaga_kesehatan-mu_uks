<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | Jaga Kesehatanmu UKS</title>

    <link rel="stylesheet" href="{{ asset('css/uks.css') }}">
    <script src="{{ asset('js/uks.js') }}" defer></script>
</head>
<body>
    <header class="topbar">
        <a href="{{ route('siswa.index') }}" class="brand">
            <span class="brand-icon" aria-hidden="true">+</span>
            <span>
                Jaga Kesehatanmu
                <small>UNIT KESEHATAN SEKOLAH</small>
            </span>
        </a>

        <span class="header-note">Ruang sehat, siswa hebat.</span>
    </header>

    <div class="app-shell">
        <aside class="sidebar">
            <p class="nav-label">PENGELOLAAN UKS</p>

            <nav aria-label="Menu utama">
                @foreach(['siswa' => 'Data siswa', 'obat' => 'Data obat', 'kunjungan' => 'Kunjungan UKS'] as $menu => $label)
                    <a
                        href="{{ route($menu . '.index') }}"
                        @class(['active' => request()->routeIs($menu . '.*')])
                        @if(request()->routeIs($menu . '.*'))
                            aria-current="page"
                        @endif
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

        </aside>

        <main>
            <p class="eyebrow">SISTEM INFORMASI UKS</p>

            <div class="page-heading">
                <div>
                    <h1>@yield('title')</h1>
                    <p class="subtitle">@yield('description')</p>
                </div>

                @yield('action')
            </div>

            @if(session('success'))
                <div class="alert success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert error" role="alert">
                    <strong>Data belum tersimpan. Periksa isian berikut:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

            <footer>Jaga Kesehatanmu &middot; Unit Kesehatan Sekolah</footer>
        </main>
    </div>
</body>
</html>
