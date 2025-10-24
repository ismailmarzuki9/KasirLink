@extends('layouts.app')

@section('content')
<div class="container">
    {{-- HEAD CONTENT 2 tombol Distribusi --}}
        <div class="row mb-3">
            <div class="col-6"><h2 class="mb-0">Stok masing-masing Toko</h2></div>
            <div class="col-3 text-end">
                <a href="{{ route('rejected.index') }}" class="btn btn-primary">{{ __('Barang Rejectd') }}</a>
            </div>
            <div class="col-3 text-end">
                <a href="{{ route('ex_opname_toko') }}" class="btn btn-primary">{{ __('export Excel') }}</a>
            </div>
        </div>
    {{-- END CONTENT 2 tombol Distribusi --}}


        <div class="d-flex justify-content-between mb-3">
            <h5>Daftar Stok Toko</h5>
            <div id="filter-container"></div>
        </div>


    <table id="data_tabels_khusus_stokoToko" class="table table-bordered table-striped table-hover table-responsive">
            <thead class="table-dark">
                <tr class="text-center">
                    <th>No</th>
                    <th>Product Code</th>
                    <th>Nama Produk</th>
                    <th>Nama Toko</th>
                    <th>Jumlah</th>
                    <th>Harga Jual</th>
                    <th>Status</th>
                    <th>Terakhir Diupdate</th>
                    {{-- <th>ID Distribusi</th> --}}
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($data as $index => $item)
                    <tr>
                        <th scope="row" class="text-center"> {{ $no++ }} </th>
                        <td>{{ $item->product_code }}</td>
                        <td>{{ $item->name_produk }}</td>
                        <td>{{ $item->nama_toko }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ number_format($item->selling_price, 2, ',', '.') }}</td>
                        {{-- <td>{{ $item->id }}</td> --}}
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->last_update }}</td>
                        {{-- <td>{{ $item->id_distribusi }}</td> --}}
                        <td>
                            <form id="delet-form" action="{{ route('toko.rejected', $item->product_code ) }}" method="post" class="d-inline-block">
                                @csrf
                                <input type="hidden" name="kode_toko" value="{{ $item->kode_toko }}">
                                <button class="btn btn-danger btn-sm">Rejectd</button>
                            </form>

                             @if(Auth::user()->role_user === 'admin')
                                <form action="{{ route('diskon_create', $item->id ) }}" method="GET" class="d-inline-block">
                                            {{-- onsubmit="return confirm(' warning pembuatan diskon akan menurukan omset ')"> --}}
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">Diskon</button>
                                        </form>
                             @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Data tidak ditemukan</td>
                    </tr>
                @endforelse
            </tbody>
    </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $data->links('pagination::simple-bootstrap-5') }}
        </div>

</div>
@endsection
