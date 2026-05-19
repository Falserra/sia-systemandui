<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ── Register ───────────────────────────────────────────────────────────────

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:100'],
            'school_id' => ['nullable','regex:/^[A-Za-z0-9\-]{3,30}$/'],
            'phone' => ['nullable','string','max:30'],
            'email' => ['required','email','max:255','unique:users,email'],

            'password' => [
                'required',
                Password::min(8)->mixedCase()->numbers(),
                'confirmed'
            ],

        ],[
            'email.unique' => 'This email address is already registered.',
            'password.confirmed' => 'Passwords do not match.',
            'school_id.regex' => 'School ID must be 3–30 alphanumeric characters.',
        ]);

        // Get student role (id=1 by convention)
        $studentRole = Role::where('name', 'student')->first();

        User::create([
            'role_id'    => $studentRole?->id ?? 1,
            'first_name' => trim($validated['first_name']),
            'last_name'  => trim($validated['last_name']),
            'school_id'  => $validated['school_id'] ?? null,
            'phone'      => $validated['phone'] ?? null,
            'email'      => strtolower(trim($validated['email'])),
            'password_hash' => Hash::make($validated['password']),
            'is_active'  => true,
        ]);

        return redirect()->route('login')
            ->with('flash', ['type' => 'success', 'message' => 'Account created! You can now log in.']);
    }

    // ── Login ──────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = [
            'email'     => strtolower(trim($validated['email'])),
            'password'  => $validated['password'],
            'is_active' => true,
        ];

        if (!Auth::attempt($credentials)) {
            return back()
                ->withInput(['email' => $validated['email']])
                ->withErrors(['general' => 'Invalid email or password.']);
        }

        $request->session()->regenerate();

        // Update last login timestamp
        auth()->user()->update(['last_login_at' => now()]);

        // Role-based redirect
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('dashboard'));
    }

    // ── Logout ─────────────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('flash', ['type' => 'info', 'message' => 'You have been logged out.']);
    }
}