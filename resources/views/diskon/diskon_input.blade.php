@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Form Diskon Produk</h3>
    <div class="card p-4">
        <form action="{{ route('diskon_store', $stok->id) }}" method="POST">
            @csrf
            {{-- Data produk readonly --}}
            <div class="mb-3">
                <label class="form-label">Nama Toko</label>
                <input type="text" class="form-control" value="{{ $stok->nama_toko }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Kode Produk</label>
                <input type="text" class="form-control" value="{{ $stok->product_code }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" class="form-control" value="{{ $stok->name_produk }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="text" class="form-control" value="{{ $stok->jumlah }}" readonly>
            </div>

            {{-- Harga dan Diskon --}}
            <div class="mb-3">
                <label class="form-label">Harga Awal</label>
                <input type="number" id="harga_awal" class="form-control" value="{{ $stok->selling_price }}" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Jual (Setelah Diskon)</label>
                <input type="number" name="selling_price" id="selling_price" class="form-control"
                       value="{{ $stok->selling_price }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Diskon (%)</label>
                <input type="number" name="nominal_diskon" id="nominal_diskon" class="form-control" value="0">
            </div>

            <button type="submit" class="btn btn-primary">Simpan Diskon</button>
            <a href="{{ route('toko.stok_kasir') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

{{-- Script untuk update otomatis --}}
<script>
    const hargaAwal = document.getElementById('harga_awal');
    const hargaJual = document.getElementById('selling_price');
    const diskon = document.getElementById('nominal_diskon');

    // Jika harga jual diubah → update diskon (%)
    hargaJual.addEventListener('input', function () {
        let awal = parseFloat(hargaAwal.value) || 0;
        let jual = parseFloat(hargaJual.value) || 0;

        if (awal > 0) {
            let persen = ((awal - jual) / awal * 100).toFixed(2);
            diskon.value = persen >= 0 ? persen : 0;
        }
    });

    // Jika diskon (%) diubah → update harga jual
    diskon.addEventListener('input', function () {
        let awal = parseFloat(hargaAwal.value) || 0;
        let persen = parseFloat(diskon.value) || 0;

        if (awal > 0) {
            let jual = awal - (awal * persen / 100);
            hargaJual.value = jual.toFixed(0);
        }
    });
</script>
@endsection
