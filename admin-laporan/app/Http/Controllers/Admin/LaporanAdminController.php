<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\StatusLaporanMail;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanAdminController extends Controller
{

    /*
    =========================
    DASHBOARD ADMIN
    =========================
    */

    public function index(Request $request)
    {

        $query = Laporan::query();


        /*
        =========================
        SEARCH NAMA / LOKASI
        =========================
        */

        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('lokasi', 'like', '%' . $request->search . '%');

            });

        }


        /*
        =========================
        FILTER CEPAT
        =========================
        */

        if ($request->filter == '7hari') {

            $query->where('created_at', '>=', now()->subDays(7));

        } elseif ($request->filter == '30hari') {

            $query->where('created_at', '>=', now()->subDays(30));

        } elseif ($request->filter == 'bulan') {

            $query->whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year);

        }


        /*
        =========================
        FILTER TANGGAL CUSTOM
        =========================
        */

        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereBetween('created_at', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);

        }


        /*
        =========================
        DATA LAPORAN
        =========================
        */

        $laporan = $query->latest()->get();


        /*
        =========================
        GRAFIK BULANAN
        =========================
        */

        $grafikQuery = clone $query;

        $chart = $grafikQuery->select(
            DB::raw('MONTH(created_at) as bulan'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('bulan')
        ->pluck('total','bulan')
        ->toArray();


        $grafikBulanan = [];

        for ($i = 1; $i <= 12; $i++) {

            $grafikBulanan[] = $chart[$i] ?? 0;

        }


        /*
        =========================
        PIE CHART DEPARTEMEN
        =========================
        */

        $departemenQuery = clone $query;

        $chartDepartemen = $departemenQuery->select(
            'departemen',
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('departemen')
        ->pluck('total','departemen')
        ->toArray();


        /*
        =========================
        RETURN VIEW
        =========================
        */

        return view('admin.dashboard', [
            'laporan' => $laporan,
            'grafikBulanan' => $grafikBulanan,
            'chartDepartemen' => $chartDepartemen
        ]);

    }



    /*
    =========================
    UPDATE STATUS LAPORAN
    =========================
    */

    public function updateStatus(Request $request, $id)
{
    $laporan = Laporan::findOrFail($id);

    // UPDATE STATUS
    $laporan->status = $request->status;

    // 🔥 TAMBAHAN: INPUT BIAYA
    if ($request->biaya !== null) {
        $laporan->biaya = $request->biaya;
    }

    $laporan->save();

    // EMAIL NOTIF
    if (($request->status == "Proses" || $request->status == "Selesai") && $laporan->email) {
        Mail::to($laporan->email)
            ->send(new StatusLaporanMail($laporan));
    }

    return back()->with('success', 'Status & biaya berhasil diperbarui');
}



    /*
    =========================
    HAPUS LAPORAN
    =========================
    */

    public function delete($id)
    {

        $laporan = Laporan::findOrFail($id);

        $laporan->delete();

        return back()->with('success', 'Laporan berhasil dihapus');

    }



    /*
    =========================
    EXPORT EXCEL
    =========================
    */

    public function export(Request $request)
    {

        return Excel::download(
            new LaporanExport($request),
            'laporan.xlsx'
        );

    }

    /*
    =========================
    EXPORT PDF
    =========================
    */

    public function exportPDF(Request $request)
{

    $query = Laporan::query();

    if ($request->tanggal_awal && $request->tanggal_akhir) {
        $query->whereBetween('created_at', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);
    }

    $laporan = $query->latest()->get();

    $pdf = Pdf::loadView('admin.laporan_pdf', compact('laporan'));

    return $pdf->download('laporan_kerusakan.pdf');

}

    /*
    =========================
    DATA LAPORAN
    =========================
    */

    public function laporan(Request $request)
{
    $query = Laporan::query();

    // FILTER TANGGAL
    if ($request->tanggal_awal && $request->tanggal_akhir) {
        $query->whereBetween('created_at', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);
    }

    $laporan = $query->latest()->get();

    return view('admin.laporan', compact('laporan'));
}

}