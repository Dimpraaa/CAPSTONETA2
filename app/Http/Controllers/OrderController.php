<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Penambahan validasi order_type dan penyesuaian table_number
        $request->validate([
            'order_type' => 'required|in:dine_in,take_away',
            'table_number' => 'required_if:order_type,dine_in',
            'payment_method' => 'required|in:qris,cash',
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:menus,id',
            'cart.*.qty' => 'required|integer|min:1',
            'cart.*.price' => 'required|numeric'
        ]);

        try {
            DB::beginTransaction();

            $table_id = null;

            // Cek meja HANYA jika tipenya Dine In
            if ($request->order_type === 'dine_in') {
                $table = Table::where('table_number', $request->table_number)->first();
                if (!$table) {
                    return response()->json(['success' => false, 'message' => 'Meja tidak ditemukan'], 404);
                }
                $table_id = $table->id;
            }

            $subtotal = 0;
            foreach ($request->cart as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }
            $tax = $subtotal * 0.10;
            $total_price = $subtotal + $tax;

            // Buat Data Pesanan Induk
            $order = Order::create([
                'user_id'        => auth()->id(),
                'table_id'       => $table_id, // Akan null jika take_away
                'order_type'     => $request->order_type, // Simpan tipe pesanan
                'total_price'    => $total_price,
                'status'         => 'pending',
                'payment_status' => $request->payment_method == 'qris' ? 'paid' : 'unpaid',
                'payment_method' => $request->payment_method,
                'transaction_id' => 'TRX-' . time(),
            ]);

            // Looping isi keranjang untuk membuat Order Item dan MENGURANGI STOK
            foreach ($request->cart as $item) {
                $menu = Menu::findOrFail($item['id']);

                if ($menu->stock < $item['qty']) {
                    throw new \Exception("Maaf, stok {$menu->name} tidak mencukupi. Sisa stok: {$menu->stock}");
                }

                $menu->decrement('stock', $item['qty']);

                OrderItem::create([
                    'order_id'       => $order->id,
                    'menu_id'        => $item['id'],
                    'quantity'       => $item['qty'],
                    'price_at_order' => $item['price'],
                    'subtotal'       => $item['price'] * $item['qty'],
                    'notes'          => $item['notes'] ?? null,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'redirect_url' => route('order.success', ['id' => $order->id])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function success($id)
    {
        $order = Order::with('items.menu', 'table')->findOrFail($id);
        return view('menu.success', compact('order'));
    }

    public function history($table_number)
    {
        // Tetap dilempar $table_number untuk kebutuhan frontend URL
        $table = Table::where('table_number', $table_number)->first();

        $orders = Order::with('items.menu', 'table')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('menu.history', compact('orders', 'table_number'));
    }
}
