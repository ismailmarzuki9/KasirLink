@extends('layouts.app')

@section('content')
<div class="container">

    {{-- alert gagal menyimpan data --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li> {{-- Akan menampilkan error validasi dan error dari database --}}
                    @endforeach
                </ul>
            </div>
        @endif
     {{-- alert gagal menyimpan data --}}

    <h3>Reject Barang</h3>
    <form action="{{ route('rejected.store') }}" method="post">
        @csrf
        <input type="hidden" name="product_code" value="{{ $barang->product_code }}">
        <input type="hidden" name="kode_toko" value="{{ $barang->kode_toko }}">

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="name_produk" class="form-control" value="{{ $barang->name_produk }}" readonly>
        </div>

        <div class="mb-3">
            <label>Jumlah Reject</label>
            <input type="number" name="jumlah_rejeted" class="form-control" max="{{ $barang->jumlah }}" required>
            <small class="text-muted">Stok tersedia: {{ $barang->jumlah }}</small>
        </div>

        <div class="mb-3">
            <label>Alasan Reject</label>
            <textarea name="alasan" class="form-control" placeholder="wajib di isi alasan reject" required></textarea>
        </div>

        <button type="submit" class="btn btn-danger">Submit Reject</button>
    </form>
</div>
@endsection
