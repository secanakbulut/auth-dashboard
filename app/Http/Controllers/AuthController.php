<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\User;
use App\Support\MathCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = 'login:' . strtolower($data['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => "Too many tries. Wait $seconds seconds.",
            ]);
        }

        if (!Auth::attempt($data, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);

            LoginLog::create([
                'user_id' => null,
                'email' => strtolower($data['email']),
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'succeeded' => false,
            ]);

            throw ValidationException::withMessages([
                'email' => 'Email or password is wrong.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        LoginLog::create([
            'user_id' => Auth::id(),
            'email' => strtolower($data['email']),
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'succeeded' => true,
        ]);

        return redirect()->intended('/dashboard');
    }

    public function showRegister()
    {
        $captcha = MathCaptcha::generate();
        return view('auth.register', compact('captcha'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'captcha_token' => ['required', 'string'],
            'captcha_answer' => ['required', 'string'],
        ]);

        if (!MathCaptcha::check($data['captcha_token'], $data['captcha_answer'])) {
            throw ValidationException::withMessages([
                'captcha_answer' => 'That math is off. Try again.',
            ]);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
        ]);

        $user->sendEmailVerificationNotification();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
