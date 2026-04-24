<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\User;
use App\Support\NumberInsights;
use App\Support\UserAgentLabel;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userCount = User::count();

        $today = (int) date('Ymd');
        $insightSource = $user->id + (int) date('j');
        $insights = NumberInsights::for($insightSource);

        $recentLogins = LoginLog::where('user_id', $user->id)
            ->where('succeeded', true)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(function ($log) {
                return [
                    'when' => $log->created_at,
                    'ip' => $log->ip ?: 'unknown',
                    'agent' => UserAgentLabel::short($log->user_agent),
                ];
            });

        return view('dashboard', [
            'user' => $user,
            'userCount' => $userCount,
            'today' => $today,
            'insights' => $insights,
            'insightSource' => $insightSource,
            'recentLogins' => $recentLogins,
        ]);
    }
}
