<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // tokens are good for one hour
    private const TOKEN_TTL_MINUTES = 60;

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendLink(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower($data['email']);
        $user = User::where('email', $email)->first();

        // we always show the same message so we don't leak which addresses exist
        $genericStatus = 'if that email is on file, a reset link is on its way.';

        if (!$user) {
            return back()->with('status', $genericStatus);
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'email' => $email,
                'token' => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token]) . '?email=' . urlencode($email);

        Mail::to($email)->send(new PasswordResetMail($resetUrl, self::TOKEN_TTL_MINUTES));

        return back()->with('status', $genericStatus);
    }

    public function showReset(string $token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        // wired up in a follow-up commit
        return redirect()->route('login');
    }
}
