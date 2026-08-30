<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use App\Models\Device;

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
        // HIKVISION PUNCH SYNC — DYNAMIC PER DEVICE
        // ==========================================
        $this->scheduleHikvisionPunchSyncs($schedule);
    }

    /**
     * Pulls every active device from the database and schedules its own
     * punch-sync run, automatically spread out across a 10-minute cycle so
     * no two devices behind the same port-forwarded router are ever hit
     * at the same moment. Adding a new device row is enough — no code
     * change or deploy needed.
     */
    protected function scheduleHikvisionPunchSyncs(Schedule $schedule): void
    {
        // Guard for early boot (e.g. running `artisan migrate` before the
        // devices table exists yet) — never let this break the whole schedule.
        if (!Schema::hasTable('devices')) {
            return;
        }

        try {
            $devices = Device::query()
                ->where('status', 25) // 25 = active/connected, matches your Device model convention
                ->orderBy('id')
                ->get(['id', 'device_name']);
        } catch (\Throwable $e) {
            Log::error('Could not load devices for Hikvision schedule', [
                'error' => $e->getMessage(),
            ]);
            return;
        }

        $deviceCount = $devices->count();

        if ($deviceCount === 0) {
            return;
        }

        // Spread devices evenly across a 10-minute cycle. With 2 devices
        // that's a 5-minute gap (matches your original 0/5 split); with 4
        // devices it becomes a ~2-minute gap; with 10+ devices it falls
        // back to a minimum 1-minute gap between each (cycle repeats, so
        // some devices may share a slot if you exceed 10 — see note below).
        $gapMinutes = max(1, intdiv(10, $deviceCount));

        foreach ($devices as $index => $device) {
            $offset = ($index * $gapMinutes) % 10;

            // Build the list of minutes-past-the-hour this device runs on,
            // e.g. offset=0 -> "0,10,20,30,40,50", offset=5 -> "5,15,25,35,45,55"
            $minutes = collect(range(0, 50, 10))
                ->map(fn ($m) => ($m + $offset) % 60)
                ->sort()
                ->implode(',');

            $schedule->command('app:hikvision-punch-sync', [$device->id])
                ->cron("{$minutes} * * * *")
                ->withoutOverlapping(15)
                ->onOneServer()
                ->name("hikvision-punch-sync-device-{$device->id}");
        }
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
