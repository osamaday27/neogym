<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>{{ $sale->invoice_number ?? 'PT-'.$sale->id }}</title>
    <style>
        body { font-family: 'Cairo', sans-serif; direction: rtl; color: #0f172a; font-size: 12px; }
        .head { background: #0f172a; color: #fff; padding: 24px; }
        .head h1 { margin: 0; font-size: 26px; letter-spacing: 1px; }
        .head .accent { color: #f97316; }
        .meta { width: 100%; margin: 18px 0; border-collapse: collapse; }
        .meta td { padding: 6px 8px; vertical-align: top; }
        .label { color: #64748b; font-size: 11px; }
        table.lines { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.lines th { background: #f1f5f9; color: #334155; text-align: right; padding: 10px; border-bottom: 2px solid #e2e8f0; }
        table.lines td { padding: 10px; border-bottom: 1px solid #e2e8f0; }
        .num { text-align: left; }
        .total td { font-weight: bold; font-size: 14px; }
        .badge { padding: 3px 10px; border-radius: 10px; font-size: 11px; }
        .paid { background: #dcfce7; color: #166534; } .partial { background: #fef3c7; color: #92400e; } .unpaid { background: #fee2e2; color: #991b1b; }
        .foot { margin-top: 30px; text-align: center; color: #64748b; font-size: 11px; }
    </style>
</head>
<body>
    <div class="head">
        <h1>Iron<span class="accent">Desk</span></h1>
        <div>{{ __('فاتورة تدريب خاص') }} — {{ $sale->invoice_number ?? 'PT-'.$sale->id }}</div>
    </div>

    <table class="meta">
        <tr>
            <td><div class="label">{{ __('العضو') }}</div>{{ $sale->member?->full_name ?? '-' }} ({{ $sale->member?->code }})</td>
            <td><div class="label">{{ __('المدرب') }}</div>{{ trim(($sale->trainer?->first_name ?? '').' '.($sale->trainer?->last_name ?? '')) ?: '-' }}</td>
            <td><div class="label">{{ __('التاريخ') }}</div>{{ optional($sale->created_at)->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <td><div class="label">{{ __('الفترة') }}</div>{{ $sale->start_date }} → {{ $sale->end_date }}</td>
            <td><div class="label">{{ __('البائع') }}</div>{{ $sale->salesperson?->name ?? '-' }}</td>
            <td><div class="label">{{ __('الحالة') }}</div><span class="badge {{ $sale->payment_status }}">{{ $sale->payment_status }}</span></td>
        </tr>
    </table>

    <table class="lines">
        <thead><tr><th>{{ __('البند') }}</th><th class="num">{{ __('المبلغ') }}</th></tr></thead>
        <tbody>
            <tr><td>{{ $sale->plan?->name ?? __('خطة تدريب خاص') }}</td><td class="num">{{ number_format((float) $sale->price, 2) }}</td></tr>
            <tr><td>{{ __('الخصم') }}</td><td class="num">-{{ number_format((float) $sale->discount + (float) $sale->coupon_discount, 2) }}</td></tr>
            <tr class="total"><td>{{ __('الإجمالي') }}</td><td class="num">{{ number_format((float) $sale->total, 2) }}</td></tr>
            <tr><td>{{ __('المدفوع') }}</td><td class="num">{{ number_format((float) $sale->paid_amount, 2) }}</td></tr>
            <tr><td>{{ __('المتبقي') }}</td><td class="num">{{ number_format((float) $sale->remaining_amount, 2) }}</td></tr>
        </tbody>
    </table>

    <div class="foot">{{ __('شكراً لاختيارك') }} <strong>IronDesk</strong> 💪</div>
</body>
</html>
