<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    private function resolveView(array $candidates)
    {
        foreach ($candidates as$viewName) {
            if (view()->exists($viewName)) {
                return view($viewName);
            }
        }
        return view($candidates[0]);
    }

    public function showLogin()
    {
        return $this->resolveView([
            'auth.login.login',
            'auth.login',
            'login',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($request->input('username'));
        $password =$request->input('password');

        $query = User::query();
        if (Schema::hasColumn('users', 'username') && Schema::hasColumn('users', 'email')) {
            $query->where(function ($q) use ($loginValue) {$q->where('username', $loginValue)->orWhere('email',$loginValue);
            });
        } elseif (Schema::hasColumn('users', 'username')) {
            $query->where('username',$loginValue);
        } elseif (Schema::hasColumn('users', 'email')) {
            $query->where('email',$loginValue);
        } else {
            $query->where('name',$loginValue);
        }

        $user =$query->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'Akun tidak ditemukan.',
            ])->onlyInput('username');
        }

        $storedPassword = (string) ($user->password ?? '');
        $valid = false;

        if (Hash::check($password, $storedPassword)) {$valid = true;
        } elseif ($storedPassword !== '' && $password ===$storedPassword) {
            $user->password = Hash::make($password);
            $user->save();$valid = true;
        }

        if (!$valid) {
            return back()->withErrors([
                'username' => 'Username/Email atau password salah.',
            ])->onlyInput('username');
        }

        Auth::login($user);$request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showRegister()
    {
        return $this->resolveView([
            'auth.login.register',
            'auth.register',
            'register',
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', 'unique:users,username'],
            'password' => ['required', 'string', 'min:4', 'confirmed'],
        ]);

        $payload = [
            'name' => $request->input('name'),
            'username' => trim($request->input('username')),
            'password' => Hash::make($request->input('password')),
        ];

        if (Schema::hasColumn('users', 'no_hp')) {
            $payload['no_hp'] =$request->input('no_hp') ?: '-';
        }
        if (Schema::hasColumn('users', 'role')) {
            $payload['role'] = 'guru';
        }
        if (Schema::hasColumn('users', 'email') && !isset($payload['email'])) {
            $cleanUser = preg_replace('/[^a-zA-Z0-9._-]/', '', strtolower($payload['username'])) ?: 'user';
            $payload['email'] =$cleanUser . '@sikas.local';
        }

        $user = User::create($payload);

        Auth::login($user);$request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect('/login');
    }
}