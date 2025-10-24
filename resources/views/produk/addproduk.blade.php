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

    <h3 class="mb-4">Tambah Produk Baru</h3>

    <form action="{{ route('add_produk_store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" name="name_produk" class="form-control" id="name" required>
            </div>

            <div class="col-md-3">
                <label for="nama_gudang" class="form-label">Nama Gudang</label>
                <select name="nama_gudang" class="form-select" id="nama_gudang" required>
                    <option value="">Pilih Gudang</option>
                    @foreach ($cek_nama_gudang as $gudang)
                        <option value="{{ $gudang->nama_gudang }}">{{ $gudang->nama_gudang }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-6">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" class="form-control" id="description" rows="2" required></textarea>
            </div>

            <div class="col-6">
                <label for="asal_pembelian" class="form-label">Asal Pembelian</label>
                <textarea name="asal_pembelian" class="form-control" id="asal_pembelian" rows="2" required></textarea>
            </div>

            <div class="col-md-3">
                <label for="size" class="form-label">Ukuran</label>
                <select name="size" class="form-select" id="size" required>
                    <option value="">Pilih Ukuran</option>
                    <option value="S">S</option>
                    <option value="M">M</option>
                    <option value="L">L</option>
                    <option value="XL">XL</option>
                    <option value="XXL">XXL</option>
                    <option value="Other">Other</option>
                </select>
                <!-- Tempat munculnya input tambahan -->
                <div id="customSizeContainer" class="mt-2"></div>
            </div>

            <div class="col-md-3">
                <label for="color" class="form-label">Warna</label>
                <input type="text" name="color" class="form-control" id="color" required>
            </div>

            <div class="col-md-3">
                <label for="cost_price" class="form-label">Harga Modal</label>
                <input type="number" name="cost_price" class="form-control" id="cost_price" required>
            </div>

            <div class="col-md-3">
                <label for="selling_price" class="form-label">Harga Jual</label>
                <input type="number" name="selling_price" class="form-control" id="selling_price" required>
            </div>

            <div class="col-md-2">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="stock_all" class="form-control" id="jumlah" required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Simpan Produk</button>
            <a href="{{ route('add_produk') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>

{{-- Scrit Other input size --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sizeSelect = document.getElementById('size');
        const customContainer = document.getElementById('customSizeContainer');

        sizeSelect.addEventListener('change', function() {
            customContainer.innerHTML = '';

            if (this.value === 'Other') {
                const input = document.createElement('input');
                input.type = 'text';
                input.name = 'size';
                input.className = 'form-control mt-2';
                input.placeholder = 'Masukkan ukuran lainnya...';
                input.required = true;

                customContainer.appendChild(input);
            }
        });
    });
</script>
{{-- Scrit Other input size --}}
@endsection
