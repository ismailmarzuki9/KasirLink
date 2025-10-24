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
        <div class="row mb-3">
            <div class="col-8"><h2 class="mb-0">Daftar Data Distribusi yang akan di kirim</h2></div>
            <div class="col-2 text-end">
                <a href="{{ route('distribusi.create') }}" class="btn btn-primary">{{ __('Add Distribusi') }}</a>
            </div>
            <div class="col-2 text-end">
                <a href="{{ route('surat_jalan.index') }}" class="btn btn-primary">{{ __('Data Surat Jalan') }}</a>
            </div>
        </div>
        {{-- END CONTENT 2 tombol Distribusi --}}

        {{-- HEAD CONTENT 3 tabel Distribusi --}}
        <form action="{{ route('status_pengiriman_add.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="container my-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-primary">
                                <tr>
                                    <th>No</th>
                                    <th>Distribusi Code</th>
                                    <th>Produk Code</th>
                                    <th>Dari</th>
                                    <th>Ke Toko / Gudang</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal Distribusi</th>
                                    <th>Deskripsi</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Checklist</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @php $no = 1; @endphp
                                    @foreach ($data_dari_ctrl as $distribusi_code => $data)
                                        <tr>
                                            <td class="text-center">{{ $no++ }}</td>
                                            <td>{{ $distribusi_code }}</td>
                                            <td>{{ implode(', ', $data['product_ids']) }}</td>
                                            <td>{{ $data['asal'] }}</td>
                                            <td>{{ $data['ke'] }}</td>
                                            <td>{{ $data['jumlah_produk'] }}</td>
                                            <td>{{ $data['status'] }}</td>
                                            <td>{{ $data['tggl_distribusi'] }}</td>
                                            <td>{{ $data['deskripsi'] ?? '-' }}</td>
                                            <td>{{ $data['created_at'] }}</td>
                                            <td>{{ $data['updated_at'] }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" name="distribusi_codes[]" value="{{ $distribusi_code }}" class="form-check-input">
                                            </td>
                                            <td>
                                                <a href="{{ route('distribusi.edit', $data['ids'][0]) }}" class="btn btn-warning btn-sm">Edit</a>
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
