<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merchant;

class HomeController extends Controller
{
    public function index()
    {
        $caterings = Merchant::latest()->paginate(6);

        return view('home.index', compact('caterings'));
    }

    public function about()
    {
        return view('home.about');
    }

    public function catering()
    {
        $caterings = Merchant::paginate(6); // Ambil data merchant (katering)
        return view('customer.catering.index', compact('caterings'));
    }

    public function cateringDetail($id)
    {
        $catering = Merchant::findOrFail($id);
        return view('customer.catering.detail', compact('catering'));
    }
}