<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Menjadwalkan perintah aplikasi.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Contoh: menjalankan command custom 'items:update-condition' setiap hari jam 00:00
        $schedule->command('items:update-condition')->dailyAt('00:00');

        // Tambahkan jadwal lain di sini jika perlu
        // Contoh:
        // $schedule->call(function () {
        //     // logic
        // })->hourly();
    }
      protected $routeMiddleware = [
    // bawaan Laravel
    'auth' => \App\Http\Middleware\Authenticate::class,
    'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,

    // Middleware custom role
    'role' => \App\Http\Middleware\CheckRole::class,
];

    /**
     * Mendaftarkan command yang tersedia untuk aplikasi ini.
     *
     * @return void
     */
    protected function commands()
    {
        // Load semua command yang ada di folder app/Console/Commands
        $this->load(__DIR__ . '/Commands');

        // Memuat routes/console.php untuk command closure-based
        require base_path('routes/console.php');
    }
}
