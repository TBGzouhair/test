<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Merchant;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:customer,merchant'
        ]);

        // Simpan user dengan role yang dipilih
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role; // Simpan role dengan benar
        $user->save();

        // Jika user adalah merchant, buatkan data merchant
        if ($user->role === 'merchant') {
            Merchant::create([
                'user_id' => $user->id, // Pastikan ini benar
                'name' => $user->name,
                'address' => 'Alamat belum diisi',
                'description' => 'Deskripsi belum diisi'
            ]);
        }

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }



    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}