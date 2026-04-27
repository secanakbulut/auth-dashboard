<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\NumberInsights;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userCount = User::count();

        $today = (int) date('Ymd');
        $insightSource = $user->id + (int) date('j');
        $insights = NumberInsights::for($insightSource);

        return view('dashboard', [
            'user' => $user,
            'userCount' => $userCount,
            'today' => $today,
            'insights' => $insights,
            'insightSource' => $insightSource,
        ]);
    }
}
