<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('dira:deploy-check', function (): int {
    $publicStorageReady = app()->environment(['local', 'testing'])
        || is_link(public_path('storage'))
        || (is_dir(public_path('storage'))
            && file_exists(storage_path('app/public/.gitignore'))
            && file_exists(public_path('storage/.gitignore')));

    $checks = [
        'APP_KEY is configured' => filled(config('app.key')),
        'APP_DEBUG is disabled outside local' => app()->environment('local') || config('app.debug') === false,
        'Database connection works' => rescue(fn () => DB::connection()->getPdo() !== null, false, report: false),
        'Public storage link exists' => $publicStorageReady,
        'Vite manifest exists' => file_exists(public_path('build/manifest.json')),
    ];

    foreach ($checks as $label => $passed) {
        $this->line(($passed ? '<info>PASS</info>' : '<error>FAIL</error>').' '.$label);
    }

    return in_array(false, $checks, true) ? self::FAILURE : self::SUCCESS;
})->purpose('Validate DIRA production deployment prerequisites');
