<?php

namespace App\Console\Commands;

use App\Http\Controllers\Utils;
use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PLCStatusChecker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'PLC:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this for checking status are the value from keptserver has changed';

    public function visualinspeklineCheck(string $table) {
        $tb = new CustomTableMachine();
        $status = lineTableList::where('tableName',$table)->first();
        $tb->setTable($table);

        $rows = $tb->orderBy('created_at','desc')->take(60)->get();
        if($rows->count() < 60){
            $status->status = 0;
            $status->save();
            return;
        }

        $latestRow = Utils::funToArray($rows->first()->data);
        $previousRow = Utils::funToArray($rows->last()->data);

        if ($latestRow['bottle'] == $previousRow['bottle']){
            $status->status = 0;
            $status->save();
        } else {
            $status->status = 1;
            $status->save();
        }
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->visualinspeklineCheck('line2_MCHvisualinspect');
    }
}
