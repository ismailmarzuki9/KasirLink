<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Toko;
use Illuminate\Database\QueryException;

class Toko_ctrl extends Controller  // CONTROLLER MURNI HANYA UNTUK CRUD TOKO BUKAN CRUD STOK TOKO
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // $data =Toko::all();
        $data = Toko::paginate(10); // Menampilkan 10 data per halaman
         return view('toko.viewtoko', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('toko.addtoko');
    }

    public function store(Request $request)
    {
        //
        $request->validate([
        'kode_toko' => 'required|in:T01,T02,T03,T04,T05,T06,T07,T09,T010,T011,T012,T013,T014,T015,T016,T017,T018,T019,T020',
        'nama' => 'required|string|max:100',
        'alamat' => 'required|string|max:255',
        ]);

        try {
            Toko::create([
                'kode_toko' => $request->kode_toko,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
            ]);

            return redirect()->route('toko.index')->with('success', 'Data toko berhasil ditambahkan!');
        } catch (QueryException $e) {
            // Tangkap error database seperti duplicate entry
            return redirect()->back()
                ->withErrors(['database' => 'Gagal menyimpan data: ' . $e->getMessage()])
                ->withInput(); // agar input sebelumnya tidak hilang
        }
    }


    public function show(string $id)
    {
        // show detail
    }

   // EDIT
    public function edit(string $id)
    {
        //
        $toko = Toko::findOrFail($id);
        return view('toko.edittoko', compact('toko'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $toko = Toko::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
        ]);

        $toko->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('toko.index')->with('success', 'Data toko berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $toko = Toko::findOrFail($id);
        $toko->delete();

        return redirect()->route('toko.index')->with('success', 'Data toko berhasil dihapus.');
    }
}
