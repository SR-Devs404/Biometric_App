<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AttendanceService;
use Carbon\Carbon;

class UpdateAttendanceEvery10Minutes extends Command
{
    protected $signature = 'attendance:update-every-10-minutes';

    protected $description = 'Recalculate today attendance every 10 minutes';

    public function handle(AttendanceService $attendanceService)
    {
        $date = Carbon::today()->toDateString();

        $attendanceService->updateAllTodayAttendance($date);

        $this->info('Attendance updated: '.$date);

        return Command::SUCCESS;
    }
}