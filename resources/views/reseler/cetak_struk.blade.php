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
</head>

<body onload="window.print()">
    <div class="container-fluid">
        <h3 class="d-flex justify-content-center"><b>Pt. nama perusahaan</b></h3>
        {{-- <p>Reseler: {{ $dtctrl_resler->Reseler_code[0] ?? '-' }}</p> --}}

        {{-- Header --}}

            <div class="row">
                <div class="col-8 my-0 py-0 ">
                    <b class="p-0 m-0" >Struk Transaksi {{ $dtctrl_transaksi->id_trxall }}</b>
                    <p class="p-0 m-0" >Jl. alamat perusahaan</p>
                    <p class="p-0 m-0" >No.Tlp : 08alamat perusahaan</p>
                    <p class="p-0 m-0" >email@</p>
                </div>
                <div class="col-4 my-0 py-0">
                    <p class="p-0 m-0" >Tanggal Transaksi : {{ $dtctrl_transaksi->created_at }}</p>
                    <p class="p-0 m-0" >Petugas : {{ $dtctrl_transaksi->user->name ?? '-' }}</p>
                </div>
            </div>
        {{-- Tabel --}}
        <div class="row">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center sticky-top">
                    <tr>
                        {{-- <th>No</th>
                        <th>Produk Code</th> --}}
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dtctrl_resler as $key => $item)
                        <tr>
                            {{-- <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $item->product_code }}</td> --}}
                            <td>{{ $item->produk->name_produk ?? '-' }}</td>
                            <td>{{ $item->jumlah ?? '-' }}</td>
                            <td>{{ number_format($item->harga_jual, 0, ",", ".") }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    @endforelse
                    <tr>

                        <td colspan="2" class="table-active">Harga total</td>
                        <td>{{ number_format($total_harga, 0, ",", ".") }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
