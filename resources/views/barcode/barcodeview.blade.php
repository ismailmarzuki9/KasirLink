@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Generated Barcode</h2>

    <div class="mb-3">
        <button onclick="window.print()" class="btn btn-primary no-print">
            🖨️ Print Barcode
        </button>
    </div>

    {{-- Banyak Produk --}}
    @isset($products)
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card shadow-sm h-100 text-center p-3">
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $product->name_produk }}</h6>
                            <p class="text-muted mb-1">{{ $product->product_code }}</p>
                            <p class="mb-2">
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                            </p>
                            <div class="barcode">
                                {!! DNS1D::getBarcodeHTML($product->product_code, 'C39', 2, 60) !!}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endisset

    {{-- Single Produk --}}
    @isset($product)
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="card shadow-sm text-center p-3">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $product->name_produk }}</h6>
                        <p class="text-muted mb-1">{{ $product->product_code }}</p>
                        <p class="mb-2">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </p>
                        <div class="barcode">
                            {!! DNS1D::getBarcodeHTML($product->product_code, 'C39', 2, 60) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endisset
</div>
@endsection
