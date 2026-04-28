<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'email' => [
                'required', 'email', 'max:120',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->name = $data['name'];
        $user->email = strtolower($data['email']);
        $user->save();

        return redirect('/profile')->with('status', 'profile saved.');
    }

    public function password(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'that current password is wrong.',
            ]);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect('/profile')->with('status', 'password changed.');
    }
}
