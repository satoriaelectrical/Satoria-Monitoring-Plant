<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\api\AHULine2;
use App\Events\visualInspectL2BC;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Utils;
use App\Jobs\pusherPerdayVisPekLineChart;
use App\Models\CustomTableMachine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Psr\SimpleCache\InvalidArgumentException;

class receiver extends Controller
{
    public AutoClaveReceiverL2 $ATVL2_CLASS;
    public AHULine2 $AHUL2_CLASS;

    public function __construct()
    {
        $this->ATVL2_CLASS = new AutoClaveReceiverL2();
        $this->AHUL2_CLASS = new AHULine2();
    }

    /**
     * @throws InvalidArgumentException
     */
    public function apiReceiver(Request $request, $line, $device)
    {
        $device = Utils::getTableName($line, $device);
        $data = [];
        $dataSensor = $request['values'];
        $dataOutput = Utils::transformArray($dataSensor, $line);
        foreach ($dataOutput as $table) {
            if (Schema::hasTable($table['tableName'])) {
                if ($line === 'line2') {
                    if (in_array($table['device'], ['autoclavea', 'autoclaveb'])) {
                        $this->ATVL2_CLASS->autoclave($table, $table['device']);
                    }

                    if ( $table['device'] === 'VisualInspect') {
                        $this->visualinspectline2($table, $device);
                    }

                    if(in_array($table["device"],['ahu102','ahu103'])) {
                        $this->AHUL2_CLASS->ahu($request,$device,$table);
                    }
                }
            } else {
                return response("error: the table for $device doesn't exist", 404);
            }
        }
    }


    /**
     * Performs a visual inspection on line 2 of the specified machine.
     *
     * @param  mixed  $table  The table data containing information about the machine and inspection.
     * @param  mixed  $device  The device identifier.
     * @return void
     */
    private function visualinspectline2(mixed $table, mixed $device)
    {
        $model = new CustomTableMachine;
        $model->setTable($table['tableName']);
        $model->device = $table['device'];

        if ($table['reset']) {
            $model->reset = $table['reset'];
            if ($table['reset'] == 1) {
                $lastData = (array) Utils::funToArray($model->latest()->where('reset', false)->first()->data);
                $table['resetData'] = [
                    'date' => Carbon::now()->format('d/m/y H:i'),
                    'total' => $lastData['total'],
                    'reject' => $lastData['reject'],
                    'bottle' => $lastData['bottle'],
                    'bottlea' => $lastData['bottlea'],
                    'bottleb' => $lastData['bottleb'],
                ];
            }
        }
        $model->data = Utils::arrayToFun($table);

        event(new visualInspectL2BC($table, 'visual-inspect-l2'));

        $latestModel = $model->where('device', 'VisualInspect')->latest()->first();

        if ($latestModel) {
            $timeDiffInMinutes = Carbon::parse($latestModel->created_at)->diffInSeconds(Carbon::now());
            if ($table['reset'] == false && ($latestModel->reset == 0 || $latestModel->reset == 1) && $timeDiffInMinutes >= 180) {
                $model->save();
            }

            if ($table['reset'] == 1 && $latestModel->reset == 0) {
                $model->save();
                Artisan::call("bot:infoReset {$model->id} {$device}");
            }

            // New condition to save data if current time is between 5:59:00 - 5:59:40
            $currentTime = Carbon::now();
            if ($currentTime->format('H:i:s') >= '5:59:00' && $currentTime->format('H:i:s') <= '5:59:28') {
                $model->save();
            }

        } else {
            $model->save();
        }
        pusherPerdayVisPekLineChart::dispatchSync();
    }
}
