<!DOCTYPE html>
<html>
<head>
    <title>Rekapitulasi Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #f0f0f0; font-weight: bold; text-transform: uppercase; text-align: center; }
        
        .status-approved { color: green; font-weight: bold; }
        .status-pending { color: orange; font-weight: bold; }
        .status-revision { color: red; font-weight: bold; }
        
        .footer { margin-top: 30px; text-align: right; font-size: 9px; font-style: italic; }
    </style>
</head>
<body>
    <div class="header">
        <h1>REKAPITULASI LAPORAN HARIAN</h1>
        <p>PT ANGKASA PURA AVIASI</p>
        <p>Periode: {{ $startDate->format('d F Y') }} s/d {{ $endDate->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 65px;">Tanggal</th>
                <th style="width: 80px;">Petugas</th>
                <th style="width: 80px;">Lokasi</th>
                <th style="width: 50px;">Shift</th>
                <th>Ringkasan Aktivitas</th>
                <th style="width: 60px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $index => $report)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ $report->report_date->format('d/m/Y') }}</td>
                <td>
                    <strong>{{ $report->user->name }}</strong><br>
                    <span style="font-size: 9px; color: #666;">{{ $report->user->nip }}</span>
                </td>
                <td>{{ $report->location->name }}</td>
                <td style="text-align: center;">{{ $report->shift->name }}</td>
                <td>
                    <ul style="margin: 0; padding-left: 15px;">
                        @foreach($report->activities->take(3) as $activity)
                            <li>
                                <span style="font-family: monospace;">{{ $activity->time->format('H:i') }}</span> - 
                                {{ Str::limit($activity->activity, 40) }}
                            </li>
                        @endforeach
                        @if($report->activities->count() > 3)
                            <li style="list-style: none; font-style: italic;">... (+{{ $report->activities->count() - 3 }} lainnya)</li>
                        @endif
                    </ul>
                </td>
                <td style="text-align: center;">
                    @if($report->status == 'approved') <span class="status-approved">APPROVED</span>
                    @elseif($report->status == 'submitted') <span class="status-pending">REVIEW</span>
                    @else <span class="status-revision">REVISI</span> @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data laporan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB oleh Administrator
    </div>
</body>
</html>