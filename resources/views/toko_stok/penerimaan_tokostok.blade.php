@extends('layouts.app')

@section('content')
<div class="container">

    <div class="row">
        <div class="col-9">
             <h4 class="mb-4">Penerimaan Stok Toko</h4>
        </div>
        <div class="col-3">
            <a class="btn btn-primary" href="{{ url('/toko_stokAll') }}">Back</a>
        </div>
    </div>


    <form action="{{ route('toko_stok.store') }}" method="POST" style="display:inline-block;">
        @csrf
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Distribusi Code</th>
                    <th>Product Code</th>
                    <th>Nama Toko</th>
                    <th>Jumlah</th>
                    <th>ID Distribusi</th>
                    <th>Terakhir Diupdate</th>
                    <th>Status</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->distribusi_code }}</td>
                        <td>{{ $item->product_code }}</td>
                        <td>{{ $item->nama_toko }}</td>
                        <td>{{ $item->jumlah_produk }}</td>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->last_update }}</td>
                        <td>{{ $item->status }}</td>
                        <td>
                            <input type="hidden" name="distribusi_code" value="{{ $item->distribusi_code }}">
                            <button type="submit" class="btn btn-success btn-sm">Diterima</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </form>
</div>
@endsection
