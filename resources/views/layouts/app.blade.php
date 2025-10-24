<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Nama Toko') }}</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    {{-- BOOTSRAP 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Style untuk datatabels filtering dan serch --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css" rel="stylesheet">
    {{-- Style untuk datatabels filtering dan serch --}}
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/home') }}">
                    {{ config('app.name', 'Nama Toko') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    {{-- <ul class="navbar-nav me-auto">

                    </ul> --}}
                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                        @endguest

                        @auth
                            @if(Auth::user()->role_user === 'admin' || Auth::user()->role_user === 'kasir')
                                {{-- Tombol Dashboard --}}
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/home') }}">Dashboard</a>
                                </li>

                                {{-- Tombol Manajemen Penjual --}}
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('toko.stok_kasir') }}">Lihat Stok Toko</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/penjualan') }}">Manajemen Penjualan</a>
                                </li>
                            @endif

                            {{-- Tombol Manajemen Pengguna --}}
                            @if(Auth::user()->role_user === 'admin')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Admin Menu
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ url('show_user') }}">User managemet</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/toko') }}">Toko</a>
                                        </li>
                                        <li class="nav-item">
                                            {{-- <a class="nav-link" href="{{ url('/toko_stok') }}">Toko Stok</a> --}}
                                            <a class="nav-link" href="{{ url('/toko_stokAll') }}">Toko Stok</a>
                                        </li>
                                    </ul>
                                </li>
                            @endif

                            {{-- Tombol  Report & Manajemen Produk --}}
                            @if(Auth::user()->role_user === 'admin' || Auth::user()->role_user === 'gudang')
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Report & Manajemen Produk
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        {{-- <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/penjualan') }}"> Data Penjualan</a>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/gudang') }}">Gudang Management</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/show_produk') }}">Produk Management</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/distribusi') }}">Distribusi Management</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a class="nav-link" href="{{ url('/cek_status_pengirim') }}">Cek status pengiriman</a>
                                        </li> --}}
                                    </ul>
                                </li>
                            @endif

                            {{-- cek_stok_khusu_user_opname --}}
                             @if(Auth::user()->role_user === 'opname')
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('toko.stok_kasir') }}">Lihat Stok Toko</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ url('/toko_stok') }}">Penerimaan Toko Stok</a>
                                </li>
                            @endif
                            {{-- cek_stok_khusu_user_opname --}}

                            {{-- Tombol logout --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                            {{ Auth::user()->name }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>

                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
            @yield('scripts')
        </main>
    </div>


    <section class="about py-5">
        <div class="container">
            <h2>About KasirLink</h2>
            <p class="lead">KasirLink — built with ❤️ by <strong>Ismail Marzuki</strong></p>

            <blockquote class="blockquote">
            <p>KasirLink didedikasikan untuk Bisnis yang mampu Memanajeman mulai dari Gudang, Distribusi hingga Accounting</p>
            <footer class="blockquote-footer">Baqarah Ilzuki — <cite title="Project date">17 September 2025</cite></footer>
            </blockquote>
        </div>
    </section>

{{-- SCRIPT --}}
    {{-- Script Bootsra --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Script Bootsra --}}

    {{-- script untuk datatabels filtering dan serch --}}
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>
        {{-- <script>
            new DataTable('#data_tabels');
        </script> --}}

    <script>
        $(document).ready(function() {

            // 🔹 Tabel Umum
            if ($('#data_tabels').length) {
                new DataTable('#data_tabels', {
                    responsive: true
                });
            }

            // 🔹 Tabel khusus untuk Stok Toko
            if ($('#data_tabels_khusus_stokoToko').length) {
                let table = new DataTable('#data_tabels_khusus_stokoToko', {
                    responsive: true
                });

                // Buat filter dropdown
                let filterDiv = $('<div class="mb-3 d-flex align-items-center"></div>');
                filterDiv.append('<label class="me-2 fw-bold">Filter Nama Toko:</label>');

                let tokoFilter = $('<select id="filterNamaToko" class="form-select w-auto"></select>');
                tokoFilter.append('<option value="">Semua</option>');

                // Ambil data unik kolom ke-3
                table.column(3).data().unique().sort().each(function(d) {
                    tokoFilter.append('<option value="' + d + '">' + d + '</option>');
                });

                // Tempatkan di container khusus
                $('#filter-container').append(filterDiv.append(tokoFilter));

                // Event filter dropdown
                tokoFilter.on('change', function() {
                    let val = $(this).val();
                    if (val === '') {
                        table.column(3).search('').draw();
                    } else {
                        let regex = '^' + val.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '$';
                        table.column(3).search(regex, true, false).draw();
                    }
                });
            }

        });
    </script>
    {{-- script untuk datatabels filtering dan serch --}}
{{-- SCRIPT --}}
</body>
</html>
