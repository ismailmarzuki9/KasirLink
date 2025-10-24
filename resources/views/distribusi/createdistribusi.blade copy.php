@extends('layouts.app')

@section('content')
    <div class="container">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('distribusi.store') }}" method="POST">
            @csrf
            <h1>Add Distribusi</h1>

            <!-- Asal Tipe -->
            <label>Asal Tipe:</label>
            <select name="asal_tipe" id="asal_tipe" class="form-control mb-2">
                <option value="">-- Pilih --</option>
                <option value="gudang">Gudang</option>
                <option value="toko">Toko</option>
            </select>

            <!-- Asal Nama Gudang / Toko -->
            <div class="mb-3">
                <label>Nama Asal:</label>
                <select name="asal_distribusi" id="asal_distribusi" class="form-control">
                    <option value="">-- Pilih asal terlebih dahulu --</option>
                </select>
            </div>

            <!-- Produk (Checkbox) -->
            <div id="produk-container" class="mb-3">
                <p class="text-muted">Pilih nama asal untuk menampilkan produk.</p>
                {{-- <div class="form-check mb-2 d-flex justify-content-evenly flex-wrap">

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}">PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}"> PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}"> PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}"> PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}"> PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                    <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                        <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                        <label class="form-check-label" for="produk${p.id}"> PR1002 - stok: 7 </label>
                        <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                    </div>

                </div> --}}
            </div>

            <!-- Ke Toko (Radio Button) -->
            <div class="mb-3">
                <label><strong>Ke Toko:</strong></label><br>
                @foreach($toko as $item)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="kode_toko" value="{{ $item->kode_toko }}" id="keToko{{ $item->id }}">
                        <label class="form-check-label" for="keToko{{ $item->id }}">
                            {{ $item->nama }}
                        </label>
                    </div>
                @endforeach
            </div>

            <!-- Tanggal Distribusi -->
             <div class="mb-3">
                <label for="tggl_distribusi" class="form-label">Tanggal Distribusi:</label>
                <input type="date" name="tggl_distribusi" class="form-control" id="tggl_distribusi" required>
            </div>

            <!-- Deskripsi -->
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi:</label>
                <textarea name="deskripsi" class="form-control" id="deskripsi" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Kirim</button>
        </form>

    </div>

    {{-- Start script Jquery untuk cheklist produk_code --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $('#asal_tipe').on('change', function () {
        const tipe = $(this).val();
        $('#asal_distribusi').html('<option>Loading...</option>');

        $.get('/get-asal-list/' + tipe, function(data) {
                let options = '<option value="">-- Pilih --</option>';
                data.forEach(item => {
                    options += `<option value="${item.nama}">${item.nama}</option>`;
                });
                $('#asal_distribusi').html(options);
                $('#produk-container').html('<p class="text-muted">Pilih nama asal untuk menampilkan produk.</p>');
            });
        });

        $('#asal_distribusi').on('change', function () {
            const tipe = $('#asal_tipe').val();
            const nama = $(this).val();

            if (nama && tipe) {
                $('#produk-container').html('<p>Loading produk...</p>');

                $.get('/get-produk-by-asal/' + tipe + '/' + nama, function(data) {
                    if (data.length === 0) {
                        $('#produk-container').html('<div class="text-danger">Tidak ada produk di stok ini.</div>');
                        return;
                    }

                    let html = `<label><strong>Pilih Produk:</strong></label>
                                <div class="form-check mb-2 d-flex justify-content-evenly flex-wrap">
                                `;

                    data.forEach(p => {
                        html += `
                                <div class="mx-2 my-2 col-4 col-md-2 col-lg-2">
                                    <input class="form-check-input" type="checkbox" name="product_id[]" value="${p.product_code}" id="produk${p.id}">
                                    <label class="form-check-label" for="produk${p.id}">
                                        ${p.product_code} - stok: ${p.stock_all}
                                    </label>
                                    <input type="number" name="jumlah_produk[${p.product_code}]" class="form-control mt-1" min="1" placeholder="Jumlah distribusi">
                                </div>
                        `;
                    });
                    // $('#produk-container').html(html);
                    html +=`</div>`;
                    $('#produk-container').html(html);
                });
            }
        });
    </script>

    <script>
        $('.produk-checkbox').on('change', function () {
            const product_code = $(this).val();
            const isChecked = $(this).is(':checked');

            if (isChecked) {
                $.ajax({
                    url: '/cek-stok-produk/' + product_code,
                    method: 'GET',
                    success: function (response) {
                        let html = '';
                        if (response.dari_gudang > 0) {
                            html += `<div class="form-check">
                                        <input class="form-check-input" type="radio" name="sumber_produk[${product_code}]" value="gudang" checked>
                                        <label class="form-check-label">Gudang (${response.dari_gudang} stok)</label>
                                    </div>`;
                        }
                        if (response.dari_toko > 0) {
                            html += `<div class="form-check">
                                        <input class="form-check-input" type="radio" name="sumber_produk[${product_code}]" value="toko">
                                        <label class="form-check-label">Toko (${response.dari_toko} stok)</label>
                                    </div>`;
                        }

                        if (html === '') {
                            html = `<div class="text-danger">Produk tidak tersedia di gudang atau toko!</div>`;
                        }

                        $('#stok-sumber-' + product_code).html(html);
                        $('#stok-info-' + product_code).slideDown();
                    }
                });
            } else {
                $('#stok-info-' + product_code).slideUp();
            }
        });
    </script>
    {{-- Start script Jquery untuk cheklist produk_code --}}
@endsection
