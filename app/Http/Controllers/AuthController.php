<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($data)) return back()->withErrors(['email' => 'Email atau kata sandi belum sesuai. Coba periksa kembali.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect($request->user()->role === 'supervisor' ? '/supervisor' : '/beranda');
    }
    public function logout(Request $request)
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect('/login');
    }
}
