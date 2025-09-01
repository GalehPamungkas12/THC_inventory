<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Maintenance;
use App\Models\Item;
use Carbon\Carbon;

class UpdateItemCondition extends Command
{
    protected $signature = 'items:update-condition';

    protected $description = 'Update kondisi barang berdasarkan status maintenance dan tanggal end_date';

    public function handle()
    {
        $today = Carbon::today();

        // Ambil semua maintenance yang sudah ada end_date dan sudah lewat dari hari ini
        $maintenances = Maintenance::whereNotNull('end_date')
                            ->where('end_date', '<', $today)
                            ->get();

        // Reset kondisi barang yang maintenancenya sudah lewat end_date jadi 'baik'
        foreach ($maintenances as $maintenance) {
            Item::where('id', $maintenance->item_id)
                ->update(['kondisi' => 'baik']);
        }

        $this->info('Kondisi barang berhasil diperbarui.');
    }
}
