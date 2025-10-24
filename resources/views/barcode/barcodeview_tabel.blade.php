@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Generated Barcode</h2>

    <div class="mb-3">
        <button onclick="window.print()" class="btn btn-primary no-print">
            🖨️ Print Barcode
        </button>
    </div>

    {{-- Tabel Produk dengan Barcode --}}
    @isset($products)
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        {{-- <th>Kode Produk</th> --}}
                        {{-- <th>Harga</th> --}}
                        <th>Barcode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $product->name_produk }}</td>
                            {{-- <td>{{ $product->product_code }}</td> --}}
                            {{-- <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td> --}}
                            <td>
                                {!! DNS1D::getBarcodeHTML($product->product_code, 'C39', 2, 60) !!}
                                <br>
                                <small>{{ $product->product_code }}</small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endisset

    {{-- Single Produk --}}
    @isset($product)
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Produk</th>
                        {{-- <th>Kode Produk</th> --}}
                        {{-- <th>Harga</th> --}}
                        <th>Barcode</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $product->name_produk }}</td>
                        {{-- <td>{{ $product->product_code }}</td> --}}
                        {{-- <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td> --}}
                        <td>
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C39', 2, 60) !!}
                            {{-- {!! DNS1D::getBarcodeHTML($product->product_code, 'C39+', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C39E', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C39E+', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C93', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'S25', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'S25+', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'I25', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'I25+', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C128', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C128A', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C128B', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C128C', 2, 60) !!} --}}
                            {{-- {!! DNS1D::getBarcodeHTML($product->id, 'EAN2', 2, 60) !!} --}}
                            {{-- {!! DNS1D::getBarcodeHTML($product->id, 'EAN5', 2, 60) !!} --}}
                            {{-- {!! DNS1D::getBarcodeHTML('12345670', 'EAN8', 2, 60) !!} --}}
                            {{-- {!! DNS1D::getBarcodeHTML('1234567890128', 'EAN13', 2, 60) !!} --}}
                            {{-- {!! DNS1D::getBarcodeHTML($product->product_code, 'UPCA', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'UPCE', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'MSI', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'MSI+', 2, 60) !!}
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'POSTNET', 2, 60) !!} --}}

                            {{-- QR Code 2D --}}
                            {{-- {!! DNS2D::getBarcodeHTML($product->product_code, 'QRCODE') !!} --}}
                            <br>
                            <small>{{ $product->product_code }}</small>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endisset
</div>
@endsection
