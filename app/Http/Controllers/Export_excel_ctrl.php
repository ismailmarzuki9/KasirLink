<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class Export_excel_ctrl extends Controller
{
    //
    public function export_opnametoko()
    {
        return Excel::download(new UsersExport, 'opname_toko_' . date('dmY') . '.csv');
    }
}
