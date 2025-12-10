<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
<head><meta charset="utf-8"><title>Logbook Doc</title></head>
<body style="font-family: Arial, sans-serif;">
    <h2 style="text-align: center;">LAPORAN HARIAN ANGKASA PURA AVIASI</h2>
    <p style="text-align: center; font-size: 10pt;">
        {{ $report->location->name }} | {{ $report->shift->name }} | {{ $report->report_date->format('d F Y') }}
    </p>
    <hr>
    
    <p><strong>Petugas:</strong> {{ $report->user->name }} ({{ $report->user->nip }})</p>

    <table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background-color: #f0f0f0;">
                <th width="15%">Waktu</th>
                <th>Aktivitas</th>
                <th width="20%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($report->activities as $activity)
            <tr>
                <td align="center">{{ $activity->time->format('H:i') }}</td>
                <td>{{ $activity->activity }}</td>
                <td align="center">{{ $activity->condition_status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <div style="border: 1px solid #000; padding: 10px; background-color: #fafafa;">
        <strong>Catatan Handover:</strong><br>
        {{ $report->handover_notes ?? 'Tidak ada catatan.' }}
    </div>
</body>
</html>