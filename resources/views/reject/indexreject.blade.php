@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- START alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
        {{-- END alert sukses --}}

        {{-- HEAD CONTEN 1 --}}
        <div class="row mb-4">
            <div class="col-4">
                <div class="card p-3">Detail barang masuk</div>
            </div>
            <div class="col-4">
                <div class="card p-3">Detail barang dalam pengiriman</div>
            </div>
            <div class="col-4">
                <div class="card p-3">Detail barang keluar</div>
            </div>
        </div>
        {{-- END CONTEN 1 --}}

        {{-- HEAD CONTENT 2 tombol Distribusi --}}
        {{-- <div class="row mb-3">
            <div class="col-8"><h2 class="mb-0">Daftar Data Distribusi yang akan di kirim</h2></div>
            <div class="col-2 text-end">
                <a href="{{ route('distribusi.create') }}" class="btn btn-primary">{{ __('Add Distribusi') }}</a>
            </div>
            <div class="col-2 text-end">
                <a href="{{ route('surat_jalan.index') }}" class="btn btn-primary">{{ __('Data Surat Jalan') }}</a>
            </div>
        </div> --}}
        {{-- END CONTENT 2 tombol Distribusi --}}

        {{-- HEAD CONTENT 3 tabel Distribusi --}}
        <form action="{{ route('rejected.kirim') }}" method="POST">
            @csrf
            <div class="row">
                <div class="container my-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Produk Code</th>
                                    <th>Nama Produk</th>
                                    <th>Dari</th>
                                    <th>Jumlah</th>
                                    <th>Jumlah kirim</th>
                                    <th>Alasan</th>
                                    <th>Created At</th>
                                    <th>Checklist</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @php $no = 1; @endphp
                                    @foreach ($data_dari_ctrl as $data)
                                        <tr>
                                            <td class="text-center">{{ $no++ }}</td>
                                            <td>{{ $data->product_code }}</td>
                                            <td>{{ $data->nama_produk }}</td>
                                            <td>{{ $data->kode_toko }}</td>
                                            <td>{{ $data->jumlah_reject }}</td>
                                            <td>{{ $data->jumlah_dlm_pengiriman }}</td>
                                            <td>{{ $data->alasan }}</td>
                                            <td>{{ $data->tanggal }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" name="ids[]" value="{{ $data->id }}" class="form-check-input">
                                            </td>
                                            <td>
                                                <a href="{{ route('rejected.edit', $data->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                        </table>

                        {{-- Submit button satu kali untuk semua checkbox --}}
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary mt-2">Kirim Pengiriman</button>
                        </div>

                        {{-- PAGINATION --}}
                        {{-- <div class="d-flex justify-content-center mt-3">
                            {{ $data_dari_ctrl->links() }}
                        </div> --}}
                    </div>
                </div>
            </div>
        </form>
        {{-- END CONTENT 3 tabel Distribusi --}}

    </div>
@endsection
