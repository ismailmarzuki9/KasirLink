@extends('layouts.app')

@section('content')
<div class="container mt-5">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3 class="mb-4">Edit Produk</h3>

    <form action="{{ route('produk.update', $data_produk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-4">
                <label for="product_code" class="form-label">Kode Produk</label>
                <input type="text" name="product_code" class="form-control" id="product_code" value="{{ $data_produk->product_code }}" readonly>
            </div>

            <div class="col-md-3">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" name="name_produk" class="form-control" id="name" value="{{ $data_produk->name_produk }}" required>
            </div>

            <div class="col-md-3">
                <label for="size" class="form-label">Nama Gudang</label>
                <select name="nama_gudang" class="form-select" id="size" required>
                    <option value="">Pilih Gudang</option>
                    @foreach ($list_gudang as $gudang)
                        <option value="{{ $gudang->nama_gudang }}"
                            {{ $data_produk->nama_gudang == $gudang->nama_gudang ? 'selected' : '' }}>
                            {{ $gudang->nama_gudang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" id="description" rows="2" required>{{ $data_produk->description }}</textarea>
            </div>
            <div class="col-6">
                <label for="asal_pembelian" class="form-label">Asal pembelian</label>
                <textarea name="asal_pembelian" class="form-control" id="description" rows="2" required>{{ $data_produk->asal_pembelian }}</textarea>
            </div>

            <div class="col-md-3">
                <label for="size" class="form-label">Ukuran</label>
                <select name="size" class="form-select" id="size" required>
                    @foreach(['S','M','L','XL','XXL'] as $ukuran)
                        <option value="{{ $ukuran }}" {{ $data_produk->size === $ukuran ? 'selected' : '' }}>{{ $ukuran }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="color" class="form-label">Warna</label>
                <input type="text" name="color" class="form-control" id="color" value="{{ $data_produk->color }}" required>
            </div>

            <div class="col-md-3">
                <label for="cost_price" class="form-label">Harga Modal</label>
                <input type="number" name="cost_price" class="form-control" id="cost_price" value="{{ $data_produk->cost_price }}" required>
            </div>

            <div class="col-md-3">
                <label for="selling_price" class="form-label">Harga Jual</label>
                <input type="number" name="selling_price" class="form-control" id="selling_price" value="{{ $data_produk->selling_price }}" required>
            </div>

            <div class="col-md-2">
                <label for="stock" class="form-label">Jumlah</label>
                <input type="number" name="stock_all" class="form-control" id="stock" value="{{ $data_produk->stock_all }}" required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success">Perbarui Produk</button>
            <a href="{{ route('show_produk') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
