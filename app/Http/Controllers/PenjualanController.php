<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function listData()
    {
        $penjualan = Penjualan::all();

        return response()->json($penjualan);
    }
}