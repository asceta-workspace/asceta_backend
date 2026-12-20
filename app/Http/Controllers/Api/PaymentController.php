<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\AccadApply;
use App\Models\CsitmApply;
use App\Models\NceForm;
use App\Models\AdmissionForm;
use App\Models\PdeApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\PaymentSuccessMail;

class PaymentController extends Controller
{
    public function getConfig($formType)
    {
        $amount = config("services.payment.{$formType}");

        if (!$amount) {
            return response()->json(['message' => 'Invalid form type'], 400);
        }

        return response()->json([
            'amount' => $amount,
            'currency' => 'NGN',
            'formatted' => '₦' . number_format($amount, 2)
        ]);
    }

    public function initiate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'form_type' => 'required|in:accad,nce,admission,csitm,pde',
            'form_id' => 'required|uuid',
            'callback_url' => 'sometimes|url'
        ]);

        $merchantCode = config('services.interswitch.merchant_code');
        $txnRef = 'ASC-' . Str::upper(Str::random(10)) . '-' . time();

        // Get amount from config based on form type (in Naira)
        $amount = config("services.payment.{$request->form_type}");

        Log::info("Payment Init - Form Type: {$request->form_type}, Config Amount: {$amount}, Merchant: {$merchantCode}");

        if (!$amount) {
            return response()->json(['message' => 'Invalid form type or amount not configured'], 400);
        }

        // Create Payment Record
        // Map form_type to Model Class
        $paymentableType = match ($request->form_type) {
            'accad' => \App\Models\AccadApply::class,
            'csitm' => \App\Models\CsitmApply::class,
            'nce' => \App\Models\NceForm::class,
            'admission' => \App\Models\AdmissionForm::class,
            'pde' => \App\Models\PdeApplication::class,
            default => null,
        };

        $payment = Payment::create([
            'txn_ref' => $txnRef,
            'merchant_code' => $merchantCode,
            'amount' => $amount, // Store in Naira as per config
            'currency' => '566', // NGN
            'status' => 'pending',
            'customer_email' => $request->email,
            'description' => "Payment for {$request->form_type} form",
            'payment_reference' => $txnRef,
            'paymentable_type' => $paymentableType,
            'paymentable_id' => $request->form_id,
        ]);

        // Link payment to form
        $this->linkPaymentToForm($payment->id, $request->form_type, $request->form_id);

        return response()->json([
            'merchant_code' => $merchantCode,
            'pay_item_id' => config('services.interswitch.pay_item_id'),
            'txn_ref' => $txnRef,
            'amount' => $amount * 100, // Convert to Kobo for Interswitch
            'currency' => 566,
            'site_redirect_url' => $request->callback_url ?? env('FRONTEND_URL'),
            'mode' => config('services.interswitch.env')
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'txn_ref' => 'required',
        ]);

        $txnRef = $request->txn_ref;

        // Find payment first to get the correct amount
        $payment = Payment::where('txn_ref', $txnRef)->first();
        if (!$payment) {
            return response()->json(['message' => 'Payment reference not found'], 404);
        }

        // Verify with Interswitch API
        $merchantCode = config('services.interswitch.merchant_code');
        // Amount should be in Kobo for Interswitch
        $amountInKobo = $payment->amount * 100;

        // In TEST mode, the URL is different.
        $baseUrl = config('services.interswitch.env') === 'LIVE'
            ? 'https://webpay.interswitchng.com/collections/api/v1/gettransaction.json'
            : 'https://qa.interswitchng.com/collections/api/v1/gettransaction.json';

        try {
            // Note: Interswitch often requires Amount in the query param for verification hash/check check
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->get($baseUrl, [
                        'merchantcode' => $merchantCode,
                        'transactionreference' => $txnRef,
                        'amount' => $amountInKobo
                    ]);

            $data = $response->json();

            Log::info('Interswitch Verification Response: ', $data);

            if (isset($data['ResponseCode'])) {
                $payment->response_code = $data['ResponseCode'];
                $payment->response_description = $data['ResponseDescription'] ?? 'No description';

                // Only update amount if valid and not zero
                if (isset($data['Amount']) && $data['Amount'] > 0) {
                    $payment->amount = $data['Amount'] / 100; // Convert back to Naira
                }

                $payment->transaction_date = $data['TransactionDate'] ?? now();
                $payment->payment_reference = $data['PaymentReference'] ?? $txnRef;

                if ($data['ResponseCode'] === '00') {
                    $payment->status = 'success';
                    $payment->save();

                    // Update Form Status and get updated form info
                    $formInfo = $this->updateFormStatus($payment->id);

                    if ($formInfo) {
                        // Send Email
                        try {
                            Mail::to($payment->customer_email)->send(new PaymentSuccessMail(
                                $formInfo['name'],
                                $formInfo['application_id'],
                                $txnRef,
                                $payment->amount,
                                $formInfo['type']
                            ));
                        } catch (\Exception $e) {
                            Log::error('Failed to send payment success email: ' . $e->getMessage());
                        }
                    }

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Payment approved',
                        'data' => array_merge($payment->toArray(), [
                            'application_id' => $formInfo ? $formInfo['application_id'] : null
                        ])
                    ]);
                } else {
                    $payment->status = 'failed';
                    $payment->save();

                    return response()->json([
                        'status' => 'failed',
                        'message' => 'Payment failed: ' . $payment->response_description,
                        'data' => $payment
                    ]);
                }
            } else {
                return response()->json(['message' => 'Invalid response from gateway'], 500);
            }

        } catch (\Exception $e) {
            Log::error('Payment Verification Error: ' . $e->getMessage());
            return response()->json(['message' => 'Verification error'], 500);
        }
    }

    private function linkPaymentToForm($paymentId, $formType, $formId)
    {
        switch ($formType) {
            case 'accad':
                AccadApply::where('id', $formId)->update(['payment_id' => $paymentId]);
                break;
            case 'csitm':
                CsitmApply::where('id', $formId)->update(['payment_id' => $paymentId]);
                break;
            case 'nce':
                NceForm::where('id', $formId)->update(['payment_id' => $paymentId]);
                break;
            case 'admission':
                AdmissionForm::where('id', $formId)->update(['payment_id' => $paymentId]);
                break;
            case 'pde':
                PdeApplication::where('id', $formId)->update(['payment_id' => $paymentId]);
                break;
        }
    }

    private function updateFormStatus($paymentId)
    {
        // Find which form has this payment_id and update it
        // Since we don't strictly store the relationship on payment (poly), we search.
        // Or we could have stored form_type/id on payment table. iterating is fine for now/low volume or if we added columns.
        // Actually, let's try to update all 3 tables potentially? Efficient way:

        $pde = PdeApplication::where('payment_id', $paymentId)->first();
        if ($pde) {
            if (blank($pde->application_id)) {
                $pde->application_id = PdeApplication::nextApplicationId();
            }
            $pde->update([
                'paid' => true,
                'paid_at' => $pde->paid_at ?? now(),
                'application_status' => 'pending',
            ]);
            return [
                'name' => $pde->full_name,
                'application_id' => $pde->application_id,
                'type' => 'PDE'
            ];
        }

        $accad = AccadApply::where('payment_id', $paymentId)->first();
        if ($accad) {
            $accad->update(['paid' => true, 'paid_at' => now(), 'application_status' => 'pending']);
            return [
                'name' => $accad->full_name ?? ($accad->surname . ' ' . $accad->first_name),
                'application_id' => $accad->application_id,
                'type' => 'ACCAD'
            ];
        }

        $csitm = CsitmApply::where('payment_id', $paymentId)->first();
        if ($csitm) {
            $csitm->update(['paid' => true, 'paid_at' => now(), 'application_status' => 'pending']);
            return [
                'name' => $csitm->full_name ?? ($csitm->surname . ' ' . $csitm->first_name),
                'application_id' => $csitm->application_id,
                'type' => 'CSITM'
            ];
        }

        $nce = NceForm::where('payment_id', $paymentId)->first();
        if ($nce) {
            $nce->update(['paid' => true, 'paid_at' => now(), 'application_status' => 'pending']);
            return [
                'name' => $nce->full_name,
                'application_id' => $nce->application_id,
                'type' => 'NCE'
            ];
        }

        $admission = AdmissionForm::where('payment_id', $paymentId)->first();
        if ($admission) {
            $admission->update(['paid' => true, 'paid_at' => now(), 'application_status' => 'pending']);
            return [
                'name' => $admission->full_name,
                'application_id' => $admission->application_id,
                'type' => 'Admission'
            ];
        }

        return null;
    }
}
