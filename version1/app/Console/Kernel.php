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
        // ==========================================
        // CREATE TODAY'S ATTENDANCE
        // ==========================================

        $schedule->call(function () {
            app(\App\Services\AttendanceService::class)
                ->createDailyAttendance();
        })
        ->name('create-daily-attendance')
        ->dailyAt('00:01')
        ->withoutOverlapping(2);


        // ==========================================
        // HIKVISION PUNCH SYNC
        // DEVICE 1 ONLY
        // ==========================================
$schedule->command('app:hikvision-punch-sync', ['2'])
    ->everyFiveMinutes() // CRITICAL: Run every 5 minutes instead of every 60 seconds
    ->withoutOverlapping(15) // Protects the process state window for up to 15 minutes
   ->onOneServer(); // Prevents duplication loops if you scale out your servers



   $schedule->command('app:hikvision-punch-sync', ['4'])
    ->everyFiveMinutes() // CRITICAL: Run every 5 minutes instead of every 60 seconds
    ->withoutOverlapping(15) // Protects the process state window for up to 15 minutes
   ->onOneServer(); // Prevents duplication loops if you scale out your servers

        // ==========================================
        // ATTENDANCE UPDATE
        // EVERY 2 HOURS STARTING AT 09:15
        // ==========================================

        $schedule->command('attendance:update-every-10-minutes')
            ->cron('15 9-23/2 * * *')
            ->withoutOverlapping(2);


        // ==========================================
        // FINALIZE YESTERDAY
        // ==========================================

        $schedule->command('attendance:finalize')
            ->dailyAt('00:10')
            ->withoutOverlapping(2);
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
