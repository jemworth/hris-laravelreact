<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payslip - {{ optional($payroll->employee)->full_name ?? 'Employee' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; margin: 0; padding: 8px; position: relative; page-break-inside: avoid; }
        .watermark { position: fixed; top: 50%; left: 50%; margin-left: -80px; margin-top: -80px; z-index: -1; opacity: 0.20; }
        .watermark img { max-width: 160px; max-height: 160px; width: auto; height: auto; }
        .header { text-align: center; border-bottom: 1px solid #333; padding-bottom: 6px; margin-bottom: 8px; }
        .header img { max-height: 40px !important; margin-bottom: 4px !important; }
        .header h2 { margin: 0 0 2px 0; font-size: 12px; }
        .header p { margin: 0; color: #666; font-size: 9px; }
        .payslip-title { text-align: center; font-size: 11px; font-weight: bold; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 6px; font-size: 9px; }
        table th, table td { padding: 3px 6px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background: #f5f5f5; font-weight: 600; }
        table th:first-child, table td:first-child { width: 35%; }
        .amount { text-align: right !important; }
        .total-row { font-weight: bold; background: #f9f9f9; }
        .footer { margin-top: 8px; font-size: 8px; color: #888; text-align: center; }
    </style>
</head>
<body>
    @if(!empty($logoBase64))
    <div class="watermark">
        <img src="data:image/png;base64,{{ $logoBase64 }}" alt="">
    </div>
    @endif
    <div style="page-break-inside: avoid;">
    <div class="header">
        @if(!empty($logoBase64))
        <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo" style="max-height: 40px; margin-bottom: 4px;">
        @endif
        <h2>HUMAN RESOURCE INFORMATION SYSTEM</h2>
        <p>Payslip</p>
    </div>

    <div class="payslip-title">PAYSLIP</div>

    <table>
        <tr>
            <th>Employee</th>
            <td>{{ optional($payroll->employee)->full_name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Pay Period</th>
            <td>{{ $payrollPeriod->period_start->format('M d, Y') }} - {{ $payrollPeriod->period_end->format('M d, Y') }}</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>{{ optional(optional($payroll->employee)->department)->name ?? '—' }}</td>
        </tr>
        <tr>
            <th>Position</th>
            <td>{{ optional(optional($payroll->employee)->position)->name ?? '—' }}</td>
        </tr>
    </table>

    <table>
        <tr>
            <th>Earnings</th>
            <th class="amount">Amount (Php)</th>
        </tr>
        <tr>
            <td>Gross Salary</td>
            <td class="amount">{{ number_format($payroll->gross_salary ?? 0, 2) }}</td>
        </tr>
        @if(($payroll->total_allowances ?? 0) > 0)
        <tr>
            <td>Allowances</td>
            <td class="amount">{{ number_format($payroll->total_allowances, 2) }}</td>
        </tr>
        @endif
        @foreach($payroll->items ?? [] as $item)
        @if(($item->type ?? '') === 'allowance')
        <tr>
            <td style="padding-left: 12px;">{{ $item->name ?? 'Allowance' }}</td>
            <td class="amount">{{ number_format($item->amount ?? 0, 2) }}</td>
        </tr>
        @endif
        @endforeach
    </table>

    <table>
        <tr>
            <th>Deductions</th>
            <th class="amount">Amount (Php)</th>
        </tr>
        @if(($payroll->sss ?? 0) > 0)
        <tr>
            <td>SSS</td>
            <td class="amount">({{ number_format($payroll->sss, 2) }})</td>
        </tr>
        @endif
        @if(($payroll->philhealth ?? 0) > 0)
        <tr>
            <td>PhilHealth</td>
            <td class="amount">({{ number_format($payroll->philhealth, 2) }})</td>
        </tr>
        @endif
        @if(($payroll->pagibig ?? 0) > 0)
        <tr>
            <td>Pag-IBIG</td>
            <td class="amount">({{ number_format($payroll->pagibig, 2) }})</td>
        </tr>
        @endif
        @if(($payroll->tax ?? 0) > 0)
        <tr>
            <td>Tax</td>
            <td class="amount">({{ number_format($payroll->tax, 2) }})</td>
        </tr>
        @endif
        @foreach($payroll->items ?? [] as $item)
        @if(($item->type ?? '') === 'deduction')
        <tr>
            <td style="padding-left: 12px;">{{ $item->name ?? 'Deduction' }}</td>
            <td class="amount">({{ number_format($item->amount ?? 0, 2) }})</td>
        </tr>
        @endif
        @endforeach
        @if(($payroll->total_deductions ?? 0) > 0)
        <tr>
            <td>Other Deductions</td>
            <td class="amount">({{ number_format($payroll->total_deductions, 2) }})</td>
        </tr>
        @endif
    </table>

    <table>
        <tr class="total-row">
            <th>NET PAY</th>
            <td class="amount">Php {{ number_format($payroll->net_salary ?? 0, 2) }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Status: {{ $payroll->status ?? 'Pending' }}</p>
        <p>Generated on {{ now()->format('M d, Y') }}</p>
    </div>
    </div>
</body>
</html>
