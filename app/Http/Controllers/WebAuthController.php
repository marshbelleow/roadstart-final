<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use App\Models\User;

class WebAuthController extends Controller
{
    // 🟢 REGISTER
    public function register(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->user_type = 2; // 🟢 Default to 'user' role
        $user->save();

        // 📨 Send verification email
        event(new Registered($user));

        // Auto login
        Auth::login($user);

        return redirect()->route('verification.notice');
    }

    // 🟢 LOGIN FORM
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 🟢 LOGIN LOGIC
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->with('error', 'Invalid email or password.');
        }

        // Check if verified
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Please verify your email before logging in.');
        }

        Auth::login($user);

        if ($user->user_type == 1) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.home');
        }
    }

    // 🟢 LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}