<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping, 
    WithStyles, 
    ShouldAutoSize,
    WithEvents
{
    protected $bulan;

    // ✅ GANTI Request → bulan
    public function __construct($bulan = null)
    {
        $this->bulan = $bulan;
    }

    public function collection()
    {
        $query = Laporan::query();

        // ✅ FILTER BULAN
        if ($this->bulan) {
            $query->whereMonth('created_at', $this->bulan);
        }

        return $query->get();
    }

    public function map($laporan): array
    {
        return [
            $laporan->nama,
            $laporan->email,
            $laporan->departemen,
            $laporan->lokasi,
            $laporan->kerusakan,
            $laporan->status,
            \Carbon\Carbon::parse($laporan->created_at)->format('d-m-Y H:i')
        ];
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Email',
            'Departemen',
            'Lokasi',
            'Kerusakan',
            'Status',
            'Tanggal Laporan'
        ];
    }

    /*
    =========================
    HEADER + STYLE EXCEL
    =========================
    */

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event){

                $sheet = $event->sheet->getDelegate();

                // INSERT SPACE ATAS
                $sheet->insertNewRowBefore(1, 5);

                // ================= HEADER =================
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'PT TRAKINDO UTAMA');

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A2', 'Facility Maintenance Department');

                $sheet->mergeCells('A3:G3');
                $sheet->setCellValue('A3', 'Jl. Gatot Subroto No. 87, Bandar Lampung');

                $sheet->mergeCells('A4:G4');
                $sheet->setCellValue('A4', 'LAPORAN KERUSAKAN FASILITAS');

                // ================= STYLE HEADER =================
                $sheet->getStyle('A1:A4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14
                    ],
                    'alignment' => [
                        'horizontal' => 'center'
                    ]
                ]);

                // ================= HEADER TABLE =================
                $sheet->getStyle('A6:G6')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => 'center'],
                    'fill' => [
                        'fillType' => 'solid',
                        'color' => ['rgb' => 'FFC107']
                    ]
                ]);

                // ================= BORDER =================
                $lastRow = $sheet->getHighestRow();

                $sheet->getStyle("A6:G$lastRow")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin'
                        ]
                    ]
                ]);

                // ================= WARNA STATUS =================
                foreach(range(7, $lastRow) as $row){

                    $status = $sheet->getCell("F$row")->getValue();

                    if($status == 'Selesai'){
                        $sheet->getStyle("F$row")->getFont()->getColor()->setRGB('28A745');
                    }
                    elseif($status == 'Pending'){
                        $sheet->getStyle("F$row")->getFont()->getColor()->setRGB('6C757D');
                    }
                    elseif($status == 'Proses'){
                        $sheet->getStyle("F$row")->getFont()->getColor()->setRGB('007BFF');
                    }
                }

            }
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }
}