<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>DTR - All Employees</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 7px; margin: 0; padding: 6px; position: relative; }
        .watermark { position: fixed; top: 50%; left: 50%; margin-left: -80px; margin-top: -80px; z-index: -1; opacity: 0.20; }
        .watermark img { max-width: 160px; max-height: 160px; width: auto; height: auto; }
        .dtr-page { page-break-after: always; }
        .dtr-page:last-child { page-break-after: auto; }
        .header { text-align: center; margin-bottom: 4px; }
        .header img { max-height: 32px; margin-bottom: 2px; }
        .dtr-title { font-size: 11px; font-weight: bold; text-align: center; margin-bottom: 2px; }
        .emp-no { text-align: right; font-size: 7px; margin-bottom: 2px; }
        .info-block { margin-bottom: 4px; font-size: 7px; }
        .info-block span { margin-right: 12px; }
        table.dtr { width: 100%; border-collapse: collapse; font-size: 6px; }
        table.dtr th, table.dtr td { border: 1px solid #333; padding: 2px 3px; text-align: center; }
        table.dtr th { background: #f0f0f0; font-weight: 600; }
        table.dtr .day-col { width: 18px; }
        table.dtr .merged-cell { text-align: center; font-weight: bold; background: #f5f5f5; }
        table.dtr .holiday-row { background: #fff3cd !important; }
        table.dtr .sunday-row { background: #e7f3ff !important; }
        .cert { margin-top: 8px; font-size: 6px; border: 1px solid #333; padding: 4px; }
        .cert p { margin: 0 0 4px 0; }
    </style>
</head>
<body>
    @if(!empty($logoBase64))
    <div class="watermark">
        <img src="data:image/png;base64,{{ $logoBase64 }}" alt="">
    </div>
    @endif

    @foreach($allData as $data)
    <div class="dtr-page">
        @php $employee = $data['employee']; $period = $data['period']; $dtrData = $data['dtrData']; @endphp

        <div class="emp-no">EMPLOYEE NUMBER: {{ $employee->employee_id ?? $employee->id }}</div>
        <div class="dtr-title">DAILY TIME RECORD</div>

        <div class="header">
            @if(!empty($logoBase64))
            <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo" style="max-height: 32px;">
            @endif
        </div>

        <div class="info-block">
            <span><strong>NAME:</strong> {{ strtoupper($employee->full_name ?? 'N/A') }}</span>
            <span><strong>POSITION:</strong> {{ strtoupper(optional($employee->position)->name ?? 'N/A') }}</span>
            <span><strong>OFFICIAL HOURS:</strong> {{ $employee->regular_start_time ?? '8:00' }} - {{ $employee->regular_end_time ?? '17:00' }}</span>
            <span><strong>PAY PERIOD:</strong> {{ $period->period_start->format('M d') }} - {{ $period->period_end->format('M d, Y') }}</span>
        </div>

        <table class="dtr">
            <thead>
                <tr>
                    <th rowspan="2" class="day-col">DAY</th>
                    <th colspan="2">A.M.</th>
                    <th colspan="2">P.M.</th>
                    <th colspan="2">UNDERTIME</th>
                    <th colspan="2">OVERTIME</th>
                </tr>
                <tr>
                    <th>ARRIVAL</th>
                    <th>DEPARTURE</th>
                    <th>ARRIVAL</th>
                    <th>DEPARTURE</th>
                    <th>HOURS</th>
                    <th>MINUTES</th>
                    <th>HOURS</th>
                    <th>MINUTES</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dtrData as $row)
                <tr class="@if($row['label'] === 'SUNDAY') sunday-row @elseif($row['label'] === 'HOLIDAY') holiday-row @endif">
                    <td class="day-col">{{ $row['day'] }}</td>
                    @if($row['label'])
                    <td colspan="8" class="merged-cell">{{ $row['label'] }}</td>
                    @else
                    <td>{{ $row['time_in_am'] }}</td>
                    <td>{{ $row['time_out_am'] }}</td>
                    <td>{{ $row['time_in_pm'] }}</td>
                    <td>{{ $row['time_out_pm'] }}</td>
                    <td>{{ $row['undertime_hours'] ?: '' }}</td>
                    <td>{{ $row['undertime_minutes'] ?: '' }}</td>
                    <td>{{ $row['overtime_hours'] ?: '' }}</td>
                    <td>{{ $row['overtime_minutes'] ?: '' }}</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cert">
            <p>I CERTIFY ON MY HONOR THAT THE ABOVE IS A TRUE AND CORRECT REPORT OF THE HOURS OF WORK PERFORMED OF WHICH WAS MADE DAILY AT THE TIME OF ARRIVAL AND DEPARTURE FROM OFFICE</p>
            <p style="margin-top: 8px;">_________________________</p>
            <p>SIGNATURE</p>
            <p style="margin-top: 12px;"><strong>CERTIFIED BY:</strong></p>
            <p>_________________________</p>
            <p>SIGNATURE OVER PRINTED NAME</p>
        </div>
    </div>
    @endforeach
</body>
</html>
