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
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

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
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $email = strtolower($data['email']);

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (!$row || !Hash::check($data['token'], $row->token)) {
            throw ValidationException::withMessages([
                'email' => 'that reset link is not valid.',
            ]);
        }

        // 60 minute window. anything older we treat as expired.
        if (Carbon::parse($row->created_at)->addMinutes(self::TOKEN_TTL_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            throw ValidationException::withMessages([
                'email' => 'that reset link has expired. ask for a new one.',
            ]);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'that reset link is not valid.',
            ]);
        }

        $user->password = Hash::make($data['password']);
        $user->setRememberToken(Str::random(60));
        $user->save();

        // burn the token so the same link can't be used twice
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        return redirect()->route('login')->with('status', 'password updated. log in with the new one.');
    }
}
