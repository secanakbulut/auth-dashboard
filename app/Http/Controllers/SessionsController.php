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
}
