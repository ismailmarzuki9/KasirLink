<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Gudang_stok;
use App\Models\Toko;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\TransaksiAll;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Carbon\Carbon;


class SedingData extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Produk
        $faker = Faker::create('id_ID');

        $brands = [
            'Nike', 'Adidas', 'Zara', 'H&M', 'Uniqlo', 'Levi\'s', 'Gucci', 'Prada',
            'Supreme', 'Off-White', 'Balenciaga', 'Louis Vuitton', 'Puma', 'Under Armour',
            'The North Face', 'Tommy Hilfiger', 'Fila', 'Champion', 'Lacoste', 'Versace'
        ];

        foreach (range(1, 2000) as $i) {
            // Buat produk baru
            $produk = Produk::create([
                'product_code_detail'  => 'PRD1' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'product_code'         => 'PR' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'name_produk'          => $faker->randomElement($brands),
                'nama_gudang'          => 'Gudang satu',
                'asal_pembelian'      => $faker->company(),
                'description'          => $faker->sentence(8),
                'size'                 => $faker->randomElement(['S', 'M', 'L', 'XL', 'XXL']),
                'color'                => $faker->safeColorName(),
                'cost_price'           => $faker->numberBetween(20000, 80000),
                'selling_price'        => $faker->numberBetween(90000, 150000),
                'stock_all'            => $faker->numberBetween(5, 10),
            ]);

            // Tambahkan / update stok ke tabel gudang_stok
            Gudang_stok::updateOrCreate(
                [
                    'product_code' => $produk->product_code, // kunci unik berdasarkan kode produk
                    'nama_gudang'  => 'Gudang satu',
                ],
                [
                    'jumlah_g' => $produk->stock_all,
                    'alamat'   => 'Alamat Gudang Default',
                ]
            );
        }
        // Produk

        // --------------------------------------------------
            // $Toko =[
            //             [
            //                 'kode_toko' =>'T001',
            //                 'nama'=> "tokoA",
            //                 'alamat'=>'Jl.msmsmdN1',
            //             ],
            //             [
            //                 'kode_toko' =>'T002',
            //                 'nama'=> "tokoA",
            //                 'alamat'=>'Jl.msmsmdN1',
            //             ]
            //         ];
            // foreach ($Toko as $key => $data)
            // {
            //     toko::create($data);
            // }
            // =============================================================

            // $toko_ids = ['T001', 'T002', 'T003', 'T004', 'T005'];
            // $produk_codes = collect(range(1, 50))->map(fn($i) => 'P' . str_pad($i, 3, '0', STR_PAD_LEFT));

            // for ($i = 1; $i <= 200; $i++) { // isi 200 data dummy
            //     $jumlah = rand(1, 20);
            //     $harga = rand(10000, 200000); // harga satuan
            //     $total = $jumlah * $harga;

            //     // tanggal random dari Juni 2025 sampai sekarang
            //     $tanggal = Carbon::create(2025, 6, 1)->addDays(rand(0, now()->diffInDays(Carbon::create(2025, 6, 1))));

            //      $datainsert_1 = DB::table('Transaksi')->insert([
            //         // 'id_trxall'      => strtoupper(Str::random(10)),
            //         'toko_id'        => $toko_ids[array_rand($toko_ids)],
            //         'user_id'        => 'eefaca8e-9bd2-40f4-a260-4e1ec29d3fcc',
            //         'kode_transaksi' => 'TRXD' . strtoupper(Str::random(8)),
            //         'product_code'   => $produk_codes->random(),
            //         'jumlah'         => $jumlah,
            //         'harga'    => $total,
            //         'total_harga'    => $total,
            //         'tanggal'        => $tanggal,
            //         'created_at'     => now(),
            //         'updated_at'     => now(),
            //     ]);

            //     $datainsert_All = DB::table('Transaksi')->find($datainsert_1);

            //     TransaksiAll::create([
            //         'id_trxall' =>  'TRXAll' . strtoupper(Str::random(5)),
            //         'toko_id' =>  $datainsert_All->toko_id,
            //         'user_id'=>$datainsert_All->user_id,
            //         'kode_transaksi' => $datainsert_All->kode_transaksi,
            //         'product_code'=> $datainsert_All->product_code,
            //         'jumlah'=>$jumlah,
            //         'total_harga' =>$datainsert_All->total_harga,
            //         'tanggal'=>$tanggal,
            //     ]);
            // }
    }
}
