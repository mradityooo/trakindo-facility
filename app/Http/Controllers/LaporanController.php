<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Models\Laporan;
use App\Mail\LaporanBaruMail;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{

    /**
     * Form laporan
     */
    public function form()
    {
        return view('lapor');
    }


    /**
     * Kirim laporan
     */
    public function kirim(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'departemen' => 'required',
            'lokasi' => 'required',
            'kerusakan' => 'required',
            'deskripsi' => 'required',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240'
        ]);

        $buktiPath = null;

        // UPLOAD FILE
        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $filename = time().'_'.$file->getClientOriginalName();
            $buktiPath = $file->store('laporan', 'public');
        }

        // SIMPAN DB
        $laporan = Laporan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'departemen' => $request->departemen,
            'lokasi' => $request->lokasi,
            'kerusakan' => $request->kerusakan,
            'deskripsi' => $request->deskripsi,
            'bukti' => $buktiPath,
            'status' => 'Pending'
        ]);

        // EMAIL
        try {
            Mail::to('mhmrdt05@gmail.com')->send(new LaporanBaruMail($laporan));
        } catch (\Exception $e) {
            // skip kalau gagal
        }

        // GOOGLE SHEETS
        try {
            $url = "https://script.google.com/macros/s/AKfycbzQd6GHK71CnsZq8ngBYyaihi5tFbUMbi9JMMN27CYHhzNh-1HJHz4YKSuQHOrPq-dH/exec";

            $data = [
                'nama' => $request->nama,
                'departemen' => $request->departemen,
                'lokasi' => $request->lokasi,
                'kerusakan' => $request->kerusakan,
                'deskripsi' => $request->deskripsi,
                'bukti' => url($buktiPath)
            ];

            Http::asJson()->post($url, $data);

        } catch (\Exception $e) {
            // skip kalau error
        }

        return redirect('/lapor')->with('success', 'Laporan berhasil dikirim!');
    }


    /**
     * Halaman laporan biaya
     */
    public function biaya()
    {
        // TOTAL
        $totalBiaya = Laporan::sum('biaya');

        // BULAN INI
        $biayaBulanIni = Laporan::whereMonth('created_at', now()->month)
            ->sum('biaya');

        // GRAFIK BULANAN
        $biayaBulanan = Laporan::selectRaw('MONTH(created_at) as bulan, SUM(biaya) as total')
            ->groupBy('bulan')
            ->pluck('total','bulan');

        $grafikBiaya = [];
        for ($i = 1; $i <= 12; $i++) {
            $grafikBiaya[] = $biayaBulanan[$i] ?? 0;
        }

        // BIAYA PER DEPARTEMEN
        $biayaDepartemen = Laporan::select('departemen', DB::raw('SUM(biaya) as total'))
            ->groupBy('departemen')
            ->pluck('total','departemen');

        // 🔥 TAMBAHAN (BIAR BLADE TIDAK ERROR)
        $labelsDepartemen = $biayaDepartemen->keys();
        $dataDepartemen = $biayaDepartemen->values();

        // DATA TABEL
        $laporan = Laporan::latest()->get();

        return view('laporan.biaya', compact(
            'totalBiaya',
            'biayaBulanIni',
            'grafikBiaya',
            'biayaDepartemen',
            'labelsDepartemen',
            'dataDepartemen',
            'laporan'
        ));
    }

}