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
        // Keep your standard daily calculations here
        $schedule->call(function () {
            app(\App\Services\AttendanceService::class)->createDailyAttendance();
        })
        ->name('create-daily-attendance')
        ->dailyAt('00:01')
        ->withoutOverlapping(2);

        $schedule->command('attendance:update-every-10-minutes')
            ->cron('15 9-23/2 * * *')
            ->withoutOverlapping(2);

        $schedule->command('attendance:finalize')
            ->dailyAt('00:10')
            ->withoutOverlapping(2);

         
            
              // ==========================================
        // HIKVISION PUNCH SYNC
        // STAGGERED WORKLOAD RUNNERS VIA SINGLE CRON
        // ==========================================

        // Device 2 (Port 8085): Runs every 10 minutes on the exact 10-minute mark (00, 10, 20, 30, 40, 50)
        $schedule->command('app:hikvision-punch-sync', ['2'])
            ->cron('*/10 * * * *') 
            ->withoutOverlapping(15) 
            ->onOneServer(); 

        // Device 4 (Port 8081): Runs every 10 minutes but shifted by 5 minutes (05, 15, 25, 35, 45, 55)
        // This guarantees both devices never hit your port-forwarded router at the same time
        $schedule->command('app:hikvision-punch-sync', ['4'])
            ->cron('5-55/10 * * * *')
            ->withoutOverlapping(15) 
            ->onOneServer();


    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
