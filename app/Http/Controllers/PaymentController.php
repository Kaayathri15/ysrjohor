<?php

namespace App\Http\Controllers;

use App\Services\KiplePayService;
use App\Services\DonationService;
use App\Http\Requests\PaymentRequest;
use App\Http\Requests\QueryPaymentStatusRequest;
use App\Http\Requests\ProcessRefundRequest;
use App\Models\Payment;
use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Notifications\DonationThankYouNotification;

class PaymentController extends Controller
{
    protected $kiplePayService;
    protected $donationService;

    public function __construct(KiplePayService $kiplePayService, DonationService $donationService)
    {
        $this->kiplePayService = $kiplePayService;
        $this->donationService = $donationService;
    }

    /**
     * Track payment method usage statistics
     */
    protected function trackPaymentMethodUsage(Payment $payment): void
    {
        try {
            $paymentCode = $payment->payment_method;
            if ($paymentCode === 'kiplepay' && $payment->response_data) {
                $paymentCode = $payment->response_data['payment_code'] ?? null;
            }
            
            if ($paymentCode) {
                $paymentMethod = \App\Models\PaymentMethod::where('code', $paymentCode)->first();
                if ($paymentMethod) {
                    $paymentMethod->incrementUsage($payment->amount);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to track payment method usage', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Process payment request
     */
    public function processPayment(PaymentRequest $request): View
    {

        $reference = 'PAY_' . time() . '_' . Str::random(8);

        $donation = null;
        if (!$request->donation_id) {
            $donationData = [
                'customer_name' => $request->customer_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'amount' => $request->amount,
                'payment_method' => 'kiplepay',
                'type' => 'one_time',
                'payment_details' => [
                    'customer_name' => $request->customer_name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'submitted_at' => now()->toISOString(),
                ],
            ];
            if ($request->campaign_id) {
                $donationData['campaign_id'] = (int) $request->campaign_id;
            } elseif ($request->campaign_slug) {
                $campaign = \App\Models\Campaign::where('slug', $request->campaign_slug)->first();
                if ($campaign) {
                    $donationData['campaign_id'] = $campaign->id;
                }
            }
            
            $donation = $this->donationService->createDonation($donationData);
        } else {
            $donation = \App\Models\Donation::findOrFail($request->donation_id);
        }

        $paymentCode = $request->payment_code ?? 'kiplepay';

        $payment = Payment::create([
            'reference' => $reference,
            'amount' => $request->amount,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'donation_id' => $donation->id,
            'status' => 'pending',
            'payment_method' => $paymentCode,
        ]);

        $paymentData = [
            'reference' => $reference,
            'amount' => $request->amount,
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => 'Malaysia',
            'date' => now()->format('d F Y'),
        ];

        if ($request->payment_code) {
            $paymentData['payment_code'] = $request->payment_code;
        }

        $kiplePayData = $this->kiplePayService->createPaymentRequest($paymentData);

        session(['payment_reference' => $reference]);

        return view('payment.redirect', [
            'gatewayUrl' => $this->kiplePayService->getGatewayUrl(),
            'paymentData' => $kiplePayData,
        ]);
    }

    /**
     * Handle payment return from KiplePay
     */
    public function handleReturn(Request $request): RedirectResponse
    {
        Log::info('KiplePay return request received', [
            'method' => $request->method(),
            'data' => $request->all(),
            'headers' => $request->headers->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $paymentReference = session('payment_reference');
        
        if (!$paymentReference) {
            $paymentReference = $request->get('ord_mercref');
        }
        
        if (!$paymentReference) {
            Log::warning('No payment reference found in session or request');
            return redirect()->route('payment.result')->with('error', 'Invalid payment session.');
        }

        $payment = Payment::where('reference', $paymentReference)->first();
        
        if (!$payment) {
            Log::warning('Payment not found', ['reference' => $paymentReference]);
            return redirect()->route('payment.result')->with('error', 'Payment not found.');
        }

        $isValid = $this->kiplePayService->validatePaymentResponse($request->all());
        
        if (!$isValid) {
            Log::warning('Invalid KiplePay response signature', [
                'payment_reference' => $paymentReference,
                'response' => $request->all()
            ]);
            
            $payment->update(['status' => 'failed', 'response_data' => $request->all()]);
            return redirect()->route('payment.result')->with('error', 'Payment verification failed.');
        }

        $returnCode = $request->get('returncode');
        $wcId = $request->get('wcID');
        
        Log::info('Processing payment return', [
            'payment_reference' => $paymentReference,
            'return_code' => $returnCode,
            'wc_id' => $wcId,
        ]);
        
        switch ($returnCode) {
            case '100':
                $amountReceived = floatval($request->get('ord_totalamt', $payment->amount));
                $payment->update([
                    'status' => 'completed',
                    'amount' => $amountReceived,
                    'transaction_id' => $wcId,
                    'response_data' => $request->all(),
                    'completed_at' => now(),
                ]);
                
                $this->trackPaymentMethodUsage($payment);
                
                if ($payment->donation_id) {
                    $donation = Donation::find($payment->donation_id);
                    if ($donation) {
                        $updateData = [
                            'payment_reference' => $payment->reference,
                            'processed_at' => now(),
                        ];

                        if ($donation->donation_type === 'recurring') {
                            $recurringToken = $request->get('tok');
                            
                            if ($recurringToken) {
                                $updateData['recurring_token'] = $recurringToken;
                            }
                            
                            // If it's a 1-time recurrence, mark as completed immediately
                            if ($donation->recurring_installments == 1) {
                                $updateData['recurring_status'] = 'completed';
                                $updateData['status'] = 'completed';
                            } else {
                                $updateData['recurring_status'] = 'active';
                                $updateData['status'] = 'pending';
                            }
                            
                            // Check if start_date is today or in the past (immediate charge)
                            $startDate = $donation->recurring_start_date;
                            $isImmediate = $startDate && $startDate->startOfDay()->lte(now()->startOfDay());
                            
                            // Only set processed_at for the parent if it's an immediate charge
                            if (!$isImmediate) {
                                unset($updateData['processed_at']);
                            }
                            
                            $donation->update($updateData);

                            Log::info('Recurring donation subscription activated', [
                                'donation_id' => $donation->id,
                                'recurring_token' => $recurringToken ?? 'N/A',
                                'is_immediate' => $isImmediate
                            ]);

                            // Only create initial child transaction if it was an immediate charge (CREATAPP)
                            // FUTURE start dates (CREAT) will handle their first charge via Webhook on the start date
                            // We also verify if a full charge was actually received (vs a small auth charge)
                            $isFullCharge = $amountReceived >= floatval($donation->amount);

                            if ($isImmediate && $isFullCharge) {
                                $childDonation = new Donation();
                                $childDonation->parent_id = $donation->id;
                                $childDonation->donor_id = $donation->donor_id;
                                $childDonation->campaign_id = $donation->campaign_id;
                                $childDonation->amount = $donation->amount;
                                $childDonation->fee_amount = $donation->fee_amount;
                                $childDonation->total_amount = $donation->total_amount;
                                $childDonation->type = $donation->type;
                                $childDonation->donation_type = 'one_time';
                                $childDonation->status = 'completed';
                                $childDonation->payment_method = $donation->payment_method;
                                $childDonation->payment_reference = $payment->reference;
                                $childDonation->receipt_number = Donation::generateReceiptNumber();
                                $childDonation->fee_recovery = $donation->fee_recovery;
                                $childDonation->is_anonymous = $donation->is_anonymous;
                                $childDonation->donor_message = $donation->donor_message;
                                $childDonation->payment_details = $donation->payment_details;
                                $childDonation->processed_at = now();
                                $childDonation->save();

                                $payment->update(['donation_id' => $childDonation->id]);

                                 $this->donationService->processCompletedDonation($childDonation);
                                
                                 // Update recurrence count and next recurring date
                                 $donation->increment('current_recurrence');
                                 $donation->next_recurring_date = $donation->calculateNextRecurringDate();
                                 $donation->save();

                                 // Check for completion
                                 if ($donation->recurring_installments && $donation->current_recurrence >= $donation->recurring_installments) {
                                      $donation->update(['recurring_status' => 'completed']);
                                      Log::info('Recurring subscription completed on initial charge', ['subscription_id' => $donation->id]);
                                 }

                                Log::info('Created initial recurring transaction and updated next charge date', [
                                    'parent_id' => $donation->id,
                                    'child_id' => $childDonation->id,
                                    'next_charge' => $donation->next_recurring_date
                                ]);
                            } else {
                                Log::info('Skipped initial recurring transaction creation', [
                                    'donation_id' => $donation->id,
                                    'is_immediate' => $isImmediate,
                                    'is_full_charge' => $isFullCharge,
                                    'amount_received' => $amountReceived
                                ]);
                            }

                        } else {
                            $updateData['status'] = 'completed';
                            $donation->update($updateData);
                            
                            $this->donationService->processCompletedDonation($donation);
                        }
                    }
                }
                
                session(['payment_reference' => $payment->reference]);
                return redirect()->route('payment.result')->with('success', 'Payment completed successfully! A receipt has been sent to your email.');
                
            case 'E1':
                $payment->update(['status' => 'failed', 'response_data' => $request->all()]);
                return redirect()->route('payment.result')->with('error', 'Payment failed.');
                
            case 'E2':
                $payment->update(['status' => 'cancelled', 'response_data' => $request->all()]);
                return redirect()->route('payment.result')->with('warning', 'Payment was cancelled.');
                
            default:
                $payment->update(['status' => 'failed', 'response_data' => $request->all()]);
                return redirect()->route('payment.result')->with('error', 'Payment failed with code: ' . $returnCode);
        }
    }

    /**
     * Handle payment callback from KiplePay
     */
    public function handleCallback(Request $request): \Illuminate\Http\Response
    {
        Log::info('KiplePay callback received', [
            'data' => $request->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'headers' => $request->headers->all(),
        ]);

        $isValid = $this->kiplePayService->validatePaymentResponse($request->all());
        
        if (!$isValid) {
            Log::warning('Invalid KiplePay callback signature', $request->all());
            return response('Invalid signature', 400);
        }

        $merchantRef = $request->get('ord_mercref');
        $returnCode = $request->get('returncode');
        $wcId = $request->get('wcID');

        $payment = Payment::where('reference', $merchantRef)->first();
        
        if (!$payment) {
            Log::warning('Payment not found for callback', ['reference' => $merchantRef]);
            return response('Payment not found', 404);
        }

        switch ($returnCode) {
            case '100':
                $amountReceived = floatval($request->get('ord_totalamt', $payment->amount));
                $payment->update([
                    'status' => 'completed',
                    'amount' => $amountReceived,
                    'transaction_id' => $wcId,
                    'response_data' => $request->all(),
                    'completed_at' => now(),
                ]);
                
                $this->trackPaymentMethodUsage($payment);
                
                if ($payment->donation_id) {
                    $donation = Donation::find($payment->donation_id);
                    if ($donation) {
                        
                        if ($donation->donation_type === 'recurring' && !$donation->parent_id && $donation->recurring_status !== 'active') {
                             $recurringToken = $request->get('tok');
                             if ($recurringToken) {
                                 $donation->update(['recurring_token' => $recurringToken]);
                             }
                             
                             // Check if start_date is today or in the past (immediate charge)
                             $startDate = $donation->recurring_start_date;
                              $isImmediate = $startDate && $startDate->startOfDay()->lte(now()->startOfDay());
                              $isFullCharge = $amountReceived >= floatval($donation->amount);
                              
                              $updateData = [
                                  'recurring_status' => ($donation->recurring_installments == 1) ? 'completed' : 'active',
                                  'status' => ($donation->recurring_installments == 1) ? 'completed' : 'pending'
                              ];
                              // Only set processed_at for parent if immediate charge
                              if ($isImmediate) {
                                  $updateData['processed_at'] = now();
                              }
                              
                              $donation->update($updateData);
                             
                             $existingChild = Donation::where('parent_id', $donation->id)
                                ->where('payment_reference', $payment->reference)
                                ->first();
                                
                             if (!$existingChild && $isImmediate && $isFullCharge) {
                                $childDonation = new Donation();
                                $childDonation->parent_id = $donation->id;
                                $childDonation->donor_id = $donation->donor_id;
                                $childDonation->campaign_id = $donation->campaign_id;
                                $childDonation->amount = $donation->amount;
                                $childDonation->fee_amount = $donation->fee_amount;
                                $childDonation->total_amount = $donation->total_amount;
                                $childDonation->type = $donation->type;
                                $childDonation->donation_type = 'one_time';
                                $childDonation->status = 'completed'; 
                                $childDonation->payment_method = $donation->payment_method;
                                $childDonation->payment_reference = $payment->reference;
                                $childDonation->receipt_number = Donation::generateReceiptNumber();
                                $childDonation->fee_recovery = $donation->fee_recovery;
                                $childDonation->is_anonymous = $donation->is_anonymous;
                                $childDonation->donor_message = $donation->donor_message;
                                $childDonation->payment_details = $donation->payment_details;
                                $childDonation->processed_at = now();
                                $childDonation->save();
                                
                                $payment->update(['donation_id' => $childDonation->id]);
                                
                                $this->donationService->processCompletedDonation($childDonation);

                                // Update next recurring date
                                $donation->next_recurring_date = $donation->calculateNextRecurringDate();
                                $donation->save();

                                Log::info('Created initial recurring transaction via callback and updated next charge date', [
                                    'parent_id' => $donation->id,
                                    'child_id' => $childDonation->id,
                                    'next_charge' => $donation->next_recurring_date
                                ]);
                             }
                        } else {
                            $donation->update([
                                'payment_reference' => $payment->reference,
                            ]);
                            
                            $this->donationService->processCompletedDonation($donation);
                        }
                        
                        Log::info('Donation processing completed via callback', [
                            'donation_id' => $payment->donation_id,
                            'payment_id' => $payment->id,
                        ]);
                    }
                }
                break;
                
            case 'E1': // Failed
                $payment->update(['status' => 'failed', 'response_data' => $request->all()]);
                break;
                
            case 'E2': // Aborted
                $payment->update(['status' => 'cancelled', 'response_data' => $request->all()]);
                break;
        }

        return response('OK', 200);
    }

    /**
     * Handle recurring payment webhook (Server-to-Server)
     */
    public function handleWebhook(Request $request): \Illuminate\Http\Response
    {
        $signatureHeader = $request->header('Kiple-Signature');
        $rawPayload = $request->getContent();

        Log::info('KiplePay Webhook Received (Recurring)', [
            'header' => $signatureHeader,
            'data' => $request->all(),
            'ip' => $request->ip()
        ]);

        // Verify Signature (API v1.3.1)
        if (!$this->kiplePayService->verifyRecurringWebhookSignature($signatureHeader, $rawPayload)) {
            Log::error('KiplePay Webhook: Signature verification failed.');
            return response('Invalid signature', 403);
        }

        $merchantRef = $request->input('ord_mercref') ?? $request->input('reference_number');
        $transactionId = $request->input('wcID') ?? $request->input('transaction_id');
        $statusCode = $request->input('returncode') ?? $request->input('status_code');
        $amount = $request->input('amount');
        
        if (!$merchantRef) {
             Log::warning('Webhook: Missing merchant reference');
             return response('Missing reference', 400);
        }
        
        $donation = null;
        
        $originalPayment = Payment::where('reference', $merchantRef)->first();
        
        if ($originalPayment) {
            $relatedDonation = Donation::find($originalPayment->donation_id);
            if ($relatedDonation) {
                $donation = $relatedDonation->parent_id ? $relatedDonation->parent : $relatedDonation;
            }
        }
        
        if (!$donation) {
             $donation = Donation::where('payment_reference', $merchantRef)->first();
             if (!$donation && $request->input('tok')) {
                 $donation = Donation::where('recurring_token', $request->input('tok'))->first();
             }
        }

        if (!$donation) {
            Log::error('Webhook: Donation Subscription not found', ['ref' => $merchantRef]);
            return response('Donation/Subscription not found', 404);
        }
        
        if ($donation->parent_id) {
            $donation = $donation->parent;
        }

        $existingPayment = Payment::where('transaction_id', $transactionId)->first();
        if ($existingPayment) {
            return response('OK', 200);
        }

        $newRef = 'REC_' . time() . '_' . Str::random(6);
        
        $childDonation = new Donation();
        $childDonation->parent_id = $donation->id;
        $childDonation->donor_id = $donation->donor_id;
        $childDonation->campaign_id = $donation->campaign_id;
        $childDonation->amount = $amount ?? $donation->amount;
        $childDonation->fee_amount = $donation->fee_recovery ? $donation->fee_amount : 0;
        $childDonation->total_amount = $amount ?? $donation->total_amount;
        $childDonation->type = $donation->type;
        $childDonation->donation_type = 'one_time';
        $childDonation->status = 'pending';
        $childDonation->payment_method = 'kiplepay';
        $childDonation->receipt_number = Donation::generateReceiptNumber();
        $childDonation->fee_recovery = $donation->fee_recovery;
        $childDonation->is_anonymous = $donation->is_anonymous;
        $childDonation->donor_message = $donation->donor_message;
        
        $details = $donation->payment_details ?? [];
        $details['subscription_charge'] = true;
        $childDonation->payment_details = $details;
        
        $childDonation->save();

        $customerName = $donation->donor ? $donation->donor->full_name : 'Recurring Donor';
        $email = $donation->donor ? $donation->donor->email : 'no-email@example.com';
        $phone = $donation->donor ? $donation->donor->phone : '';

        $newPayment = Payment::create([
            'reference' => $newRef,
            'amount' => $amount ?? $donation->amount,
            'customer_name' => $customerName,
            'customer_email' => $email,
            'customer_phone' => $phone,
            'donation_id' => $childDonation->id,
            'status' => 'pending',
            'payment_method' => 'kiplepay',
            'transaction_id' => $transactionId,
            'response_data' => $request->all(),
        ]);

        // 6. Process Result
        if ($statusCode == '100' || $statusCode == 'success') {
            $newPayment->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
            
            $childDonation->update([
                'status' => 'completed',
                'payment_reference' => $newPayment->reference,
                'processed_at' => now()
            ]);

            // Process donation without sending default email (we will send specific notification)
            $this->donationService->processCompletedDonation($childDonation, false);
            
             // Increment Parent Recurrence
             $donation->increment('current_recurrence');
             
             // Update next recurring date for the parent
             $donation->next_recurring_date = $donation->calculateNextRecurringDate();
             $donation->save();
             
              // Check for completion
              if ($donation->recurring_installments && $donation->current_recurrence >= $donation->recurring_installments) {
                   $donation->update([
                       'recurring_status' => 'completed',
                       'status' => 'completed'
                   ]);
                   Log::info('Recurring subscription completed', ['subscription_id' => $donation->id]);
              }
            
            try {
                if ($childDonation->donor) {
                    $childDonation->donor->notify(new DonationThankYouNotification($childDonation));
                    Log::info('Sent recurring charge notification', ['donation_id' => $childDonation->id]);
                }
            } catch (\Exception $e) {
                Log::error('Failed to send recurring notification', ['error' => $e->getMessage()]);
            }
            
            Log::info('Webhook: Recurring charge processed successfully', [
                'parent_id' => $donation->id,
                'child_id' => $childDonation->id,
                'cycle' => $donation->current_recurrence
            ]);

        } else {
            $newPayment->update(['status' => 'failed']);
            $childDonation->update(['status' => 'failed']);
             Log::warning('Webhook: Recurring charge failed', ['status_code' => $statusCode]);
        }

        return response('OK', 200);
    }

    /**
     * Show payment result
     */
    public function showResult(): View
    {
        $paymentReference = session('payment_reference');
        $payment = null;
        
        if ($paymentReference) {
            $payment = Payment::with('donation')->where('reference', $paymentReference)->first();
            session()->forget('payment_reference');
        }

        return view('payment.result', compact('payment'));
    }

    /**
     * Query payment status
     */
    public function queryStatus(QueryPaymentStatusRequest $request): JsonResponse
    {
        $status = $this->kiplePayService->queryPaymentStatus(
            $request->reference,
            $request->amount
        );

        return response()->json($status);
    }

    /**
     * Process refund
     */
    public function processRefund(ProcessRefundRequest $request): JsonResponse
    {
        $refundData = [
            'transaction_id' => $request->transaction_id,
            'reason' => $request->reason,
            'with_fee' => $request->boolean('with_fee', false),
        ];

        $result = $this->kiplePayService->processRefund($refundData);

        return response()->json($result);
    }

    /**
     * Get FPX bank status
     */
    public function getFpxStatus(Request $request)
    {
        $channel = $request->get('channel', 'b2c');
        $bankCode = $request->get('bank_code');

        $status = $this->kiplePayService->getFpxBankStatus($channel, $bankCode);

        return response()->json($status);
    }

    /**
     * Show test information
     */
    public function showTestInfo(): View
    {
        $testAccounts = $this->kiplePayService->getTestAccountDetails();
        $testCards = $this->kiplePayService->getTestCards();
        
        return view('payment.test-info', compact('testAccounts', 'testCards'));
    }
}
