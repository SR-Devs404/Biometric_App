<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DailyAttendanceFinalize extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
   protected $signature = 'attendance:finalize {date?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
            public function handle()
            {
                $service = app(\App\Services\AttendanceService::class);

                $date = now()->subDay()->toDateString();

                $service->finalizeAttendance($date);

                $this->info("Attendance finalized for {$date}");

                return self::SUCCESS;
                
            }
}
