@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        {{-- START alert sukses --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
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
            <div class="col-6"><h2 class="mb-0">Daftar Data Distribusi</h2></div>
            <div class="col-2 text-end">
                <a href="{{ route('distribusi.create') }}" class="btn btn-primary">{{ __('Add Distribusi') }}</a>
            </div>
            <div class="col-2 text-end">
                <a href="{{ route('status_pengiriman_add.index') }}" class="btn btn-primary">{{ __('Kirim Barang') }}</a>
            </div>
            @if(Auth::user()->role_user === 'admin')
            <div class="col-2 text-end">
                <a href="{{ route('reseler.create') }}" class="btn btn-primary">{{ __('Sell Reseler') }}</a>
            </div>
            @endif
        </div>
        {{-- END CONTENT 2 tombol Distribusi --}}

        {{-- HEAD CONTENT 3 tabel Distribusi --}}
        <div class="row">
            <div class="container my-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Distribusi Code</th>
                                <th>Produk Code</th>
                                <th>Nama Produk</th>
                                <th>Dari</th>
                                <th>Ke Toko / Gudang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Tanggal Distribusi</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($distribusi as $index => $data)
                                <tr>
                                    <td class="text-center">
                                        {{ ($distribusi->currentPage() - 1) * $distribusi->perPage() + $index + 1 }}
                                    </td>
                                    <td>{{ $data->distribusi_code }}</td>
                                    <td>{{ $data->product_code }}</td>
                                    <td>{{ $data->Produk->name_produk }}</td> {{-- Karen telah berlerasi dengan tabel produk tidak perlu membuat kolom name_produklagi di tabel distribusi --}}
                                    <td>
                                        {{ $data->asal_distribusi}}
                                    </td>
                                    <td>{{ $data->nama_toko ?? '-' }}</td>
                                    <td>{{ $data->jumlah_produk }}</td>
                                    {{-- <td>{{ ucfirst($data->type_status) }}</td> --}}
                                    <td>{{ $data->status }}</td>
                                    <td>{{ $data->deskripsi }}</td>
                                    <td>{{ $data->tggl_distribusi }}</td>
                                    <td>{{ $data->created_at }}</td>
                                    <td>{{ $data->updated_at }}</td>

                                    <td>
                                        <a href="{{ route('distribusi.edit', $data->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('distribusi.destroy', $data->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus data distribusi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>

                                        {{-- Optional: tombol ubah status --}}
                                        {{-- <a href="{{ route('distribusi.status', $data->id) }}" class="btn btn-secondary btn-sm mt-1">Ubah Status</a> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- PAGINATION --}}

                        <div class="d-flex justify-content-center mt-3">
                            {{ $distribusi->links() }}
                        </div>

                </div>
            </div>
        </div>
        {{-- END CONTENT 3 tabel Distribusi --}}

    </div>
@endsection
