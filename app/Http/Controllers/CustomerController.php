<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Merchant; // Model katering favorit

class CustomerController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Jika belum ada fitur favorit, set default sebagai array kosong
        $favoriteCaterings = $user->favoriteCaterings ?? collect();

        return view('customer.dashboard', compact('user', 'favoriteCaterings'));
    }
}