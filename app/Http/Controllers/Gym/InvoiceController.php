<?php

namespace App\Http\Controllers\Gym;

use App\Http\Controllers\Controller;
use App\Models\gym\SalesTransaction;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function print($id)
    {
        $invoice = SalesTransaction::with(['member', 'subscription.plan', 'subscription.trainer', 'offer', 'salesperson', 'payments'])
            ->findOrFail($id);

        // ✅ إعدادات الخط والاتجاه
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Cairo',
            'default_font_size' => 12,
            'directionality' => 'rtl',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);

        $html = view('gym.invoice', compact('invoice'))->render();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('invoice-' . $invoice->invoice_number . '.pdf', 'I');
    }
    public function printprivateplan($id)
    {
        $invoice = SalesTransaction::with(['member', 'privatePlan.trainer', 'offer', 'salesperson', 'payments'])
            ->findOrFail($id);

        // ✅ إعدادات الخط والاتجاه
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'Cairo',
            'default_font_size' => 12,
            'directionality' => 'rtl',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
        ]);

        $html = view('gym.private_plan_sales_invoice', compact('invoice'))->render();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('invoice-' . $invoice->invoice_number . '.pdf', 'I');
    }
}