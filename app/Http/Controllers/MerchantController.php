<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Merchant;
use App\Models\Invoice;

class MerchantController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $merchant = Merchant::where('user_id', Auth::id())->first();
        if (!$merchant) {
            return redirect()->route('home.index')->with('error', 'Anda belum memiliki merchant.');
        }

        // Ambil jumlah menu yang dimiliki oleh merchant
        $menuCount = $merchant->menus()->count();
        $ordersCount = $merchant->orders()->count();
        $pendingInvoices = $merchant->invoices()->where('status', 'pending')->count();


        $revenue = Invoice::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        return view('merchant.dashboard', compact('merchant', 'menuCount', 'ordersCount', 'revenue'));
    }


    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $merchant = Merchant::where('user_id', Auth::id())->first();

        if (!$merchant) {
            return redirect()->route('merchant.profile')->with('error', 'Merchant tidak ditemukan.');
        }

        $merchant->update([
            'name' => $request->name,
            'address' => $request->address,
            'description' => $request->description,
        ]);

        return redirect()->route('merchant.dashboard')->with('success', 'Profil berhasil diperbarui.');
    }



    public function editProfile()
    {
        $merchant = Merchant::where('user_id', Auth::id())->first();

        if (!$merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Merchant tidak ditemukan.');
        }

        return view('merchant.profile', compact('merchant'));
    }
}