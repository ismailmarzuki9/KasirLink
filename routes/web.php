<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShowUser_ctrl;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Cek_StatusPengirinController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TransaksiPenjualanController;
use App\Http\Controllers\Toko_ctrl;
use App\Http\Controllers\Produk_ctrl;
use App\Http\Controllers\Penjual;
use App\Http\Controllers\Gudang_ctrl;
use App\Http\Controllers\Distribusi_ctrl;
use App\Http\Controllers\DistribusiCheckStokController;
use App\Http\Controllers\tokoStok_ctrl;
use App\Http\Controllers\Toko_ctrl_stok_berdasarkan_toko;
use App\Http\Controllers\surat_jalan_ctrl;
use App\Http\Controllers\surat_jalan_cetak_ctrl;
use App\Http\Controllers\reject_ctrl;
use App\Http\Controllers\GeneratedBarcodeCtrl;
use App\Http\Controllers\Export_excel_ctrl;
use App\Http\Controllers\Asset_ctrl;
use App\Http\Controllers\Diskon_ctrl;
use App\Http\Controllers\Reseler_ctrl;

// use App\Http\Controllers\ATransaksiPenjualanController_1;

Route::get('/', function () {
    return view('auth.login');
});
// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();


Route::middleware(['auth', 'user-access:admin,kasir,gudang,opname'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

});

Route::middleware(['auth', 'mid_showuser:admin'])->group(function () {
    // USER
    Route::get('/show_user', [ShowUser_ctrl::class, 'show_user'])->name('show_user');
    Route::get('/edit_user_view/{id}', [ShowUser_ctrl::class, 'edit_user_view'])->name('edit_user_view');
    Route::patch('/edit_user_view/{id}', [ShowUser_ctrl::class, 'update_user'])->name('update_user');
    Route::delete('/delet_user/{id}', [ShowUser_ctrl::class, 'delet_user'])->name('delet_user');

    // // Toko stok
    Route::resource('/toko', Toko_ctrl::class);
    Route::resource('/toko_stok', tokoStok_ctrl::class);
    Route::get('/toko_stokAll', [tokoStok_ctrl::class, 'toko_stokAll']);

    //export excel
    Route::get('/export_excel', [Export_excel_ctrl::class, 'export_opnametoko'])->name('ex_opname_toko');

    // Generated Asset Toko
    Route::get('/asset', [Asset_ctrl::class, 'index'])->name('asset');

    // Diskon
    Route::get('/diskon_create/{id}', [Diskon_ctrl::class, 'diskon_create'])->name('diskon_create');
    // Form diskon
    // Route::get('/toko/diskon/{id}', [TokoController::class, 'diskon_create'])->name('diskon_create');

    // Proses simpan diskon
    Route::post('/toko/diskon/{id}', [Diskon_ctrl::class, 'diskon_store'])->name('diskon_store');

    // Reseler
    // Route::resource('reseler', Reseler_ctrl::class)->only(['index','create','store']);
    Route::get('/reseler', [Reseler_ctrl::class, 'index'])->name('reseler.index');
    Route::get('/reseler/create', [Reseler_ctrl::class, 'create'])->name('reseler.create');
    Route::Post('/reseler/store', [Reseler_ctrl::class, 'store'])->name('reseler.store');
    Route::Get('resler/show/{Reseler_code}',[Reseler_ctrl::class,'show'])->name('reseler.show');
    Route::get('/transaksi/{id}/{reseler}/cetak', [Reseler_ctrl::class, 'Cetak_Struk'])->name('transaksi.cetak');

});

