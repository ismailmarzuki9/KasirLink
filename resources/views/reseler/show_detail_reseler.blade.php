@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Button --}}
    <div class="row">
        <div class="row mb-3">
                @if(Auth::user()->role_user === 'admin')
                <div class="col-12 text-end">
                    <a href="{{ route('reseler.index') }}" class="btn btn-primary">{{ __('Tabel reseler') }}</a>
                </div>
                @endif
        </div>
    </div>
    {{-- Button --}}

    {{-- Hed1 --}}
    <div class="row">
        <div class="col-8 p-0">
            <b>{{ $dtctrl->Reseler_code }}</b></br>
            <b>Pt. nama perusahaan</b>
            <p class="p-0 m-0">Jl. alamat perusahaan</p>
            <p class="p-0 m-0" >No.Tlp : 08alamat perusahaan</p>
            <p >email@</p>
        </div>
        <div class="col-4">
            <p class="p-0 m-0" >Tanggal Transaksi : {{ $dtctrl->created_at }}</p>
            <p>Petugas : {{ $dtctrl->user->name ?? '-' }}</p>
        </div>
    </div>
    {{-- Hed1 --}}

    {{-- tabel --}}
    <div class="row">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center sticky-top">
                <tr>
                    <th>No</th>
                    <th>Produk Code</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data_ctrl as $key => $item)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $item->product_code }}</td>
                        <td>{{ $item->produk->name_produk ?? '-' }}</td>
                        <td>{{ $item->jumlah ?? '-' }}</td>
                        <td>{{ $item->harga_jual ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Tidak ada data</td>
                    </tr>
                @endforelse
                <td></td>
                {{-- <td></td> --}}
                <td colspan="3" class="table-active" >Harga total</td>
                <td>{{ $total_harga ?? '-' }}</td>
            </tbody>
        </table>
    </div>
    {{-- tabel --}}
</div>
@endsection
