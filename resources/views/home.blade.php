@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                </div>

                <div class="alert alert-info">
                    <h5>Total Transaksi Bulan Ini: Rp {{ number_format($total_bulanan, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-2">
               <a class="btn btn-primary" href="{{ url('/asset') }}">Generated Asset</a>
        </div>
    </div>

    <div class="row justify-content-center">
        {{-- Dashboar Halama --}}
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th scope="col" style="width: 1%;">No</th>
                            <th style="width: 4%;">Kode Toko</th>
                            <th style="width: 10%;">Kode Transaksi</th>
                            <th style="width: 10%;">Tanggal</th>
                            <th style="width: 10%;">Harga</th>
                            <th style="width: 10%;">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $index => $datas)
                        <tr>
                            <th scope="row" class="text-center">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}
                            </th>
                            <td>{{ $datas->toko->nama  ?? '-' }}</td>
                            <td>{{ $datas->kode_transaksi }}</td>
                            <td>{{ $datas->tanggal }}</td>
                            <td>Rp {{ number_format($datas->harga, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($datas->total_harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $data->links() }}
                </div>
            </div>
        </div>
        {{-- Tutup dashboard --}}
    </div>

    <canvas id="transaksiChart" width="100%" height="30"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartData = @json($chartData);
        const grouped = {};

        chartData.forEach(item => {
            if (!grouped[item.toko_id]) grouped[item.toko_id] = Array(12).fill(0);
            grouped[item.toko_id][item.bulan - 1] = item.total;
        });

        const datasets = Object.entries(grouped).map(([toko, data], idx) => ({
            label: 'Toko ' + toko,
            data: data,
            borderColor: `hsl(${idx * 40}, 70%, 50%)`,
            fill: false,
            tension: 0.4
        }));

        const ctx = document.getElementById('transaksiChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ],
                datasets: datasets
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Grafik Transaksi Per Bulan per Toko'
                    }
                }
            }
        });
    </script>

</div>
@endsection
