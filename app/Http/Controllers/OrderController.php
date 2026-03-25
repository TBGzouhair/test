<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Perbaiki impor Auth
use App\Models\Order;
use App\Models\Menu;
use App\Models\OrderItem;
use App\Models\Invoice;

class OrderController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $orders = Order::where('user_id', Auth::id())->get();
        return view('customer.orders.index', compact('orders'));
    }

    public function detail($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil order beserta catering dan items.menu
        $order = Order::with(['catering', 'items.menu'])->findOrFail($id);

        // Pastikan order hanya bisa diakses oleh pemiliknya
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat pesanan ini.');
        }

        // Kirim data ke view detail pesanan
        return view('customer.orders.detail', compact('order'));
    }


    public function addToCart(Request $request, $menu_id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk memesan.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $menu = Menu::findOrFail($menu_id);

        // Buat pesanan baru jika belum ada
        $order = Order::create([
            'user_id' => Auth::id(),
            'merchant_id' => $menu->merchant_id,
            'total_price' => $menu->price * $request->quantity,
            'status' => 'pending',
        ]);

        // Simpan menu yang dipesan ke dalam order_items
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => $request->quantity,
            'price' => $menu->price,
        ]);

        Invoice::create([
            'user_id' => Auth::id(),
            'merchant_id' => $menu->merchant_id,
            'order_id' => $order->id,  // Pastikan order_id ada di tabel invoices
            'total_amount' => $order->total_price,
            'status' => 'pending', // Invoice masih menunggu pembayaran
        ]);

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }



    public function merchantOrders()
    {
        $merchant = Auth::user()->merchant;

        if (!$merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda bukan merchant.');
        }

        $orders = $merchant->orders()->latest()->get();

        return view('merchant.orders.index', compact('orders'));
    }

    public function merchantOrderDetail($id)
    {
        $merchant = Auth::user()->merchant;

        if (!$merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda bukan merchant.');
        }

        // Ambil order beserta detail menu yang dipesan
        $order = Order::with(['user', 'items.menu'])
            ->where('merchant_id', $merchant->id)
            ->findOrFail($id);

        return view('merchant.orders.detail', compact('order'));
    }

    public function completeOrder($id)
    {
        $merchant = Auth::user()->merchant;
        $order = Order::where('merchant_id', $merchant->id)->findOrFail($id);

        if ($order->status !== 'pending') {
            return redirect()->route('merchant.orders.detail', $id)->with('error', 'Pesanan sudah diproses.');
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('merchant.orders.detail', $id)->with('success', 'Pesanan berhasil diselesaikan.');
    }

    public function cancelOrder($id)
    {
        $merchant = Auth::user()->merchant;
        $order = Order::where('merchant_id', $merchant->id)->findOrFail($id);

        if ($order->status !== 'pending') {
            return redirect()->route('merchant.orders.detail', $id)->with('error', 'Pesanan sudah diproses.');
        }

        $order->update(['status' => 'canceled']);

        return redirect()->route('merchant.orders.detail', $id)->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function destroy($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        // Pastikan hanya bisa menghapus jika statusnya "canceled" atau "completed"
        if (!in_array($order->status, ['canceled', 'completed'])) {
            return redirect()->route('customer.orders.index')->with('error', 'Pesanan belum bisa dihapus.');
        }

        // Hapus order dan item terkait
        $order->items()->delete();
        $order->delete();

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}