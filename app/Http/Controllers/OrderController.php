<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('design')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('design')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,failed,cancel',
            'order_status' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status,
            'order_status' => $request->order_status ?? $order->order_status,
        ]);

        return redirect()->route('admin.orders.show', $id)->with('success', 'Order status updated successfully ✅');
    }
}
