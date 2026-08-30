<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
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
            $message = "Active device not found: {$deviceId}";
            $this->error($message);

            // Cron runs have no console attached — without this, a missing/
            // inactive device fails silently with nothing to see afterward.
            Log::warning('Hikvision punch sync skipped', [
                'device_id' => $deviceId,
                'reason'    => 'device not found or not active (status != 25)',
            ]);

            return Command::FAILURE;
        }

        $this->line("Syncing : {$device->device_name}");
        $this->line("IP       : {$device->device_ip}");
        $this->line("Port     : {$device->port}");

        try {
            $startedAt = microtime(true);

            $service = new PunchSyncService();
            $result  = $service->sync($device);

            $durationMs = round((microtime(true) - $startedAt) * 1000);

            $this->info(
                "Inserted: {$result['inserted']} | " .
                "Duplicate: {$result['duplicate']} | " .
                "Failed: {$result['failed']}"
            );

            Log::info('Hikvision punch sync completed', [
                'device_id'   => $device->id,
                'device_name' => $device->device_name,
                'inserted'    => $result['inserted'],
                'duplicate'   => $result['duplicate'],
                'failed'      => $result['failed'],
                'duration_ms' => $durationMs,
            ]);

        } catch (\Throwable $e) {

            $this->error("Device Failed : {$device->device_name}");
            $this->error($e->getMessage());

            // This is the important one: withoutOverlapping() in the
            // scheduler will silently skip the NEXT run if this process
            // dies without releasing its lock cleanly. Logging the full
            // exception here is what actually lets you notice a device
            // has been failing for hours, since you won't see this
            // output live when it's triggered by cron.
            Log::error('Hikvision punch sync failed', [
                'device_id'   => $device->id,
                'device_name' => $device->device_name,
                'ip'          => $device->device_ip,
                'port'        => $device->port,
                'error'       => $e->getMessage(),
                'trace'       => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }

        $this->info('======================================');
        $this->info('Punch Sync Completed');
        $this->info('======================================');

        return Command::SUCCESS;
    }
}
