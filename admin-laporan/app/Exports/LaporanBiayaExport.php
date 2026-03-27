<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanBiayaExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping,
    WithEvents,
    ShouldAutoSize
{
    protected $bulan;
    protected $total = 0;

    public function __construct($bulan = null)
    {
        $this->bulan = $bulan;
    }

    public function collection()
    {
        $query = Laporan::query();

        if ($this->bulan) {
            $query->whereMonth('created_at', $this->bulan);
        }

        $data = $query->get();

        // HITUNG TOTAL BIAYA
        $this->total = $data->sum('biaya');

        return $data;
    }

    public function map($item): array
    {
        return [
            $item->nama,
            $item->departemen,
            $item->kerusakan,
            'Rp ' . number_format($item->biaya,0,',','.'),
            $item->status,
            \Carbon\Carbon::parse($item->created_at)->format('d-m-Y'),
        ];
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Departemen',
            'Kerusakan',
            'Biaya',
            'Status',
            'Tanggal',
        ];
    }

    /*
    =========================
    STYLE & HEADER
    =========================
    */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event){

                $sheet = $event->sheet->getDelegate();

                // SPACE ATAS
                $sheet->insertNewRowBefore(1, 5);

                // HEADER PERUSAHAAN
                $sheet->mergeCells('A1:F1');
                $sheet->setCellValue('A1', 'PT TRAKINDO UTAMA');

                $sheet->mergeCells('A2:F2');
                $sheet->setCellValue('A2', 'Facility Maintenance Department');

                $sheet->mergeCells('A3:F3');
                $sheet->setCellValue('A3', 'Jl. Gatot Subroto No. 87, Bandar Lampung');

                $sheet->mergeCells('A4:F4');
                $sheet->setCellValue('A4', 'LAPORAN BIAYA KERUSAKAN');

                // STYLE HEADER
                $sheet->getStyle('A1:A4')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14
                    ],
                    'alignment' => [
                        'horizontal' => 'center'
                    ]
                ]);

                // HEADER TABLE
                $sheet->getStyle('A6:F6')->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => 'center'],
                    'fill' => [
                        'fillType' => 'solid',
                        'color' => ['rgb' => '28A745'] // hijau
                    ]
                ]);

                $lastRow = $sheet->getHighestRow();

                // BORDER
                $sheet->getStyle("A6:F$lastRow")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin'
                        ]
                    ]
                ]);

                // WARNA STATUS
                foreach(range(7, $lastRow) as $row){

                    $status = $sheet->getCell("E$row")->getValue();

                    if($status == 'Selesai'){
                        $sheet->getStyle("E$row")->getFont()->getColor()->setRGB('28A745');
                    }
                    elseif($status == 'Pending'){
                        $sheet->getStyle("E$row")->getFont()->getColor()->setRGB('6C757D');
                    }
                    elseif($status == 'Proses'){
                        $sheet->getStyle("E$row")->getFont()->getColor()->setRGB('007BFF');
                    }
                }

                // ================= TOTAL BIAYA =================
                $totalRow = $lastRow + 2;

                $sheet->setCellValue("C$totalRow", 'TOTAL BIAYA');
                $sheet->setCellValue("D$totalRow", 'Rp ' . number_format($this->total,0,',','.'));

                $sheet->getStyle("C$totalRow:D$totalRow")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12
                    ]
                ]);

            }
        ];
    }
}