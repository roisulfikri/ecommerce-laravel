<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email:dns',
        'password' => 'required|min:8|max:15',
    ]);

    if ($validator->fails()) {
        Alert::error('Error', 'Pastikan email dan password terisi dengan benar!');
        return redirect()->back();
    }

    // Coba login sebagai admin
    if (Auth::guard('admin')->attempt([
        'email' => $request->email,
        'password' => $request->password,
    ])) {
        toast('Selamat datang admin!', 'success');
        return redirect()->route('admin.dashboard');
    }

    // Coba login sebagai user biasa
    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password,
    ])) {
        toast('Selamat datang!', 'success');
        return redirect()->route('user.index');
    }

    // Jika login gagal
    Alert::error('Login Gagal!', 'Email atau password tidak valid!');
    return redirect()->back();
}

public function admin_logout()
{
    Auth::guard('admin')->logout();
    toast('Berhasil logout!', 'success');
    return redirect('/');
}

public function user_logout()
{
    Auth::logout();
    toast('Berhasil logout!', 'success');
    return redirect('/');
}

public function register()
{
    return view('register');
}

public function post_register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'email' => 'required|email:dns',
        'password' => 'required|min:8|max:15',
    ]);

    if ($validator->fails()) {
        Alert::error('Gagal!', 'Pastikan semua data terisi dengan benar!');
        return redirect()->back();
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'point' => 10000,
    ]);

    if ($user) {
        Alert::success('Berhasil!', 'Akun baru berhasil dibuat, silakan login!');
        return redirect('/');
    } else {
        Alert::error('Gagal!', 'Akun gagal dibuat, silakan coba lagi!');
        return redirect()->back();
    }
}

}
