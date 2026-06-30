<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;    
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    // REGISTER PAGE
    public function register()
    {
        return view('register');
    }

    // REGISTER PROCESS
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'masyarakat'
        ]);

        return redirect('/login')->with('success', 'Register berhasil');
    }

    // LOGIN PROCESS
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // CEK ROLE
            if (Auth::user()->role == 'admin') {
                return redirect('/admin');
            }

            if (Auth::user()->role == 'petugas') {
                return redirect('/admin');
            }

            if (Auth::user()->role == 'masyarakat') {
                return redirect('/dashboard');
            }
        }

        return back()->with('error', 'Email atau password salah');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
