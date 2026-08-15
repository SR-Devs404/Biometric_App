<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Device;
use App\Services\PunchSyncService;

class HikvisionPunchSync extends Command
{
    protected $signature = 'app:hikvision-punch-sync {device_id}';

    protected $description = 'Sync attendance punches from one Hikvision device';

    public function handle()
    {
        /*
         * -------------------------------------------------------------
         * RUNTIME ENVIRONMENT OVERRIDES
         * -------------------------------------------------------------
         * 1. set_time_limit(0): Bypasses the 15-second Artisan thread cutoff.
         * 2. default_socket_timeout: Expands PHP network socket limits to 60s.
         */
        set_time_limit(0);
        @ini_set('default_socket_timeout', 60);

        $deviceId = $this->argument('device_id');

        $this->info('======================================');
        $this->info('Hikvision Punch Sync Started');
        $this->info('Device ID: ' . $deviceId);
        $this->info('======================================');

        $device = Device::where('id', $deviceId)
            ->where('status', 25)
            ->first();

        if (!$device) {
            $this->error("Active device not found: {$deviceId}");

            return Command::FAILURE;
        }

        $this->line("Syncing : {$device->device_name}");
        $this->line("IP       : {$device->device_ip}");
        $this->line("Port     : {$device->port}");

        try {

            $service = new PunchSyncService();

            $result = $service->sync($device);

            $this->info(
                "Inserted: {$result['inserted']} | " .
                "Duplicate: {$result['duplicate']} | " .
                "Failed: {$result['failed']}"
            );

        } catch (\Throwable $e) {

            $this->error("Device Failed : {$device->device_name}");
            $this->error($e->getMessage());

            return Command::FAILURE;
        }

        $this->info('======================================');
        $this->info('Punch Sync Completed');
        $this->info('======================================');

        return Command::SUCCESS;
    }
}
