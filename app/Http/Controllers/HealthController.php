<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Throwable;

class HealthController extends Controller
{
    public function json()
    {
        $info = $this->collect();

        return response()->json([
            'status' => $info['db'] === 'ok' ? 'ok' : 'degraded',
            'version' => $info['version'],
            'db' => $info['db'],
            'time' => $info['time'],
        ]);
    }

    public function status()
    {
        return view('status', $this->collect());
    }

    private function collect(): array
    {
        return [
            'version' => $this->version(),
            'db' => $this->dbState(),
            'time' => now()->toIso8601String(),
        ];
    }

    private function version(): string
    {
        $path = base_path('composer.json');
        if (!is_file($path)) {
            return 'unknown';
        }

        $data = json_decode(file_get_contents($path), true);
        return $data['version'] ?? 'unknown';
    }

    private function dbState(): string
    {
        try {
            DB::connection()->getPdo();
            return 'ok';
        } catch (Throwable $e) {
            return 'down';
        }
    }
}
