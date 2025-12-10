<!DOCTYPE html>
<html>
<head>
    <title>Laporan Logbook</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 12px; }
        
        .meta-table { width: 100%; margin-bottom: 20px; }
        .meta-table td { padding: 4px; vertical-align: top; }
        .label { font-weight: bold; width: 130px; }

        .content-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .content-table th, .content-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .content-table th { background-color: #f0f0f0; text-transform: uppercase; font-size: 10px; }
        
        .footer { margin-top: 40px; width: 100%; }
        .signature-box { width: 200px; text-align: center; float: right; }
        .signature-line { margin-top: 60px; border-top: 1px solid #000; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT Angkasa pura Aviasi</h1>
        <p>Operational Logbook Report</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Nama Petugas</td>
            <td>: {{ $report->user->name }} ({{ $report->user->nip }})</td>
            <td class="label">Tanggal</td>
            <td>: {{ $report->report_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Lokasi / Area</td>
            <td>: {{ $report->location->name }} ({{ $report->location->area_code }})</td>
            <td class="label">Shift</td>
            <td>: {{ $report->shift->name }}</td>
        </tr>
    </table>

    <table class="content-table">
        <thead>
            <tr>
                <th style="width: 60px;">Waktu</th>
                <th>Deskripsi Aktivitas / Insiden</th>
                <th style="width: 100px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report->activities as $activity)
            <tr>
                <td style="text-align: center;">{{ $activity->time->format('H:i') }}</td>
                <td>{{ $activity->activity }}</td>
                <td style="text-align: center;">
                    {{ $activity->condition_status }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; border: 1px solid #000; padding: 10px;">
        <strong>Catatan Handover:</strong><br>
        {{ $report->handover_notes ?? '-' }}
    </div>

    <div class="footer">
        <div class="signature-box">
            <p>Mengetahui,<br>Supervisor Operasional</p>
            <div class="signature-line"></div>
            <p>{{ $report->approver->name ?? '( ........................... )' }}</p>
        </div>
    </div>
</body>
</html>