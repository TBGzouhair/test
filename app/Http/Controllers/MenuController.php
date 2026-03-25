<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Perbaiki impor Auth
use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $merchant = Auth::user()->merchant;
        if (!$merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda belum memiliki merchant.');
        }

        $menus = Menu::where('merchant_id', $merchant->id)->get();
        return view('merchant.menu.index', compact('menus'));
    }

    public function create()
    {
        if (!Auth::check() || !Auth::user()->merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda belum memiliki merchant.');
        }

        return view('merchant.menu.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda belum memiliki merchant.');
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        } else {
            $imagePath = null;
        }


        $menu = new Menu();
        $menu->merchant_id = Auth::user()->merchant->id;
        $menu->name = $request->name;
        $menu->description = $request->description;
        $menu->price = $request->price;
        $menu->image = $imagePath;
        $menu->save();

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $merchant = Auth::user()->merchant;

        if (!$merchant) {
            return redirect()->route('merchant.dashboard')->with('error', 'Anda bukan merchant.');
        }

        // Cari menu berdasarkan ID & merchant_id (supaya tidak bisa edit menu orang lain)
        $menu = Menu::where('merchant_id', $merchant->id)->findOrFail($id);

        return view('merchant.menu.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $menu = Menu::findOrFail($id);

        $imagePath = $menu->image;

        // Jika ada gambar baru, hapus gambar lama dan simpan yang baru
        if ($request->hasFile('image')) {
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }
            $imagePath = $request->file('image')->store('menus', 'public');
        }


        $menu->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }
}