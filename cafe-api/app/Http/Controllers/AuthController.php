<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewMember;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Why: pisahkan tampilan dan logika
    public function showLogin()
    {
        return view('login');
    }

    // LOGIN: cek via Auth::attempt pakai username atau email; fallback akun statis
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required','string'], // bisa username atau email
            'password' => ['required','string'],
        ]);

        $remember = (bool) $request->boolean('remember');
        $loginByEmail = filter_var($validated['username'], FILTER_VALIDATE_EMAIL);
        $credentials = [
            $loginByEmail ? 'email' : 'username' => $validated['username'],
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('user.dashboard'));
        }

        // Fallback kompatibilitas: akun statis 'user' & 'admin' tapi tetap login ke Auth
        $static = [
            'user'  => ['name' => 'Member User',  'email' => 'user@example.test',  'role' => 'user'],
            'admin' => ['name' => 'Admin',        'email' => 'admin@example.test', 'role' => 'admin'],
        ];
        if (
            isset($static[$validated['username']]) &&
            $validated['password'] === $validated['username'] // user/user, admin/admin
        ) {
            $preset = $static[$validated['username']];

            // Cari atau buat akun dummy agar Auth::login bisa dipakai
            $member = NewMember::firstOrCreate(
                ['username' => $validated['username']],
                [
                    'name'     => $preset['name'],
                    'email'    => $preset['email'],
                    'password' => Hash::make($validated['password']),
                ]
            );

            Auth::login($member, $remember);
            $request->session()->regenerate();

            return redirect()->route($validated['username'] === 'admin' ? 'admin.dashboard' : 'user.dashboard');
        }

        return back()
            ->withErrors(['error' => 'Username/email atau password salah'])
            ->withInput($request->only('username'));
    }

    public function showRegister()
    {
        return view('register');
    }

    // REGISTER: simpan lalu login
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'username' => ['required','string','max:255','unique:new_members,username'],
            'email'    => ['required','email','max:255','unique:new_members,email'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $member = new NewMember();
        $member->name     = $data['name'];
        $member->username = $data['username'];
        $member->email    = $data['email'];
        $member->password = Hash::make($data['password']);
        $member->save();

        Auth::login($member);
        $request->session()->regenerate();

        return redirect()->intended(route('user.dashboard'));
    }

    // LOGOUT aman
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
