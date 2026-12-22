<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View { return view('auth.register'); }
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate(['name'=>['required','string','max:120'],'email'=>['required','email','max:160','unique:users,email'],'password'=>['required','string','min:8','confirmed']]);
        $user = User::create(['name'=>$data['name'],'username'=>User::generateUsername($data['name'], $data['email']),'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
        $user->sendEmailVerificationNotification();
        Auth::login($user);
        return redirect()->route('verification.notice')->with('status','Akun founder berhasil dibuat. Cek email untuk verifikasi, lalu lengkapi onboarding produk pertama.');
    }
    public function showLogin(): View { return view('auth.login'); }
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email'=>['required','email'],'password'=>['required','string']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) return back()->withErrors(['email'=>'Email atau password tidak cocok.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect()->intended(Auth::user()->products()->exists() ? route('dashboard') : route('onboarding'));
    }
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('home')->with('status','Berhasil keluar.');
    }
}
