<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{
    public function index($slug)
    {
        $design = Design::where('slug', $slug)->first();
        return view('home.checkout', compact('design'));
    }


    public function initiate(Request $request)
    {
        $data = $request->validate([
            'design_id' => 'required|integer',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        $order = Order::create([
            'design_id' => $data['design_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'amount' => $data['amount'],
            'transaction_id' => uniqid('txn_'),
            'status' => 'pending',
        ]);

        $post_data = [
            'store_id' => env('SSLCZ_STORE_ID'),
            'store_passwd' => env('SSLCZ_STORE_PASSWORD'),
            'total_amount' => $order->amount,
            'currency' => 'BDT',
            'tran_id' => $order->transaction_id,
            'success_url' => route('order.success'),
            'fail_url' => route('order.fail'),
            'cancel_url' => route('order.cancel'),
            'cus_name' => $order->name,
            'cus_email' => $order->email,
            'cus_add1' => $order->address,
            'cus_phone' => $order->phone,
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'shipping_method' => 'NO',
            'product_name' => 'Design',
            'product_category' => 'Engineering Service',
            'product_profile' => 'general',
        ];
        // Choose API endpoint
        $apiUrl = env('SSLCZ_MODE') === 'live'
            ? 'https://securepay.sslcommerz.com/gwprocess/v4/api.php'
            : 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php';


        $response = Http::asForm()->post($apiUrl, $post_data);
        \Log::info($response->json()); // 👈 check the response

        if ($response->successful() && isset($response->json()['GatewayPageURL'])) {
            $gatewayURL = $response->json()['GatewayPageURL'];
            return redirect()->away($gatewayURL); // 👈 this actually redirects
        }

        return response()->json(['error' => 'Payment initialization failed', 'details' => $response->json()], 400);
    }


    // public function initiate(Request $request)
    // {
    //     $data = $request->validate([
    //         'design_id'     => 'required|integer',
    //         'name'          => 'required|string',
    //         'email'         => 'required|email',
    //         'phone'         => 'required|string',
    //         'address'       => 'required|string',
    //         'amount'        => 'required|numeric|min:1',
    //     ]);

    //     // Normalize keys to match the DB column names
    //     $normalized = [
    //         'design_id'  => $data['design_id'],
    //         'name'       => $data['name'],
    //         'email'      => $data['email'],
    //         'phone'      => $data['phone'],
    //         'address'    => $data['address'],
    //         'amount'     => $data['amount'],
    //         'transaction_id' => uniqid('txn_'),
    //         'status'     => 'pending',
    //     ];

    //     // Create Order
    //     $order = Order::create([
    //         ...$normalized,
    //         'transaction_id' => uniqid('txn_'),
    //         'status' => 'pending',
    //     ]);



    //     // Prepare SSLCommerz request payload
    //     $post_data = [
    //         'store_id' => env('SSLCZ_STORE_ID'),
    //         'store_passwd' => env('SSLCZ_STORE_PASSWORD'),
    //         'total_amount' => $order->amount,
    //         'currency' => 'BDT',
    //         'tran_id' => $order->transaction_id,
    //         'success_url' => route('order.success'),
    //         'fail_url' => route('order.fail'),
    //         'cancel_url' => route('order.cancel'),

    //         // Customer info
    //         'cus_name' => $order->name,
    //         'cus_email' => $order->email,
    //         'cus_add1' => $order->address,
    //         'cus_phone' => $order->phone,
    //         'cus_city' => 'Dhaka',
    //         'cus_country' => 'Bangladesh',

    //         'shipping_method' => 'NO',
    //         'product_name' => 'Design',
    //         'product_category' => 'Engineering Service',
    //         'product_profile' => 'general',
    //     ];

    //     // Choose API endpoint
    //     $apiUrl = env('SSLCZ_MODE') === 'live'
    //         ? 'https://securepay.sslcommerz.com/gwprocess/v4/api.php'
    //         : 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php';

    //     // Send request to SSLCommerz
    //     $response = Http::asForm()->post($apiUrl, $post_data);

    //     if ($response->successful()) {
    //         $responseData = $response->json();
    //         if (isset($responseData['GatewayPageURL']) && $responseData['GatewayPageURL'] != '') {
    //             return response()->json([
    //                 'GatewayPageURL' => $responseData['GatewayPageURL']
    //             ]);
    //         } else {
    //             return response()->json(['error' => 'Failed to connect to payment gateway.'], 400);
    //         }
    //     } else {
    //         return response()->json(['error' => 'Payment request failed.'], 500);
    //     }
    // }

    public function success(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order = Order::where('transaction_id', $tran_id)->first();
        if ($order && $request->input('status') == 'VALID') {
            $order->update(['status' => 'paid']);
            return view('order.success', compact('order'));
        }

        return view('order.fail');
    }

    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');
        Order::where('transaction_id', $tran_id)->update(['status' => 'failed']);
        return view('order.fail');
    }

    public function cancel(Request $request)
    {
        return view('order.cancel');
    }
}
