<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionsController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $currentId = $request->session()->getId();

        $rows = DB::table('sessions')
            ->where('user_id', $userId)
            ->orderByDesc('last_activity')
            ->get();

        return view('sessions.index', [
            'sessions' => $rows,
            'currentId' => $currentId,
        ]);
    }

    public function revoke(Request $request, string $id)
    {
        $userId = $request->user()->id;
        $currentId = $request->session()->getId();

        if ($id === $currentId) {
            return back()->with('status', 'that is this device. log out instead.');
        }

        DB::table('sessions')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->delete();

        return back()->with('status', 'session signed out.');
    }
}
