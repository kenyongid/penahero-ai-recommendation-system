<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // START Sesi admin
    public function showLogin(Request $request)
    {
        if ($request->user()?->is_admin && hash_equals(
            hash('sha256', $request->user()->getAuthPassword()),
            (string) $request->session()->get('admin_password_fingerprint'),
        )) {
            return redirect()->route('admin.dashboard');
        }
        return response()->view('admin.login')->header('Cache-Control', 'private, no-store');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:254',
            'password' => 'required|string|max:128',
            'remember' => 'sometimes|boolean',
        ]);

        unset($credentials['remember']);
        if (Auth::attempt([...$credentials, 'is_admin' => true])) {
            $request->session()->regenerate(true);
            session([
                'admin_password_fingerprint' => hash('sha256', $request->user()->getAuthPassword()),
                'admin_remember' => $request->boolean('remember'),
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali!');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->withInput($request->only('email', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['admin_logged_in', 'admin_email', 'admin_password_fingerprint', 'admin_remember']);
        $request->session()->regenerate(true);
        return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
    }
    // END Sesi admin
}
