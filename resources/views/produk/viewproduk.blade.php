@extends('layouts.app')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-4">
                    <a  href="{{ route('add_produk') }}" class="btn btn-primary">{{ __('Add Produk') }}</a >
            </div>
    </div>
    <h2 class="mb-4">Daftar Produk</h2>
    <div class="table-responsive">
        {{-- Form untuk Generate semua barcode --}}
        <form action="{{ route('barcode.generate') }}" method="POST" class="mb-3">
            @csrf
            <button type="submit" class="btn btn-success">
                Generate Semua Barcode
            </button>
        </form>
        {{-- Form untuk Generate semua barcode --}}
        
        {{-- Tabel --}}
        <table id="data_tabels" class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 12%;">Kode Produk</th>
                    <th style="width: 16%;">Nama Produk</th>
                    <th style="width: 18%;">Asal Pembelian</th>
                    {{-- <th style="width: 15%;">Deskripsi</th> --}}
                    <th style="width: 2%;">Ukuran</th>
                    <th style="width: 2%;">Warna</th>
                    <th style="width: 12%;">Harga Beli</th>
                    <th style="width: 20%;">Harga Jual</th>
                    <th style="width: 20%;">Aksi</th>
                    <th style="width: 10%;">Barcode</th> {{-- header tambahan --}}
                </tr>
            </thead>
            <tbody>
                @forelse ($data_produk as $index => $product)
                    <tr>
                        <th scope="row" class="text-center">
                            {{ ($data_produk->currentPage() - 1) * $data_produk->perPage() + $index + 1 }}
                        </th>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->name_produk }}</td>
                        <td>{{ $product->asal_pembelian }}</td>
                        {{-- <td>{{ Str::limit($product->description, 50) }}</td> --}}
                        <td class="text-center">{{ $product->size }}</td>
                        <td class="text-center">{{ $product->color }}</td>
                        <td class="text-end">Rp {{ number_format($product->cost_price, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>

                        {{-- Aksi --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <button type="button" class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{ $product->id }}">
                                    Hapus
                                </button>
                                {{-- Modal konfirmasi hapus --}}
                                <div class="modal fade" id="confirmDeleteModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $product->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteModalLabel{{ $product->id }}">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            Apakah kamu yakin ingin menghapus produk <strong>{{ $product->name_produk }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('produk.destroy', $product->id) }}" method="POST" class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>

                        </div>
                        {{-- End Aksi --}}

                        {{-- Barcode --}}
                        <td class="text-center">
                            <a href="{{ route('barcode.generate.single', $product->id) }}" class="btn btn-sm btn-success">
                                Generate
                            </a>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">Belum ada data produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{-- Tabel --}}
    </div>
</div>
@endsection
