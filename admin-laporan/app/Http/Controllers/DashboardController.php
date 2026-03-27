<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        /* DATA LAPORAN */

        $laporan = Laporan::latest()->get();


        /* GRAFIK BULANAN */

        $chart = Laporan::select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('bulan')
        ->pluck('total','bulan');


        $chartBulanan = [];

        for($i=1;$i<=12;$i++){
            $chartBulanan[] = $chart[$i] ?? 0;
        }


        /* PIE CHART DEPARTEMEN */

        $chartDepartemen = Laporan::select(
            'departemen',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('departemen')
        ->pluck('total','departemen');


        return view('dashboard',[
            'laporan'=>$laporan,
            'chartBulanan'=>$chartBulanan,
            'chartDepartemen'=>$chartDepartemen
        ]);

    }
}