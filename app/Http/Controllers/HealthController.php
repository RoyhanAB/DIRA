<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'app' => true,
            'database' => $this->databaseIsAvailable(),
            'storage_link' => $this->publicStorageIsLinked(),
            'vite_manifest' => file_exists(public_path('build/manifest.json')) || app()->environment(['local', 'testing']),
        ];

        $healthy = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'checks' => $checks,
            'timestamp' => now()->toISOString(),
        ], $healthy ? 200 : 503);
    }

    private function databaseIsAvailable(): bool
    {
        try {
            DB::connection()->getPdo();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    private function publicStorageIsLinked(): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        if (app()->environment('local')) {
            return true;
        }

        return is_link(public_path('storage'))
            || (is_dir(public_path('storage'))
                && file_exists(storage_path('app/public/.gitignore'))
                && file_exists(public_path('storage/.gitignore')));
    }
}
