<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Display login page.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Display register page.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'no_hp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['no_hp' => $credentials['no_hp'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            $user = Auth::user();

            return redirect($user->isAdmin() ? '/admin/dashboard' : '/dashboard');
        }

        return back()->withErrors([
            'no_hp' => 'Nomor HP atau password salah.',
        ])->onlyInput('no_hp');
    }

    /**
     * Handle register request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'unique:users,no_hp'],
            'alamat' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'role' => 'klien',
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Pendaftaran berhasil!');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil!');
    }
}
