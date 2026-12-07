<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductosExportNew;
use Carbon\Carbon;


class ExcelController extends Controller
{
    public function ProductoExportNew()
    {       
        $carbon = Carbon::now('America/Asuncion');
        return Excel::download(new ProductosExportNew, 'productos-'.$carbon.'.xlsx');
    
    }
}
