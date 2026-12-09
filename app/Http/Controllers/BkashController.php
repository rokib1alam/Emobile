<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Library\Bkash\BkashPayment;

class BkashController extends Controller
{
    /**
     * Handle callback from bKash after payment
     */
    public function callback(Request $request)
    {
        $paymentID = $request->paymentID;
        $status = $request->status;

        // Find order
        $order = Order::where('bkash_payment_id', $paymentID)->first();

        if (!$order) {
            return redirect()->route('cart.view')->with('error', 'Order not found');
        }

        // Customer bKash e payment complete koreche
        if ($status === 'success') {
            $bkash = new BkashPayment();

            // Execute payment
            $executed = $bkash->executePayment($paymentID);

            if (($executed['statusCode'] ?? '') === '0000') {
                // Query kore payment confirm kora
                $queried = $bkash->queryPayment($paymentID);

                if (($queried['transactionStatus'] ?? '') === 'Completed') {
                    // Update order status
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'completed',
                        'ipn_response' => json_encode(['execute' => $executed, 'query' => $queried]),
                    ]);

                    // Send the invoice page
                    return redirect()->route('order.invoice', $order->transaction_id)
                                     ->with('success', 'Payment successful!');
                }
            }

            $order->update([
                'payment_status' => 'failed',
                'status' => 'failed',
                'ipn_response' => json_encode($executed),
            ]);

            return redirect()->route('cart.view')->with('error', 'Payment failed');
        }

        // Customer payment cancel koreche ba fail hoyeche
        $order->update([
            'payment_status' => $status === 'cancel' ? 'cancelled' : 'failed',
            'status' => $status === 'cancel' ? 'cancelled' : 'failed',
        ]);

        return redirect()->route('cart.view')->with('error', 'Payment cancelled');
    }
}
