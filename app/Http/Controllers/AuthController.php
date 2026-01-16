<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);
        $login = $data['login'];
        $credentials = ['password' => $data['password']];
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $login;
        } else {
            $credentials['username'] = $login;
        }
        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['error' => 'Email/Username atau password salah.']);
        }
        $user = Auth::user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('landing');
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
    // Reset password sederhana berbasis email terdaftar
    public function forgotPassword(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ]);
        $user = \App\Models\User::where('email', $data['email'])->first();
        $user->update([
            'password' => bcrypt($data['password']),
            'remember_token' => Str::random(60),
        ]);
        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}
