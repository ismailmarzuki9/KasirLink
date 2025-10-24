<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat_jalan;

class surat_jalan_ctrl extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_dari_ctrl=Surat_jalan::paginate(10);
        return view('pengiriman.showpengiriman', compact('data_dari_ctrl'));
    }

    public function create(){}
    public function store(Request $request){}
    public function show(string $id){}
    public function edit(string $id){}
    public function update(Request $request, string $id){}
    public function destroy(string $id){}
}
