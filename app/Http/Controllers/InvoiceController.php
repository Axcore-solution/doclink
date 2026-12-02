<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Axcore\CoreSaas\Models\Transaction;
use Axcore\CoreSaas\Pdf\InvoiceBuilder;
use Axcore\CoreSaas\Support\Pdf;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Receipt/invoice PDF for a consultation payment (looked up from its ledger entry). */
class InvoiceController extends Controller
{
    public function show(Request $request, int $transaction, InvoiceBuilder $builder): Response
    {
        $transaction = Transaction::where('organization_id', Tenant::id())->findOrFail($transaction);
        $payment = Payment::with(['patient', 'appointment.doctor'])->where('transaction_id', $transaction->id)->firstOrFail();
        $number = 'INV-'.str_pad((string) $transaction->id, 6, '0', STR_PAD_LEFT);

        $pdf = $builder->build(Tenant::current(), [
            'invoice_number' => $number,
            'issued_on' => $transaction->occurred_on->toDateString(),
            'billed_to' => $payment->patient->name,
            'billed_to_lines' => [$payment->patient->code(), $payment->patient->phone, $payment->patient->email],
            'lines' => [['description' => __('accounting.invoice.consultation_with', ['name' => $payment->appointment?->doctor?->name ?? __('accounting.invoice.doctor_fallback')]), 'amount' => $transaction->amount()]],
            'status' => __('accounting.invoice.paid'),
            'notes' => $payment->transaction_ref ? __('accounting.invoice.paid_by', ['method' => Payment::methodLabel($payment->method), 'ref' => $payment->transaction_ref]).($payment->bank_name ? ' ('.$payment->bank_name.')' : '') : null,
        ]);

        return Pdf::respond($pdf, strtolower($number).'.pdf', download: $request->boolean('download'), pageNumbers: false);
    }
}
