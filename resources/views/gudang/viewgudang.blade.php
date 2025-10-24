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
    <div class="row">
        {{-- <div class="col-10"><h2 class="mb-4">Daftar Gudang dan Jumlah Produk masing-masing Gudang</h2></div> --}}
        <div class="col-8"><h2 class="mb-4">Jumlah Produk di Gudang</h2></div>
        <div class="col-2">
            <a href="{{ route('gudang.create') }}" class="btn btn-primary">{{ __('Add Gudang') }}</a>
        </div>
        <div class="col-2">
            <a href="{{ route('rejected.index') }}" class="btn btn-primary">{{ __('Daftar Barang rejected') }}</a>
        </div>
    </div>
    <div class="row">
            <div class="container my-5">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Gudang</th>
                            {{-- <th scope="col">Alamat</th> --}}
                            <th scope="col">Produk_ID</th>
                            <th scope="col">Stock_all</th>
                            <th scope="col">jumlah Pending</th>
                            <th scope="col">create date</th>
                            <th scope="col"> Action </th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataGudang as $index => $gudang)
                                <tr>
                                    {{-- <th scope="row">{{ $index + 1 }}</th> --}}
                                    <th scope="row" class="text-center">
                                        {{ ($dataGudang->currentPage() - 1) * $dataGudang->perPage() + $index + 1 }}
                                    </th>
                                    <td>{{ $gudang->nama_gudang }}</td>
                                    {{-- <td>{{ $gudang->alamat }}</td> --}}
                                    <td>{{ $gudang->product_code }}</td>
                                    <td>{{ $gudang->jumlah_g }}</td>
                                    <td>{{ $gudang->jumlah_dalam_pending }}</td>
                                    <td>{{ $gudang->created_at }}</td>
                                    {{-- <td>{{ $gudang->updated_at }}</td> --}}
                                    <td>
                                        <a href="{{ route('gudang.edit', $gudang->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('gudang.destroy', $gudang->id) }}" method="POST" style="display:inline-block;"
                                            onsubmit="return confirm('Yakin ingin menghapus data Gudang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
</div>
@endsection
