<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->filled('remember');
        if (Auth::attempt($request->only('email', 'password'), $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/galleryShow');
        } else {
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }

    }

    public function register(Request $request)
    {
        $request->validate([
            'NamaLengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'alamat' => ['required', 'string'],
        ]);

        $user = User::create([
            'NamaLengkap' => $request->NamaLengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'username' => $request->username,
            'alamat' => $request->alamat,
            'role' => 'user',
        ]);

        Auth::login($user);

        return redirect()->intended('/galleryShow');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
