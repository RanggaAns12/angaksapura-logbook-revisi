<?php

namespace App\Exports;

use App\Models\DailyReport;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LogbookExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function view(): View
    {
        return view('exports.logbook-excel', [
            'report' => DailyReport::with(['user', 'activities', 'shift', 'location'])->findOrFail($this->id)
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]], // Judul Besar
            2 => ['font' => ['bold' => true]], // Sub Judul
            5 => ['font' => ['bold' => true]], // Header Tabel
        ];
    }
}