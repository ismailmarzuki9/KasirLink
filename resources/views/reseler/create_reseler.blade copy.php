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

    {{-- Button --}}
    <div class="row mb-3">
            @if(Auth::user()->role_user === 'admin')
            <div class="col-12 text-end">
                <a href="{{ route('reseler.index') }}" class="btn btn-primary">{{ __('Tabel reseler') }}</a>
            </div>
            @endif
    </div>
    {{-- Button --}}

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
                            {{-- <div class="row g-3 produk-item border rounded-3 p-3 mb-3 bg-light">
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
                            </div> --}}
                        </div>

                        <div class="mt-3">
                            <button type="button" class="btn btn-outline-primary" id="addProduk">+ Tambah Produk</button>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-success px-4">Simpan Semua</button>
                            {{-- <button type="reset" class="btn btn-secondary px-4">Reset</button> --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- Row 2: Form Input Produk yang akan dijual --}}

</div>
@endsection

<!-- letakkan ini sebelum script custom di Blade (mis. di bawah jQuery/Bootstrap atau di footer) -->
<script src="https://cdn.jsdelivr.net/npm/autonumeric@4.6.0/dist/autoNumeric.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const scannerInput = document.getElementById("scannerInput");
    const produkWrapper = document.getElementById("produkWrapper");
    // pastikan $produkData dikirim dari controller: const produkData = @json($produkData);
    const produkData = @json($produkData ?? []);

    // pastikan objek dikonversi jadi array
    if (!Array.isArray(produkData)) {
        produkData = Object.values(produkData);
    }
     console.log("produkData ready:", produkData);


    // fokus input scanner
    if (scannerInput) scannerInput.focus();

    // Helper: format fallback menggunakan JS (id-ID)
    function formatId(num) {
        if (num === null || num === undefined) return '0,00';
        return Number(num).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // Tambah row (scan atau manual)
    function addProdukRow(produk = null) {
        const row = document.createElement("div");
        row.className = "row g-3 produk-item border rounded-3 p-3 mb-3 bg-light";

        if (produk) {
            // row untuk hasil scan
            row.innerHTML = `
                <div class="col-md-4">
                    <label class="form-label">Produk</label>
                    <input type="hidden" name="produk_id[]" value="${produk.product_code}">
                    <input type="text" class="form-control" value="${produk.name_produk} (Stock: ${produk.stok})" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah[]" class="form-control" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="text" name="harga_jual[]" class="form-control autonumeric" value="" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan[]" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-remove">🗑</button>
                </div>
            `;
        } else {
            // row untuk manual (dropdown)
            let options = `<option value="">-- Pilih Produk --</option>`;
            produkData.forEach(p => {
                const safeName = (p.name_produk || 'Produk tidak ditemukan').replace(/"/g,'&quot;');
                options += `<option value="${p.product_code}">${safeName} (Stock: ${p.stok})</option>`;
            });

            row.innerHTML = `
                <div class="col-md-4">
                    <label class="form-label">Pilih Produk</label>
                    <select name="produk_id[]" class="form-select produkSelect" required>
                        ${options}
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah[]" class="form-control" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Harga Jual</label>
                    <input type="text" name="harga_jual[]" class="form-control autonumeric" value="" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan[]" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-remove">🗑</button>
                </div>
            `;
        }

        // tempel row dulu
        produkWrapper.appendChild(row);

        // inisialisasi AutoNumeric (jika tersedia) atau set format fallback
        row.querySelectorAll(".autonumeric").forEach(el => {
            try {
                if (typeof AutoNumeric !== 'undefined') {
                    // init AutoNumeric instance on this element
                    new AutoNumeric(el, {
                        digitGroupSeparator: '.',
                        decimalCharacter: ',',
                        decimalPlaces: 2,
                        modifyValueOnWheel: false
                    });
                } else {
                    // fallback: isi tampilan terformat (tetap plain text input)
                    el.value = '0,00';
                }
            } catch (err) {
                // jika error AutoNumeric, jangan hentikan script — fallback ke simple format
                el.value = '0,00';
                console.warn('AutoNumeric init error:', err);
            }
        });

        // jika ini row hasil scan, set harga awal
        if (produk) {
            const hargaEl = row.querySelector(".autonumeric");
            if (hargaEl) {
                if (typeof AutoNumeric !== 'undefined' && AutoNumeric.getAutoNumericElement(hargaEl)) {
                    AutoNumeric.getAutoNumericElement(hargaEl).set(produk.cost_price || 0);
                } else {
                    hargaEl.value = formatId(produk.cost_price || 0);
                }
            }
        }

        // jika ada select produk (manual), pasang listener untuk set harga
        const selectEl = row.querySelector(".produkSelect");
        if (selectEl) {
            selectEl.addEventListener("change", function() {
                const kode = this.value;
                const p = produkData.find(x => x.product_code == kode);
                const hargaEl = row.querySelector(".autonumeric");
                if (!hargaEl) return;
                if (typeof AutoNumeric !== 'undefined' && AutoNumeric.getAutoNumericElement(hargaEl)) {
                    AutoNumeric.getAutoNumericElement(hargaEl).set(p ? (p.cost_price || 0) : 0);
                } else {
                    hargaEl.value = p ? formatId(p.cost_price || 0) : '0,00';
                }
            });
        }

        // tombol hapus (bind setelah row di-append)
        const btnRemove = row.querySelector(".btn-remove");
        if (btnRemove) {
            btnRemove.addEventListener("click", function() {
                row.remove();
            });
        }
    }

    // scanner enter handler
    if (scannerInput) {
        scannerInput.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                const kode = scannerInput.value.trim();
                if (!kode) return;
                const produk = produkData.find(p => p.product_code == kode);
                if (produk) {
                    addProdukRow(produk);
                    scannerInput.value = "";
                } else {
                    alert("Produk dengan kode/barcode: " + kode + " tidak ditemukan!");
                }
                scannerInput.focus();
            }
        });
    }

    // tombol tambah manual
    const addBtn = document.getElementById("addProduk");
    if (addBtn) addBtn.addEventListener("click", () => addProdukRow());

    // sebelum submit form → ubah semua field autonumeric jadi nilai numeric (dot sebagai desimal)
    const form = produkWrapper.closest('form');
    if (form) {
        form.addEventListener('submit', function() {
            form.querySelectorAll('.autonumeric').forEach(el => {
                if (!el) return;
                // jika AutoNumeric tersedia, baca value ter-unformat jika mungkin
                try {
                    if (typeof AutoNumeric !== 'undefined' && AutoNumeric.getAutoNumericElement(el)) {
                        // ambil nilai angka "bersih" lewat instance
                        const an = AutoNumeric.getAutoNumericElement(el);
                        const raw = an.getNumericString(); // string: "54158.00" (untuk v4)
                        el.value = raw;
                    } else {
                        // fallback: manual unformat "54.158,00" -> "54158.00"
                        let v = el.value || '';
                        v = v.replace(/\./g, '').replace(/,/g, '.');
                        el.value = v;
                    }
                } catch (err) {
                    // safe fallback: manual unformat
                    let v = el.value || '';
                    v = v.replace(/\./g, '').replace(/,/g, '.');
                    el.value = v;
                }
            });
        });
    }
});
</script>





