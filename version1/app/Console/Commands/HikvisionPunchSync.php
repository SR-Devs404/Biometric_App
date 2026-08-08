<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Device;
use App\Services\PunchSyncService;

class HikvisionPunchSync extends Command
{
    /**
     * Command Name
     */
    
    protected $signature = 'app:hikvision-punch-sync';

    /**
     * Description
     */
    protected $description = 'Sync attendance punches from Hikvision devices';

    /**
     * Execute the command.
     */
    public function handle()
    {
        $this->info('======================================');
        $this->info('Hikvision Punch Sync Started');
        $this->info('======================================');

        $devices = Device::where('status', 25)->get();

        if ($devices->isEmpty()) {
            $this->warn('No active devices found.');
            return Command::SUCCESS;
        }

        $service = new PunchSyncService();

        foreach ($devices as $device) {

            $this->line("Syncing : {$device->device_name}");

            try {

                $result = $service->sync($device);

                $this->info(
                    "Inserted: {$result['inserted']} | Duplicate: {$result['duplicate']} | Failed: {$result['failed']}"
                );

            } catch (\Exception $e) {

                $this->error("Device Failed : {$device->device_name}");
                $this->error($e->getMessage());

            }
        }

        $this->info('======================================');
        $this->info('Punch Sync Completed');
        $this->info('======================================');

        return Command::SUCCESS;
    }
}