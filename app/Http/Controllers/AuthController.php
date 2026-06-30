<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Data dummy user
    private $users = [
        [
            'nama'     => 'Admin Bengkel',
            'email'    => 'admin@mitrajaya.com',
            'password' => 'admin123',
            'role'     => 'admin',
            'avatar'   => 'AD',
        ],
        [
            'nama'     => 'Budi Mekanik',
            'email'    => 'mekanik@mitrajaya.com',
            'password' => 'mekanik123',
            'role'     => 'mekanik',
            'avatar'   => 'BM',
        ],
        [
            'nama'     => 'Siti Kasir',
            'email'    => 'kasir@mitrajaya.com',
            'password' => 'kasir123',
            'role'     => 'kasir',
            'avatar'   => 'SK',
        ],
        [
            'nama'     => 'Pelanggan Setia',
            'email'    => 'pelanggan@mitrajaya.com',
            'password' => 'pelanggan123',
            'role'     => 'pelanggan',
            'avatar'   => 'PS',
        ],
    ];

    public function login()
    {
        if (session('user')) {
            return $this->redirectByRole(session('user')['role']);
        }
        return view('auth.login');
    }

    public function doLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        foreach ($this->users as $user) {
            if ($user['email'] === $request->email && $user['password'] === $request->password) {
                session(['user' => $user]);
                return $this->redirectByRole($user['role']);
            }
        }

        return back()->with('error', 'Email atau password salah.')->withInput();
    }

    public function logout()
    {
        session()->forget('user');
        return redirect()->route('landing');
    }

    private function redirectByRole($role)
    {
        return match ($role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'mekanik'   => redirect()->route('mekanik.dashboard'),
            'kasir'     => redirect()->route('kasir.dashboard'),
            'pelanggan' => redirect()->route('pelanggan.dashboard'),
            default     => redirect()->route('landing'),
        };
    }
}