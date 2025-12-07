<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Flasher\Laravel\Facade\Flasher;

class LogoutController extends Controller
{
    public function logout()
    {
        $user = Auth::user();

        if ($user && $user->role === 'koordinator') {

            $user->update(['status' => 'inactive']);
            if ($user->koordinator) {
                $user->koordinator->update(['status' => 'inactive']);
            }
        } elseif ($user && $user->role === 'relawan') {
            $user->update(['status'=> 'inactive']);
            if ($user->relawan) {
                $user->relawan->update(['status' => 'inactive']);
            }
        }

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        Flasher::addSuccess("Logout berhasil!");

        return redirect()->route('login');
    }
}
