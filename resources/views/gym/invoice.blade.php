<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('فاتورة') }} {{ $invoice->invoice_number ?? '-' }}</title>
    <style>
        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            direction: rtl;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .invoice-container {
            width: 210mm;
            min-height: 297mm;
            background: #fff;
            margin: 0 auto;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .invoice-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 40px;
            position: relative;
        }

        .invoice-header h1 {
            margin: 0;
            font-size: 32px;
        }

        .invoice-header small {
            opacity: 0.9;
        }

        .invoice-body {
            padding: 40px;
        }

        h2.section-title {
            color: #667eea;
            font-size: 20px;
            border-right: 4px solid #667eea;
            padding-right: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            font-size: 14px;
        }

        table th {
            background: #f1f1f1;
        }

        .totals {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }

        .totals .row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
        }

        .totals .row.total {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            font-weight: bold;
            border-radius: 6px;
            padding: 10px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .paid { background: #d4edda; color: #155724; }
        .partial { background: #fff3cd; color: #856404; }
        .unpaid { background: #f8d7da; color: #721c24; }

        .notes {
            background: #fffbe6;
            border-right: 4px solid #ffc107;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            color: #555;
        }

        .footer {
            text-align: center;
            padding: 25px;
            background: #f8f9fa;
            color: #777;
            font-size: 13px;
            border-top: 3px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="invoice-container">

        <!-- Header -->
        <div class="invoice-header">
            <h1>IronDesk</h1>
            <small>{{ __('مركزك الرياضي المتكامل') }}</small>
            <div style="position:absolute; top:40px; left:40px; text-align:left;">
                <h2>{{ __('فاتورة') }}</h2>
                <p>#{{ $invoice->invoice_number ?? 'INV-XXXX' }}</p>
            </div>
        </div>

        <!-- Body -->
        <div class="invoice-body">

            <!-- Member Info -->
            <h2 class="section-title">{{ __('معلومات العضو') }}</h2>
            <table>
                <tr>
                    <th>{{ __('الاسم') }}</th>
                    <td>{{ $invoice->member->first_name ?? '' }} {{ $invoice->member->last_name ?? '' }}</td>
                    <th>{{ __('كود العضو') }}</th>
                    <td>{{ $invoice->member->code ?? '-' }}</td>
                </tr>
                <tr>
                    <th>{{ __('الجوال') }}</th>
                    <td>{{ $invoice->member->phone ?? '-' }}</td>
                    <th>{{ __('البريد') }}</th>
                    <td>{{ $invoice->member->email ?? '-' }}</td>
                </tr>
            </table>

            <!-- Invoice Info -->
            <h2 class="section-title">{{ __('معلومات الفاتورة') }}</h2>
            <table>
                <tr>
                    <th>{{ __('التاريخ') }}</th>
                    <td>{{ $invoice->created_at?->format('Y-m-d') ?? '-' }}</td>
                    <th>{{ __('الوقت') }}</th>
                    <td>{{ $invoice->created_at?->format('h:i A') ?? '-' }}</td>
                </tr>
                <tr>
                    <th>{{ __('القائم بالبيع') }}</th>
                    <td>{{ $invoice->salesperson->name ?? '-' }}</td>
                    <th>{{ __('النوع') }}</th>
                    <td>{{ $invoice->type == 'renewal' ? __('تجديد اشتراك') : __('اشتراك جديد') }}</td>
                </tr>
            </table>

            <!-- Subscription Details -->
            <h2 class="section-title">{{ __('تفاصيل الاشتراك') }}</h2>
            <table>
                <tr>
                    <th>{{ __('الخطة') }}</th>
                    <td>{{ $invoice->subscription?->plan?->name ?? '-' }}</td>
                    <th>{{ __('المدرب') }}</th>
                    <td>{{ $invoice->subscription?->trainer?->first_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>{{ __('تاريخ البداية') }}</th>
                    <td>{{ $invoice->subscription?->start_date ?? '-' }}</td>
                    <th>{{ __('تاريخ النهاية') }}</th>
                    <td>{{ $invoice->subscription?->end_date ?? '-' }}</td>
                </tr>
            </table>

            <!-- Items -->
            <h2 class="section-title">{{ __('تفاصيل المبلغ') }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>{{ __('البند') }}</th>
                        <th style="text-align:left;">{{ __('المبلغ (ج.م)') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ __('سعر الاشتراك الأساسي') }}</td>
                        <td style="text-align:left;">{{ number_format((float)(($invoice->total ?? 0) + ($invoice->discount_value ?? 0)), 2) }}</td>
                    </tr>
                    @if(($invoice->discount_value ?? 0) > 0)
                    <tr>
                        <td>{{ __('الخصم') }}
                            @if(!empty($invoice->coupon_code))
                                <span style="color:#28a745;font-size:12px;">({{ __('كوبون') }}: {{ $invoice->coupon_code }})</span>
                            @endif
                        </td>
                        <td style="color:#dc3545;text-align:left;">-{{ number_format((float)($invoice->discount_value ?? 0), 2) }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <!-- Payments -->
            @if($invoice->payments && $invoice->payments->count() > 0)
            <h2 class="section-title">{{ __('المدفوعات') }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>{{ __('طريقة الدفع') }}</th>
                        <th>{{ __('المبلغ') }}</th>
                        <th>{{ __('مرجع') }}</th>
                        <th>{{ __('ملاحظات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->payments as $payment)
                    <tr>
                        <td>{{ strtoupper($payment->method ?? 'CASH') }}</td>
                        <td>{{ number_format((float)($payment->amount ?? 0), 2) }}</td>
                        <td>{{ $payment->reference ?? '-' }}</td>
                        <td>{{ $payment->notes ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif

            <!-- Totals -->
            <div class="totals">
                <div class="row">
                    <span>{{ __('الإجمالي بعد الخصم') }}:</span>
                    <span>{{ number_format((float)($invoice->total ?? 0), 2) }} {{ __('ج.م') }}</span>
                </div>
                <div class="row">
                    <span>{{ __('المبلغ المدفوع') }}:</span>
                    <span style="color:#28a745;">{{ number_format((float)($invoice->paid_amount ?? 0), 2) }} {{ __('ج.م') }}</span>
                </div>
                @if(($invoice->remaining_amount ?? 0) > 0)
                <div class="row">
                    <span>{{ __('المتبقي') }}:</span>
                    <span style="color:#dc3545;">{{ number_format((float)($invoice->remaining_amount ?? 0), 2) }} {{ __('ج.م') }}</span>
                </div>
                @endif
                <div class="row total">
                    <span>{{ __('الإجمالي النهائي') }}:</span>
                    <span>{{ number_format((float)($invoice->total ?? 0), 2) }} {{ __('ج.م') }}</span>
                </div>
                <div class="row">
                    <span>{{ __('حالة الدفع') }}:</span>
                    @php
                        $status = $invoice->payment_status ?? 'unpaid';
                        $badge = match($status) {
                            'paid' => 'paid',
                            'partial' => 'partial',
                            default => 'unpaid'
                        };
                        $label = match($status) {
                            'paid' => __('✓ مدفوع بالكامل'),
                            'partial' => __('⚠ مدفوع جزئياً'),
                            default => __('✗ غير مدفوع')
                        };
                    @endphp
                    <span class="badge {{ $badge }}">{{ $label }}</span>
                </div>
            </div>

            <!-- Notes -->
            @if(!empty($invoice->notes))
            <div class="notes">
                <strong>{{ __('ملاحظات') }}:</strong><br>
                {{ $invoice->notes }}
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="footer">
            {{ __('شكراً لاختيارك') }} <strong>IronDesk</strong> 💪<br>
            {{ __('نتمنى لك تجربة رياضية ممتعة وصحة دائمة.') }}<br><br>
            <small>{{ __('تم إنشاء الفاتورة في') }} {{ $invoice->created_at?->format('Y-m-d h:i A') ?? now()->format('Y-m-d h:i A') }}</small>
        </div>

    </div>
</body>
</html>
