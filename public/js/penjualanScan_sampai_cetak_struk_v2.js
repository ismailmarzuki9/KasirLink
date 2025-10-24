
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
                                <td>Rp ${data.selling_price.toLocaleString()}</td>
                                <td><input type="number" value="1" min="1" max="${data.stock}" onchange="ubahJumlah('${data.product_code}', this.value)" class="form-control form-control-sm" style="width:80px;"></td>
                                <td>${data.totalStock}</td>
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
    function pilihNominal(nominal) {
        if (nominal === 'pas') {
            document.getElementById('nominalBayar').value = totalBelanja;
        } else {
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
                <p>Kasir: ${appData.kasir}</p>
            </div>
        </body>
        </html>
    `;


        const w = window.open();
        w.document.write(struk);
        w.document.close();
    }
