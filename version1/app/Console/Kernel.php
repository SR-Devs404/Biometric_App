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
     // Create today's attendance at 00:01
    $schedule->call(function () {
        app(\App\Services\AttendanceService::class)
            ->createDailyAttendance();
    })
    ->name('create-daily-attendance')
    ->dailyAt('00:01')
    ->withoutOverlapping();

    // Hikvision punch sync every 5 minutes
    $schedule->command('app:hikvision-punch-sync')
        ->everyFiveMinutes()
        ->withoutOverlapping();
        
        $schedule->command('attendance:update-every-10-minutes')
    ->everyTenMinutes()
    ->withoutOverlapping();

    // Finalize yesterday's attendance at 00:10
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
