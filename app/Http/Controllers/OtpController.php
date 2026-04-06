<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OtpController extends Controller
{
    // ✅ OTP FORM SHOW KARNE KE LIYE
    public function showForm()
    {
        return view('items.otp'); // resources/views/otp.blade.php
    }

    // ✅ OTP VERIFY KARNE KE LIYE
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:4'
        ]);

        if (
            session('login_otp') == $request->otp &&
            now()->lessThan(session('otp_expires_at'))
        ) {
            session([
                'otp_verified' => true,
                'login_otp' => null
            ]);

            return redirect()->route('items.index');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP']);
    }
}
