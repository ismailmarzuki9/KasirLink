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
            <div class="col-10 text-center"><h2 class="mb-0">Daftar Data Distribusi dan generated Surat jalan</h2></div>
            <div class="col-2 text-end">
                <a href="{{ route('distribusi.create') }}" class="btn btn-primary">{{ __('Add Distribusi') }}</a>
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
                                    <th>Kode Surat</th>
                                    <th>tanggal Pengiriman</th>
                                    <th>Distribusi Code</th>
                                    <th>Dari </th>
                                    <th>Penerima</th>
                                    <th>Status</th>
                                    <th>dibuat</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                                <tbody>
                                    @php $no = 1; @endphp
                                    @foreach ($data_dari_ctrl as $data)
                                        <tr>
                                            <td class="text-center">{{ $no++ }}</td>
                                            <td>{{ $data->kode_surat }}</td>
                                            <td>{{ $data->tanggal_pengiriman }}</td>
                                            <td>{{ $data->distribusi_code }}</td>
                                            <td>{{ $data->pengirim }}</td>
                                            <td>{{ $data->penerima }}</td>
                                            <td>{{ $data->status }}</td>
                                            <td>{{ $data->created_at }}</td>

                                            <td class="text-center">
                                                <form action="{{ route('surat_jalan.edit', $data->id) }}" method="GET" class="d-inline-block">
                                                    @csrf
                                                    <button class="btn btn-warning btn-sm">Edit</button>
                                                </form>
                                                <form id="delet-form" action="{{ route('surat_jalan_cetak', $data->id ) }}" method="get" class="d-inline-block">
                                                    @csrf
                                                    <button class="btn btn-danger btn-sm">cetak</button>
                                                </form>
                                                 <form id="delet-form" action="{{ route('surat_jalan.destroy', $data->id ) }}" method="POST" class="d-inline-block">
                                                    @method('delete')
                                                    @csrf
                                                    <button class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                        </table>

                        {{-- PAGINATION --}}
                        <div class="d-flex justify-content-center mt-3">
                            {{ $data_dari_ctrl->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </form>
        {{-- END CONTENT 3 tabel Distribusi --}}

    </div>
@endsection
