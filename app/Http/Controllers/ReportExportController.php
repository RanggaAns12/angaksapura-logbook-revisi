<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LogbookExport;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ReportExportController extends Controller
{
    // ... method export() yang lama biarkan saja ...

    // TAMBAHKAN METHOD INI:
    public function printRecap(Request $request)
    {
        $startDate = $request->query('start');
        $endDate = $request->query('end');

        // Validasi sederhana
        if (!$startDate || !$endDate) {
            abort(404, 'Tanggal tidak valid');
        }

        // Ambil semua laporan dalam rentang tanggal
        $reports = DailyReport::with(['user', 'location', 'shift', 'activities'])
                    ->whereBetween('report_date', [$startDate, $endDate])
                    ->orderBy('report_date', 'asc')
                    ->orderBy('created_at', 'asc')
                    ->get();

        $filename = "Rekap_Laporan_{$startDate}_sd_{$endDate}";

        // Load View PDF Rekap
        $pdf = Pdf::loadView('exports.rekapitulasi-pdf', [
            'reports' => $reports,
            'startDate' => Carbon::parse($startDate),
            'endDate' => Carbon::parse($endDate)
        ]);

        // Set kertas Landscape agar muat tabel lebar
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream($filename . '.pdf');
    }
}