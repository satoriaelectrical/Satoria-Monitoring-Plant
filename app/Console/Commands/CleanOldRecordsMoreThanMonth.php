<?php

namespace App\Console\Commands;

use App\Models\lineTableList;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanOldRecordsMoreThanMonth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Records:clean-monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this will clean a records with more than one month';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $oneMonthAgo = now()->subMonth()->subDay()->startOfDay()->addHours(6);

        $getTableList = lineTableList::all();
        foreach ($getTableList as $table){
            $dataToDelete = DB::table($table->tableName)->where('created_at', '<', $oneMonthAgo)->get();
            $dataCount = $dataToDelete->count();
            if ($dataCount > 0) {
                DB::table($table->tableName)->where('created_at', '<', $oneMonthAgo)->delete();
                Log::channel("runtimeClearRecords")->info("$dataCount data entries have been deleted from table: $table->tableName");
            } else {
                Log::channel("runtimeClearRecords")->info("No data entries found to delete from table: $table->tableName");
            }
        }
    }
}
