<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;
use App\Models\Table;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ==================================
    // MODUL DASHBOARD RINGKASAN
    // ==================================
    public function index()
    {
        // 1. Total Pendapatan Hari Ini
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('payment_status', 'paid')
            ->sum('total_price');

        // 2. Pesanan Sukses Hari Ini
        $completedOrdersCount = Order::whereDate('created_at', today())
            ->where('status', 'served')
            ->count();

        // 3. Menu Tersedia
        $activeMenuCount = Menu::where('stock', '>', 0)->count();

        // 4. 10 Transaksi Terakhir
        $recentOrders = Order::with('table')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayRevenue',
            'completedOrdersCount',
            'activeMenuCount',
            'recentOrders'
        ));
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

    // ==================================
    // MODUL MANAJEMEN MENU
    // ==================================
    public function menuIndex()
    {
        $menus = Menu::with('category')->latest()->get();
        $categories = Category::all();
        return view('admin.menu', compact('menus', 'categories'));
    }

    public function menuStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|url'
        ]);

        Menu::create($request->all());
        return redirect()->back()->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function menuUpdate(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'image_url' => 'nullable|url'
        ]);

        Menu::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Data menu berhasil diperbarui!');
    }

    public function menuDestroy($id)
    {
        Menu::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Menu berhasil dihapus!');
    }

    // FITUR BARU: TOGGLE SOLD OUT
    public function menuToggleStock($id)
    {
        $menu = Menu::findOrFail($id);

        if ($menu->stock > 0) {
            $menu->update(['stock' => 0]);
            return redirect()->back()->with('success', "Menu '{$menu->name}' berhasil ditandai sebagai HABIS (Sold Out).");
        } else {
            $menu->update(['stock' => 50]); // Default isi ulang
            return redirect()->back()->with('success', "Menu '{$menu->name}' kembali TERSEDIA dengan stok 50 porsi.");
        }
    }

    // ==================================
    // MODUL MANAJEMEN MEJA & QR CODE
    // ==================================
    public function tableIndex()
    {
        $tables = Table::orderBy('table_number', 'asc')->get();
        return view('admin.tables', compact('tables'));
    }

    public function tableStore(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer|unique:tables,table_number|min:1',
        ], [
            'table_number.unique' => 'Nomor meja tersebut sudah digunakan.',
        ]);

        Table::create([
            'table_number' => $request->table_number,
            'status' => 'available',
            'qr_code_token' => uniqid('qr_') . Str::random(5),
        ]);

        return redirect()->back()->with('success', 'Meja baru berhasil ditambahkan!');
    }

    public function tableDestroy($id)
    {
        Table::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data meja berhasil dihapus!');
    }

    // ==================================
    // MODUL MANAJEMEN AKUN (PENGGUNA STAF)
    // ==================================
    public function userIndex()
    {
        // PERBAIKAN: Gunakan 'staff', hapus 'crew'
        $users = User::whereIn('role', ['admin', 'staff'])
            ->orderBy('role', 'asc')
            ->latest()
            ->get();

        return view('admin.users', compact('users'));
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,staff' // PERBAIKAN: Gunakan 'staff'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'Akun staf baru berhasil ditambahkan!');
    }

    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,staff' // PERBAIKAN: Gunakan 'staff'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $request->validate($rules);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Data akun staf berhasil diperbarui!');
    }

    public function userDestroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: Mencegah admin menghapus akunnya sendiri yang sedang aktif
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Aksi Ditolak: Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Akun staf berhasil dihapus permanen!');
    }
}
