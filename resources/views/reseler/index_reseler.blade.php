@extends('layouts.app')

@section('content')
{{-- Row 1: Tabel Stok Gudang --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-lg rounded-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📦 Data Transaksi Reseler</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark text-center ">
                                <tr>
                                    <th>No</th>
                                    <th>Reseler Code</th>
                                    <th>Petugas</th>
                                    <th>Jumlah</th>
                                    <th>Harga total</th>
                                    <th>Tanggal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data_ctrl as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key+1 }}</td>
                                        <td>{{ $item->Reseler_code }}</td>
                                        <td>{{ $item->user->name ?? '-' }}</td>
                                        <td>{{ $item->total_jumlah ?? '-' }}</td>
                                        <td>{{ $item->total_harga ?? '-' }}</td>
                                        <td>{{ $item->created_at ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('reseler.show', $item->Reseler_code) }}" class="btn btn-warning btn-sm">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Row 1: Tabel Stok Gudang --}}
@endsection
