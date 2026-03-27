<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;
use App\Exports\LaporanBiayaExport;

class LaporanController extends Controller
{
    /*
    =========================================
    HALAMAN LAPORAN BIAYA
    =========================================
    */
    public function biaya(Request $request)
    {
        $bulan = $request->bulan;

        $query = Laporan::query();

        // FILTER BULAN
        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        // TOTAL
        $totalBiaya = (clone $query)->sum('biaya');

        // BULAN INI (global)
        $biayaBulanIni = Laporan::whereMonth('created_at', now()->month)
            ->sum('biaya');

        // GRAFIK BULANAN (global)
        $biayaBulanan = Laporan::selectRaw('MONTH(created_at) as bulan, SUM(biaya) as total')
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $grafikBiaya = [];
        for ($i = 1; $i <= 12; $i++) {
            $grafikBiaya[] = $biayaBulanan[$i] ?? 0;
        }

        // TOP BIAYA (FILTER)
        $topBiaya = (clone $query)
            ->whereNotNull('biaya')
            ->orderByDesc('biaya')
            ->take(5)
            ->get();

        // DATA TABLE (FILTER)
        $laporan = (clone $query)
            ->latest()
            ->get();

        return view('laporan.biaya', compact(
            'totalBiaya',
            'biayaBulanIni',
            'grafikBiaya',
            'topBiaya',
            'laporan'
        ));
    }


    /*
    =========================================
    EXPORT (PDF & EXCEL)
    =========================================
    */
    public function export(Request $request)
    {
        $type  = $request->type;
        $bulan = $request->bulan;
        $mode  = $request->mode;

        /*
        =========================
        EXCEL
        =========================
        */
        if ($type == 'excel') {

            if ($mode == 'biaya') {
                return Excel::download(
                    new LaporanBiayaExport($bulan),
                    $this->namaFile('Laporan Biaya Kerusakan', $bulan, 'xlsx')
                );
            } 
            
            else {
                return Excel::download(
                    new LaporanExport($bulan),
                    $this->namaFile('Laporan Kerusakan', $bulan, 'xlsx')
                );
            }
        }


        /*
        =========================
        QUERY DATA (UNTUK PDF)
        =========================
        */
        $query = Laporan::query();

        if ($bulan) {
            $query->whereMonth('created_at', $bulan);
        }

        $data = $query->get();


        /*
        =========================
        PDF
        =========================
        */
        if ($type == 'pdf') {

            if ($mode == 'biaya') {
                $view = 'laporan.pdf';
                $nama = 'Laporan Biaya Kerusakan';
            } else {
                $view = 'admin.laporan_pdf';
                $nama = 'Laporan Kerusakan';
            }

            $pdf = Pdf::loadView($view, [
                'laporan' => $data
            ]);

            return $pdf->download(
                $this->namaFile($nama, $bulan, 'pdf')
            );
        }
    }


    /*
    =========================================
    HELPER NAMA FILE 🔥
    =========================================
    */
    private function namaFile($nama, $bulan, $ext)
    {
        $namaBulan = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        if ($bulan && isset($namaBulan[$bulan])) {
            $nama .= ' - ' . $namaBulan[$bulan];
        }

        return $nama . '.' . $ext;
    }
}