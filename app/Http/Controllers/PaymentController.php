<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuoteOrder;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{

    public function index()
    {
        $payments = QuoteOrder::latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = QuoteOrder::findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'nullable|string'
        ]);

        $payment = QuoteOrder::findOrFail($id);
        $payment->update([
            'order_status' => $request->order_status ?? $payment->order_status
        ]);

        return redirect()->route('payments.show', $id)->with('success', 'Order status updated successfully');
    }


    public function initiate(Request $request)
    {
        $data = $request->validate([
            'firstName' => 'required|string',
            'lastName'  => 'required|string',
            'email'     => 'required|email',
            'phone'     => 'required|string',
            'address'   => 'required|string',
            'squareFootage' => 'required|integer',
            'services'  => 'required|array',
            'others'    => 'nullable|file|max:50048',
            'floor_plan' => 'nullable|file|max:50048',
            'amount'    => 'required|numeric|min:1',
        ]);

        if ($request->hasFile('others')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->file('others')->extension();
            $request->file('others')->move(public_path('uploads/others'), $fileName);
            $data['others'] = 'uploads/others/' . $fileName;
        }

        if ($request->hasFile('floor_plan')) {
            $fileName = time() . '_' . uniqid() . '.' . $request->file('floor_plan')->extension();
            $request->file('floor_plan')->move(public_path('uploads/floor_plans'), $fileName);
            $data['floor_plan'] = 'uploads/floor_plans/' . $fileName;
        }


        // Normalize keys to match the DB column names
        $normalized = [
            'first_name' => $data['firstName'],
            'last_name'  => $data['lastName'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'address'    => $data['address'],
            'square_footage' => $data['squareFootage'],
            'services'   => $data['services'], // This will be casted automatically
            'amount'     => $data['amount'],
            'transaction_id' => uniqid('txn_'),
            'others'     => $data['others'] ?? null,
            'floor_plan' => $data['floor_plan'] ?? null,
            'status'     => 'pending',
        ];


        // Create Order
        $order = QuoteOrder::create([
            ...$normalized,
            'services' => json_encode($data['services']),
            'transaction_id' => uniqid('txn_'),
            'status' => 'pending',
        ]);

        // Prepare SSLCommerz request payload
        $post_data = [
            'store_id' => env('SSLCZ_STORE_ID'),
            'store_passwd' => env('SSLCZ_STORE_PASSWORD'),
            'total_amount' => $order->amount,
            'currency' => 'BDT',
            'tran_id' => $order->transaction_id,
            'success_url' => route('payment.success'),
            'fail_url' => route('payment.fail'),
            'cancel_url' => route('payment.cancel'),

            // Customer info
            'cus_name' => $order->first_name . ' ' . $order->last_name,
            'cus_email' => $order->email,
            'cus_add1' => $order->address,
            'cus_phone' => $order->phone,
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',

            'shipping_method' => 'NO',
            'product_name' => 'HVAC Design Quote',
            'product_category' => 'Engineering Service',
            'product_profile' => 'general',
        ];

        // Choose API endpoint
        $apiUrl = env('SSLCZ_MODE') === 'live'
            ? 'https://securepay.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php';

        // Send request to SSLCommerz
        $response = Http::asForm()->post($apiUrl, $post_data);

        if ($response->successful()) {
            $responseData = $response->json();
            if (isset($responseData['GatewayPageURL']) && $responseData['GatewayPageURL'] != '') {
                return response()->json([
                    'GatewayPageURL' => $responseData['GatewayPageURL']
                ]);
            } else {
                return response()->json(['error' => 'Failed to connect to payment gateway.'], 400);
            }
        } else {
            return response()->json(['error' => 'Payment request failed.'], 500);
        }
    }

    public function success(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order = QuoteOrder::where('transaction_id', $tran_id)->first();
        if ($order && $request->input('status') == 'VALID') {
            $order->update(['status' => 'paid']);
            return view('payment.success', compact('order'));
        }

        return view('payment.fail');
    }

    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');
        QuoteOrder::where('transaction_id', $tran_id)->update(['status' => 'failed']);
        return view('payment.fail');
    }

    public function cancel(Request $request)
    {
        return view('payment.cancel');
    }
}
