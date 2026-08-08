<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Fetch Hikvision punches every 5 minutes
    $schedule->command('app:hikvision-punch-sync')
        ->everyFiveMinutes()
        ->withoutOverlapping();

        // $schedule->command('inspire')->hourly();
       $schedule->command('attendance:finalize')
    ->dailyAt('00:10')
    ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
