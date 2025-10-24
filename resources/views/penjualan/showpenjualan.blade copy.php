@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div id="appData"
            data-kode-toko="{{ $kodeToko }}"
            data-nama-toko="{{ $namaToko }}"
            data-alamat-toko="{{ $alamatToko }}"
            data-kasir="{{ auth()->user()->name ?? 'Kasir' }}">
        </div>

        <div class="alert alert-info">
            Anda sedang bertugas di toko: <strong id="kodeToko" >{{ $kodeToko ?? 'Belum terdaftar' }}</strong>
        </div>
        <!-- Input dan Detail Produk -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Input Produk Transaksi</h5>
                </div>
                <div class="card-body">
                    <form id="formScan">
                        @csrf
                        <div class="mb-3">
                            <label for="barcode" class="form-label">Scan / Input Kode Produk</label>
                            <input type="text" class="form-control" id="barcode" name="barcode" autofocus autocomplete="off">
                        </div>
                    </form>

                    <div class="table-responsive">
                        <h6 class="mt-4">Detail Produk Terpilih</h6>
                        <table class="table table-bordered table-striped" id="tableProduk">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Stok</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="produkList">
                                <!-- Baris produk akan muncul di sini -->
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
            <!-- TOTAL BELANJA -->
            <div class="mt-3 d-flex justify-content-end">
                <h5>Total Belanja: <strong id="totalBelanjaDisplay">Rp 0</strong></h5>
            </div>

        </div>

        <!-- Sidebar kanan -->
        <div class="col-md-4 mb-4">
            <!-- PEMBAYARAN -->
            <div class="mt-3">
                <h6>Pembayaran</h6>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <button type="button" class="btn btn-outline-secondary" onclick="pilihNominal(10000)">Rp 10.000</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="pilihNominal(20000)">Rp 20.000</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="pilihNominal(50000)">Rp 50.000</button>
                    <button type="button" class="btn btn-outline-secondary" onclick="pilihNominal(100000)">Rp 100.000</button>
                    {{-- <button type="button" class="btn btn-outline-secondary" onclick="pilihNominal('pas')">Cash</button> --}}
                    <button type="button" class="btn btn-outline-success" onclick="pilihNominal('qris')">QRIS</button>
                    <button type="button" class="btn btn-outline-success" onclick="pilihNominal('debit')">Debit</button>
                </div>
                <input type="number" id="nominalBayar" class="form-control mb-2" placeholder="Masukkan jumlah uang dibayarkan">
                <div id="kembalianInfo" class="fw-bold text-success"></div>
            </div>
            <!-- TOMBOL SIMPAN -->
            <button type="button" class="btn btn-primary mt-3 w-100" onclick="tambahSemuaTransaksi()">Simpan & Cetak Struk</button>

        </div>

    </div>
</div>

