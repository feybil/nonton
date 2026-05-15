<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }
    public function login(Request $request){
        $credentials=$request->validate([
        'email'=>['required','email'],
        'password'=>['required'],
        ]);
        if(Auth::attempt($credentials)){
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
        }
        return back()->withErrors([
        'email'=>'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
    public function showRegister(){
         return view('auth.register');
    }
    public function register(Request $request){
        $request->validate([
        'name'=>'required|string|max:250',
        'email'=>'required|email|max:250|unique:users',
        'password'=>'required|min:8|confirmed'
        ]);
        User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
        'role'=>'user'
        ]);
        return redirect()->route('login')->with('success','Akun berhasil dibuat! Silakan masuk menggunakan email dan password Anda.');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}

