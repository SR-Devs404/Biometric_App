<?php

namespace App\Console\Commands;

use App\Services\AttendanceService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CreateDailyAttendance extends Command
{
    protected $signature = 'attendance:create-daily {date? : Optional date (Y-m-d), defaults to today}';

    protected $description = 'Create daily attendance records for all active employees';

    public function handle(AttendanceService $attendanceService)
    {
        $date = $this->argument('date');

        $this->info('Starting daily attendance creation' . ($date ? " for $date" : ''));

        try {
            $attendanceService->createDailyAttendance($date);
            $this->info('Daily attendance creation finished successfully.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            Log::error('CREATE DAILY ATTENDANCE FAILED', [
                'date' => $date,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->error('Failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}