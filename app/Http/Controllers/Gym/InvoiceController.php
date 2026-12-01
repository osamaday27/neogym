<?php

namespace App\Http\Controllers\Gym;

use App\Http\Controllers\Controller;
use App\Models\Gym\PrivatePlanSale;
use App\Models\Gym\SalesTransaction;
use App\Support\GymPermissions;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function print(int $id)
    {
        $invoice = SalesTransaction::with(['member', 'subscription.plan', 'subscription.trainer', 'offer', 'salesperson', 'payments'])
            ->findOrFail($id);

        $this->authorize('view', $invoice);

        return $this->pdf(view('gym.invoice', compact('invoice'))->render(), $invoice->invoice_number);
    }

    public function printprivateplan(int $id)
    {
        abort_unless(auth()->user()->can(GymPermissions::TRAINERS) || auth()->user()->can(GymPermissions::FINANCE), 403);

        $sale = PrivatePlanSale::with(['member', 'plan', 'trainer', 'salesperson'])->findOrFail($id);

        return $this->pdf(view('gym.private_plan_sales_invoice', compact('sale'))->render(), $sale->invoice_number ?? 'PT-'.$sale->id);
    }

    private function pdf(string $html, ?string $number)
    {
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
            'tempDir' => storage_path('app/mpdf'),
        ]);
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="invoice-'.preg_replace('/[^A-Za-z0-9\-]/', '', (string) $number).'.pdf"',
        ]);
    }
}
