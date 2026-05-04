<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class DashboardController extends Controller
{
    public function kitchen()
    {
        $orders = Order::with('items.menu', 'table')
            ->whereIn('status', ['pending', 'preparing', 'served'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.kitchen', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            // Tambahkan 'cancelled' di sini
            'status' => 'required|in:pending,preparing,served,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status === 'unpaid') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'pending'
            ]);

            return redirect()->back()->with('success', 'Pembayaran tunai diterima. Pesanan kini berada di Antrean Masak.');
        }

        return redirect()->back()->with('error', 'Pesanan ini sudah tercatat lunas.');
    }
}
