@extends('layouts.app')

@section('content')
<div class="container my-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Row 1: Tabel Stok Gudang --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-lg rounded-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📦 Data Stok Gudang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark text-center sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>Product ID</th>
                                    <th>Nama Produk</th>
                                    <th>Stock All</th>
                                    <th>Jumlah Pendingan</th>
                                    <th>Ukuran</th>
                                    <th>Warna</th>
                                    <th>Harga Modal</th>
                                    <th>Harga Jual</th>
                                    {{-- <th>Deskripsi</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($gudang as $key => $item)
                                    <tr>
                                        <td class="text-center">{{ $key+1 }}</td>
                                        <td>{{ $item->produk->product_code ?? '-' }}</td>
                                        <td>{{ $item->produk->name_produk ?? '-' }}</td>
                                        <td class="text-center">{{ $item->jumlah_g ?? 0 }}</td>
                                        <td class="text-center">{{ $item->jumlah_dalam_pending ?? 0 }}</td>
                                        <td>{{ $item->produk->size ?? '-' }}</td>
                                        <td>{{ $item->produk->color ?? '-' }}</td>
                                        <td class="text-end">Rp {{ number_format($item->produk->cost_price ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($item->produk->selling_price ?? 0, 0, ',', '.') }}</td>
                                        {{-- <td>{{ $item->produk->description ?? '-' }}</td> --}}
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center text-muted">Tidak ada data stok gudang</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Row 1: Tabel Stok Gudang --}}

    {{-- Row 2: Form Input Produk yang akan dijual --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg rounded-3">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">🛒 Input Produk Untuk Dijual</h5>
                </div>
                <div class="card-body">
                    {{-- Input Scanner --}}
                    <div class="mb-4">
                        <label class="form-label">Scan Produk (Barcode/ID)</label>
                        <input type="text" id="scannerInput" class="form-control" placeholder="Arahkan scanner ke sini..." autofocus>
                    </div>

                    <form action="{{ route('reseler.store') }}" method="POST">
                        @csrf
                        <div id="produkWrapper">
                            {{-- Satu form produk awal --}}
                            <div class="row g-3 produk-item border rounded-3 p-3 mb-3 bg-light">
                                <div class="col-md-4">
                                    <label class="form-label">Pilih Produk</label>
                                    <select name="produk_id[]" class="form-select produkSelect" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach($gudang as $item)
                                            <option value="{{ $item->product_code }}">
                                                {{ $item->produk?->name_produk ?? 'Produk tidak ditemukan' }}
                                                (Stock: {{ $item->jumlah_g }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" name="jumlah[]" class="form-control" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Harga Jual</label>
                                    <input type="number" name="harga_jual[]" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Keterangan</label>
                                    <input type="text" name="keterangan[]" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-primary" id="addProduk">+ Tambah Produk</button>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-success px-4">Simpan Semua</button>
                            <button type="reset" class="btn btn-secondary px-4">Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Row 2: Form Input Produk yang akan dijual --}}

</div>
@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const scannerInput = document.getElementById("scannerInput");
        const produkWrapper = document.getElementById("produkWrapper");
        const addProdukBtn = document.getElementById("addProduk");

        // Fokus otomatis ke scanner input setiap kali halaman load
        scannerInput.focus();

        // Jika scanner input di-enter → isi produk select otomatis
        scannerInput.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                const kode = scannerInput.value.trim();
                if (kode !== "") {
                    // Cek di dropdown produk (match by ID/Barcode)
                    const lastSelect = produkWrapper.querySelector(".produk-item:last-child .produkSelect");
                    let found = false;
                    [...lastSelect.options].forEach(opt => {
                        if (opt.value == kode || opt.text.includes(kode)) {
                            lastSelect.value = opt.value;
                            found = true;
                        }
                    });

                    if (found) {
                        // Jika produk ketemu, langsung tambahkan form baru untuk scan berikutnya
                        addProdukRow();
                        scannerInput.value = "";
                        scannerInput.focus();
                    } else {
                        alert("Produk dengan kode/barcode: " + kode + " tidak ditemukan!");
                        scannerInput.select();
                    }
                }
            }
        });

        // Fungsi tambah row baru
        function addProdukRow() {
            const newRow = produkWrapper.querySelector(".produk-item").cloneNode(true);
            newRow.querySelectorAll("input, select").forEach(el => el.value = "");
            produkWrapper.appendChild(newRow);
        }

        // Tombol manual tambah produk
        addProdukBtn.addEventListener("click", function() {
            addProdukRow();
        });
    });
</script>
