<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail; // ✅ OTP mail

class AuthController extends Controller
{
    // Show Signup Form
    public function showSignup()
    {
        return view('items.signup');
    }

    // Store Signup
    public function storeSignup(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'user';
        $user->save();

        return redirect()->route('items.login.show')
            ->with('success', 'Signup successful! Please login now.');
    }

    // Show Login Form
    public function showLogin()
    {
        return view('items.login');
    }

    // 🔐 Store Login (OTP ADDED HERE)
    public function storeLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // ❌ inactive account check
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Your account is inactive. Contact admin.');
            }

            // ✅ session regenerate
            $request->session()->regenerate();

            // ================= OTP PART START =================
            $otp = rand(1000, 9999);

            session([
                'login_otp' => $otp,
                'otp_expires_at' => now()->addMinutes(5),
                'otp_verified' => false
            ]);

            Mail::raw(
                "Your 4 digit login verification code is: $otp",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Login Verification Code');
                }
            );
            // ================= OTP PART END ===================

            // 🔁 redirect to OTP page instead of items
            return redirect()->route('otp.form');
        }

        // ❌ Invalid login
        return back()->with('error', 'Invalid email or password! Please try again.');
    }

    // Logout Function
    public function logout()
    {
        Auth::logout();
        session()->flush(); // ✅ OTP bhi clear ho jaye
        return redirect()->route('items.login')
            ->with('success', 'Logged out successfully!');
    }
}
