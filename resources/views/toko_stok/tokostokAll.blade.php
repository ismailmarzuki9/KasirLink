@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row">
        <div class="col-9">
            <h4 class="mb-4">Stok Toko All</h4>
        </div>
        <div class="col-3">
            <a class="btn btn-primary" href="{{ url('/toko_stok') }}">Penerimaan Toko Stok</a>
        </div>
    </div>

    <h3>📊 Grafik Stok Produk per Toko</h3>
    <canvas id="stokChart"></canvas>

    <hr>

    <h3>📋 Stok Toko All</h3>
    {{-- tabel lama tetap di sini --}}
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Product Code</th>
                <th>Nama Produk</th>
                <th>Nama Toko</th>
                <th>Jumlah</th>
                <th>Harga Jual</th>
                <th>Status</th>
                <th>Terakhir Diupdate</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->product_code }}</td>
                <td>{{ $row->name_produk }}</td>
                <td>{{ $row->nama_toko }}</td>
                <td>{{ $row->jumlah }}</td>
                <td>{{ $row->harga_jual }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->updated_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')

{{-- Garfik script --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const stokData = @json($data);

        // Ambil produk unik
        const produkUnik = [...new Set(stokData.map(item => item.name_produk))];
        const tokoUnik = [...new Set(stokData.map(item => item.nama_toko))];

        // Dataset per toko
        const datasets = tokoUnik.map(toko => {
            return {
                label: toko,
                data: produkUnik.map(prod => {
                    const item = stokData.find(d => d.name_produk === prod && d.nama_toko === toko);
                    return item ? item.jumlah : 0;
                }),
                backgroundColor: `hsl(${Math.random() * 360}, 70%, 60%)`
            }
        });

        new Chart(document.getElementById('stokChart'), {
            type: 'bar',
            data: {
                labels: produkUnik,
                datasets: datasets
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Perbandingan Stok Produk di Setiap Toko'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                },
                scales: {
                    x: {
                        stacked: false
                    },
                    y: {
                        stacked: false,
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
{{-- Garfik script --}}
@endsection

