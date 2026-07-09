<?php

namespace App\Console\Commands;

use App\Models\autoclaveaProduction;
use App\Models\autoclavebProduction;
use App\Models\batchProduction;
use App\Models\blowingProduction;
use App\Models\downtimeProduction;
use App\Models\fillingProduction;
use App\Models\packagingProduction;
use App\Models\visualinspectProduction;
use Illuminate\Console\Command;

class productionFormDeleteBatchMode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'productionForm:deleteBatch {idBatch}';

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
        $idBatch = $this->argument('idBatch');

        // Hapus batch production
        $batch = batchProduction::findOrFail($idBatch);
        $batch->delete();

        // Daftar model yang terkait dengan batch yang akan dihapus
        $models = [
            fillingProduction::class,
            blowingProduction::class,
            autoclavebProduction::class,
            autoclaveaProduction::class,
            visualinspectProduction::class,
            packagingProduction::class,
        ];

        // Hapus semua model terkait
        foreach ($models as $model) {
            $instance = $model::where('batch', $idBatch)->first();
            if ($instance) {
                $instance->delete();
            }
        }

        // Hapus semua downtime production yang terkait
        downtimeProduction::where('batch', $idBatch)->each(function ($item) {
            $item->delete();
        });

        $this->info('Successfully deleted batch and related records.');
    }
}
