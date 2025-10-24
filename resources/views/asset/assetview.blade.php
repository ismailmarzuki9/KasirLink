@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Laporan Total Aset per Toko</h2>

    {{-- Tabel Ringkasan --}}
    <div class="table-responsive mb-4">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Toko ID</th>
                    <th>Omset (Bulan Ini)</th>
                    <th>Barang dalam harga jual</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $row)
                    <tr>
                        <td>{{ $row['toko_id'] }}</td>
                        <td>Rp {{ number_format($row['omset'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($row['valuasi'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Grafik Per Toko --}}
    <div class="row">
        @foreach($data as $row)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Toko: {{ $row['toko_id'] }}</h5>
                        <canvas id="chart-{{ $row['toko_id'] }}"></canvas>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Grafik Semua Toko --}}
    <div class="card shadow-sm p-3">
        <h5 class="mb-3">Grafik Omset & Valuasi Semua Toko</h5>
        <canvas id="allTokoChart"></canvas>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

{{-- <script>
    @foreach($data as $row)
        const ctx{{ $row['toko_id'] }} = document.getElementById('chart-{{ $row['toko_id'] }}').getContext('2d');
        new Chart(ctx{{ $row['toko_id'] }}, {
            type: 'bar',
            data: {
                labels: ['Omset', 'Valuasi Stok'],
                datasets: [{
                    label: 'Rp',
                    data: [{{ $row['omset'] }}, {{ $row['valuasi'] }}],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 99, 132, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Omset & Valuasi'
                    }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    @endforeach
</script> --}}
 {{-- Garafik gabung toko --}}

 <script>
    const ctxAll = document.getElementById('allTokoChart').getContext('2d');
    new Chart(ctxAll, {
        type: 'bar',
        data: {
            labels: {!! json_encode($data->pluck('toko_id')) !!},
            datasets: [
                {
                    label: 'Omset',
                    data: {!! json_encode($data->pluck('omset')) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.7)'
                },
                {
                    label: 'Valuasi Stok',
                    data: {!! json_encode($data->pluck('valuasi')) !!},
                    backgroundColor: 'rgba(255, 99, 132, 0.7)'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Omset & Valuasi per Toko (Bulan Ini)'
                }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
