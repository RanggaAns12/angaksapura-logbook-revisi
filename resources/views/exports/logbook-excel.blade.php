<table>
    <thead>
        <tr><td colspan="3" style="font-weight: bold; text-align: center; font-size: 16px;">ANGSAPURA LOGBOOK REPORT</td></tr>
        <tr><td colspan="3" style="text-align: center;">{{ $report->location->name }} - {{ $report->shift->name }}</td></tr>
        <tr><td colspan="3" style="text-align: center;">Tanggal: {{ $report->report_date->format('d F Y') }}</td></tr>
        <tr></tr> <tr>
            <th style="background-color: #d1d5db; border: 1px solid #000000; font-weight: bold; width: 15px;">Jam</th>
            <th style="background-color: #d1d5db; border: 1px solid #000000; font-weight: bold; width: 50px;">Aktivitas</th>
            <th style="background-color: #d1d5db; border: 1px solid #000000; font-weight: bold; width: 20px;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($report->activities as $activity)
        <tr>
            <td style="border: 1px solid #000000; text-align: center;">{{ $activity->time->format('H:i') }}</td>
            <td style="border: 1px solid #000000;">{{ $activity->activity }}</td>
            <td style="border: 1px solid #000000; text-align: center;">{{ $activity->condition_status }}</td>
        </tr>
        @endforeach
        <tr></tr>
        <tr>
            <td colspan="3" style="border: 1px solid #000000; background-color: #f3f4f6;">
                <strong>Handover Notes:</strong> {{ $report->handover_notes }}
            </td>
        </tr>
    </tbody>
</table>