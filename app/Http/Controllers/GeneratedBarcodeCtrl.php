<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk; // sesuaikan dengan model kamu
use Milon\Barcode\DNS1D; // kalau pakai milon/barcode
use Milon\Barcode\DNS2D;

class GeneratedBarcodeCtrl extends Controller
{
    // generate untuk semua produk
    public function generateAll()
    {
        $products = Produk::all();

        return view('barcode.barcodeview', compact('products'));
    }

    // generate untuk 1 produk
    public function generateSingle($id)
    {
        $product = Produk::findOrFail($id);

        return view('barcode.barcodeview', compact('product'));
    }
}
