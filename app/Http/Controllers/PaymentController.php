<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        return view('payment');
    }


    public function store()
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $amount = 50000; //500 rs in paisa

        // This block creates a payment order in Razorpay before the user makes the payment.
        $order = $api->order->create([
            'receipt' => 'order_' . time(),
            'amount' => $amount,
            'currency' => 'INR',

        ]);

        // After order is created, Razorpay gives back an order id.
        return  view('payment', [
            'order_id' => $order['id'],
            'amount' => $amount,
        ]);
    }
    // callback after payment sucessfull
    public function PaymentSuccess(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $attribute = [
            'razorpay_orderid' => $request->razorpay_order_id,
            'razorpay_paymentid' => $request->razorpay_paymentid,
            'razorpay_signature' => $request->razorpay_signature,

        ];
        try {
            $api->utility->verifyPaymentSignature($attribute);

            Payment::create([
                'razorpay_orderid' => $request->razorpay_order_id,
                'razorpay_paymentid' => $request->razorpay_paymentid,
                'razorpay_signature' => $request->razorpay_signature,
                'amount' => 50000,
                'status' => "success",
            ]);
        } catch (SignatureVerificationError $e) {

            Payment::create([
                'razorpay_orderid' => $request->razorpay_order_id,
                'razorpay_paymentid' => $request->razorpay_paymentid,
                'razorpay_signature' => $request->razorpay_signature,
                'amount' => 50000,
                'status' => "failed",
            ]);
        }
    }
}
