<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Flasher\Laravel\Facade\Flasher;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'koordinator') {
                $user->update(['status' => 'active']);
                if ($user->koordinator) {
                    $user->koordinator->update(['status' => 'active']);
                }
            } elseif ($user->role === 'relawan') {
                $user->update(['status' => 'active']);
                if ($user->relawan) {
                    $user->relawan->update(['status' => 'active']);
                }
            }

            Flasher::addSuccess("Login berhasil!");

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput();
    }
}