{{-- <script src="{{ asset('js/penjualanScan_sampai_cetak_struk_v2.js') }}"></script>  ERROR PADA MODE DEKSTOP--}}
<script>

    let no = 1;
    const produkTerpilih = {};
    let totalBelanja = 0;
    const appData = document.getElementById('appData').dataset;
    console.log(appData.kodeToko, appData.namaToko, appData.kasir);


    // ========== 1. SCAN PRODUK =============
    document.getElementById('formScan').addEventListener('submit', function(e) {
        e.preventDefault();
        let kode = document.getElementById('barcode').value;
        let kodeToko = document.getElementById('kodeToko').textContent.trim();

        fetch(`/api/produk/${kode}/${kodeToko}`)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    if (!produkTerpilih[data.product_code]) {
                        produkTerpilih[data.product_code] = { ...data, jumlah: 1 };

                        let row = `
                            <tr id="row_${data.product_code}">
                                <td>${no++}</td>
                                <td>${data.product_code}</td>
                                <td>${data.name_produk}</td>
                                <td>${Number(data.selling_price).toLocaleString("id-ID", {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                })}</td>
                                <td><input type="number" value="1" min="1" max="${data.stock}" onchange="ubahJumlah('${data.product_code}', this.value)" class="form-control form-control-sm" style="width:80px;"></td>
                                <td>${data.totalStock}</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="hapusProduk('${data.product_code}')">
                                    <i class="bi bi-x-circle"></i> Cancel
                                    </button>
                                </td>
                            </tr>
                        `;
                        document.getElementById('produkList').insertAdjacentHTML('beforeend', row);
                    } else {
                        produkTerpilih[data.product_code].jumlah++;
                        document.querySelector(`#row_${data.product_code} input`).value = produkTerpilih[data.product_code].jumlah;
                    }

                    hitungTotalBelanja();
                } else {
                    alert('Produk tidak ditemukan!');
                }

                document.getElementById('barcode').value = '';
                document.getElementById('barcode').focus();
            });
    });

    function hapusProduk(productCode) {
        if (confirm('Yakin ingin membatalkan produk ini?')) {
            delete produkTerpilih[productCode];
            const row = document.getElementById(`row_${productCode}`);
            if (row) row.remove();
            hitungTotalBelanja();
        }
    }

    function ubahJumlah(kode, jumlah) {
        produkTerpilih[kode].jumlah = parseInt(jumlah);
        hitungTotalBelanja();
    }

    // ========== 2. HITUNG TOTAL ============
    function hitungTotalBelanja() {
        totalBelanja = 0;
        for (let kode in produkTerpilih) {
            const produk = produkTerpilih[kode];
            totalBelanja += produk.selling_price * produk.jumlah;
        }
        document.getElementById('totalBelanjaDisplay').innerText = 'Rp ' + totalBelanja.toLocaleString();
        hitungKembalian();
    }

    // ========== 3. PEMBAYARAN ==============
    let metodeBayar = 'cash';
    function pilihNominal(nominal) {
        if (nominal === 'debit') {
            metodeBayar = 'debit';
            document.getElementById('nominalBayar').value = totalBelanja;
        } else if (nominal === 'qris') {
            metodeBayar = 'qris';
            document.getElementById('nominalBayar').value = totalBelanja;
        } else {
            metodeBayar = 'cash';
            document.getElementById('nominalBayar').value = nominal;
        }
        hitungKembalian();
    }


    function hitungKembalian() {
        let bayar = parseInt(document.getElementById('nominalBayar').value || 0);
        let kembalian = bayar - totalBelanja;
        if (!isNaN(kembalian)) {
            document.getElementById('kembalianInfo').innerText = 'Kembalian: Rp ' + kembalian.toLocaleString();
        }
    }

    document.getElementById('nominalBayar').addEventListener('input', hitungKembalian);

    // ========== 4. SIMPAN & CETAK ==========
    function tambahSemuaTransaksi() {
        let bayar = parseInt(document.getElementById('nominalBayar').value || 0);
        let kembalian = bayar - totalBelanja;

        if (isNaN(bayar) || bayar < totalBelanja) {
            alert("Nominal yang dibayarkan kurang!");
            return;
        }

        const data = [];
        for (let kode in produkTerpilih) {
            data.push({
                product_code: kode,
                jumlah: produkTerpilih[kode].jumlah,
                kode_toko: "{{ $kodeToko }}",
                type_pembayaran : metodeBayar,
            });
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('/penjualan', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ items: data })
        })
        .then(async (res) => {
            const contentType = res.headers.get("content-type");

            if (contentType && contentType.includes("application/json")) {
                const json = await res.json();

                if (!res.ok) {
                    alert("Error: " + (json.error || "Terjadi kesalahan server"));
                    return;
                }

                cetakStruk(bayar, kembalian, json.kode_transaksi);
                alert("Transaksi berhasil dan struk dicetak!");
                location.reload();
            } else {
                const html = await res.text();
                alert("Respon bukan JSON: " + html);
            }
        });
    }

    function cetakStruk(bayar, kembalian, kode_transaksi) {
        const now = new Date();
        const tanggal = now.toLocaleDateString();
        const jam = now.toLocaleTimeString();

        let struk = `
        <html>
        <head><title>Struk Belanja</title></head>
        <body onload="window.print()">
            <div style="text-align:center;">
                <h2>${appData.namaToko}</h2>
                <small>${appData.alamatToko}</small><br>
                <small>${kode_transaksi} || ${tanggal} ${jam}</small>
                <hr>
            </div>
            <div>
                <table width="100%">
    `;

        for (let kode in produkTerpilih) {
            const p = produkTerpilih[kode];
            const subtotal = p.jumlah * p.selling_price;
            struk += `<tr><td>${p.name_produk} x ${p.jumlah}</td><td align="right">Rp ${subtotal.toLocaleString()}</td></tr>`;
        }

        struk += `
                </table>
                <hr>
                <p>Total: Rp ${totalBelanja.toLocaleString()}</p>
                <p>Bayar: Rp ${bayar.toLocaleString()}</p>
                <p>Kembalian: Rp ${kembalian.toLocaleString()}</p>
                <p>Metode: ${metodeBayar.toUpperCase()}</p>
                <p>Kasir: ${appData.kasir}</p>
            </div>
        </body>
        </html>
    `;


        const w = window.open();
        w.document.write(struk);
        w.document.close();
    }

</script>
@endsection
