<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Demo credentials check
        if (str_contains($email, 'admin')) {
            session(['user' => ['name' => 'Admin NusaFlight', 'email' => $email, 'role' => 'admin']]);
            return redirect()->route('admin.dashboard');
        }

        session(['user' => ['name' => 'Pengguna NusaFlight', 'email' => $email, 'role' => 'user']]);
        return redirect()->route('home');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('home');
    }
}