Route::middleware(['auth', 'mid_showuser:admin,gudang'])->group(function () {
    // PRODUK
    Route::get('/show_produk',[Produk_ctrl::class, 'show_produk'])->name('show_produk');
    Route::get('/add_produk/view',[Produk_ctrl::class, 'add_produk'])->name('add_produk');
    Route::post('/add_produk/store',[Produk_ctrl::class, 'add_produk_store'])->name('add_produk_store');
    Route::get('/show_produk/{id}',[Produk_ctrl::class, 'show_edit_produk'])->name('products.edit');
    Route::put('/produk/{id}', [Produk_ctrl::class, 'update_produk'])->name('produk.update');
    Route::delete('/show_produk/{id}',[Produk_ctrl::class, 'delet_produk'])->name('produk.destroy');

    // GUDANG
    Route::resource('/gudang', Gudang_ctrl::class);
    // DISTRIBUSI
    Route::resource('/distribusi', Distribusi_ctrl::class);
    Route::get('/get-asal-list/{tipe}', [Distribusi_ctrl::class, 'getAsalList']);
    Route::get('/get-produk-by-asal/{tipe}/{id}', [Distribusi_ctrl::class, 'getProdukByAsal']);
    Route::get('/cek-stok-produk/{id}', [DistribusiCheckStokController::class, 'cekStok']);


    // PENGIRIMAN
    // Route::get('/show_penjual',[Penjual::class, 'penjual'])->name('penjual');
    // CEK STATUS PENGIRIMAN
    Route::resource('/status_pengiriman_add', Cek_StatusPengirinController::class);
    Route::resource('/surat_jalan', surat_jalan_ctrl::class);
    Route::get('/surat_jalan_cetak/{id}', [surat_jalan_cetak_ctrl::class, 'cetak'])->name('surat_jalan_cetak');

});

Route::middleware(['auth', 'mid_showuser:admin,kasir'])->group(function ()
{
    Route::resource('/penjualan', TransaksiPenjualanController::class);
    // Api Get data produk dari toko_stok
    Route::get('/api/produk/{kode_produk}/{kode_toko}', [TransaksiPenjualanController::class, 'getProduk']);

    // Route::get('/api/produk/{kode_produk}/{kode_toko}', function ($kode_produk, $kode_toko) {
    //     return \App\Models\Toko_stok::where('product_code', $kode_produk)
    //         ->where('kode_toko', $kode_toko)
    //         ->get();
    // });

    // Toko
    Route::get('/toko-stok-kasir', [Toko_ctrl_stok_berdasarkan_toko::class, 'show_stok_berdasarkan_kasir'])
    ->name('toko.stok_kasir');
    // pengieiman reject berdasarkan toko
    Route::post('/rejected/{product_code}', [Toko_ctrl_stok_berdasarkan_toko::class, 'rejeted_barang_brd_toko'])
    ->name('toko.rejected');

    // Rejeted
    Route::resource('/rejected', reject_ctrl::class);
    Route::post('/rejek', [reject_ctrl::class, 'kirim'])->name('rejected.kirim');

    // Generated Barcode
        // untuk semua produk
    Route::post('/barcode/generate', [GeneratedBarcodeCtrl::class, 'generateAll'])->name('barcode.generate');

    // untuk 1 produk
    Route::get('/barcode/generate/{id}', [GeneratedBarcodeCtrl::class, 'generateSingle'])->name('barcode.generate.single');




});

Route::middleware(['auth', 'mid_showuser:admin,opname'])->group(function ()
{
    // url di ganti dimana awalnya /toko-stok-kasir berubah menjadi /toko-stok-opname dikarenakan url menimpa sehingga harus diganti.
    Route::get('/toko-stok-opname', [Toko_ctrl_stok_berdasarkan_toko::class, 'show_stok_berdasarkan_kasir'])
    ->name('toko.stok_opname');

    //export excel
    Route::get('/export_excel', [Export_excel_ctrl::class, 'export_opnametoko'])->name('ex_opname_toko');

    Route::resource('/toko_stok', tokoStok_ctrl::class);
});



// Route::get('/cek-db', function () {
//     $db = DB::select("SELECT DATABASE() as db_name");
//     return view('cek-db', ['db_name' => $db[0]->db_name ?? 'Tidak terhubung']);
// })->name('cek-db');



