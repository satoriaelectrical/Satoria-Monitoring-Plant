<?php

namespace App\Http\Controllers;

use App\Models\CustomTableMachine;
use App\Models\fileManagerSaver;
use App\Models\lineTableList;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use ParagonIE\Sodium\Core\Util;
use function MongoDB\BSON\toJSON;
use function PHPSTORM_META\map;

class dataGatherSource extends Controller
{
    public function responseToStcJsonVILine2(Request $request)
    {
        $device = Utils::getTableName('line2', 'VisualInspect');
        $today6AM = Carbon::today()->addHours(6);

        if (Schema::hasTable($device)) {
            $model = new CustomTableMachine();
            $model->setTable($device);

            $dataAll = $model->where('created_at', '>=', $today6AM)->get();

            if ($dataAll->isEmpty()) {
                return response("No data available", 404);
            }

            $dataReset = $dataAll->where('reset', 1)->map(function ($item) {
                return Utils::funToArray($item['data'])['resetData'];
            });

            $dataLatest = Utils::funToArray($dataAll->sortByDesc('created_at')->first()->data);

            $summary = array_reduce($dataReset->toArray(), function ($carry, $item) {
                return [
                    'total' => $carry['total'] + $item->total,
                    'reject' => $carry['reject'] + $item->reject,
                    'bottlea' => $carry['bottlea'] + $item->bottlea,
                    'bottleb' => $carry['bottleb'] + $item->bottleb,
                    'bottle' => $carry['bottle'] + $item->bottle,
                ];
            }, ['total' => 0, 'reject' => 0, 'bottlea' => 0, 'bottleb' => 0, 'bottle' => 0]);

            $summary['total'] += $dataLatest['total'];
            $summary['reject'] += $dataLatest['reject'];
            $summary['bottlea'] += $dataLatest['bottlea'];
            $summary['bottleb'] += $dataLatest['bottleb'];
            $summary['bottle'] += $dataLatest['bottle'];

            return response()->json(array_merge($summary, ['reset' => $dataReset->toArray()]));
        }

        return response("No data available", 404);
    }

    function getCountData($table)
    {
        $mch = new CustomTableMachine();
        $mch->setTable($table);

        $status = (int) lineTableList::where('tableName',$table)->first()->status;

        $data = $mch->where('reset',0)->count();
        $reset = $mch->where('reset',1)->count();
        return ['count' => $data,'reset'=>$reset,'status'=>$status];
    }

    public function getDashboardData(Request $request)
    {
        $data = [
            'line2'=>[
                'visualinspek'=> $this->getCountData('line2_mchvisualinspect')
            ],
        ];
        return $data;
    }

    public function getFileManagerList()
{
    $data = fileManagerSaver::orderBy('created_at', 'desc')->get();
    return response()->json($data);
}


    public function responseToStcJsonACLine2(Request $request, $type)
    {
        $device = Utils::getTableName('line2', 'autoclave' . strtolower($type));
        $today6AM = Carbon::today()->addHours(6);

        if (Schema::hasTable($device)) {
            $model = new CustomTableMachine();
            $model->setTable($device);

            $dat = $model->where("reset", true)->where('created_at','>',$today6AM)->orderByDesc('created_at')->get();

            $data_count = ['total' => 0, 'fail' => 0, 'success' => 0];
            $running = $dat->map(function ($item) use (&$data_count) {
                $data = Utils::funToArray($item->data);
                $data_count['total']++;
                $data['status'] == 'success' ? $data_count['success']++ : $data_count['fail']++;
                $list['idName'] = $data['idName'];
                $list['start'] = $data['start'];
                $list['end'] = $data['end'];
                $list['status'] = $data['status'];
                $list['last_stage'] = $data['last_stage'];
                $list['alarm'] = $data['isAlarm'] ?? false;
                return $list;
            });
            return array_merge($data_count, ['running'=>$running]);
            }
    }
}
