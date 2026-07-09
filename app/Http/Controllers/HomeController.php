<?php

namespace App\Http\Controllers;

use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use App\Models\User;
use Carbon\Carbon;
use Hamcrest\Util;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Mockery\Mock;

class HomeController extends Controller
{
    public function template(Request $request){
        $mc = new CustomTableMachine();
        $mc->setTable($request->tableName);
        $resultRow = $mc->findOrFail($request->dataIdName)->data;
        $rowToGetSetData = json_decode($resultRow, true)['idName'];
        $getAllData = $mc->where('data', 'like', '%' . $rowToGetSetData . '%');
        $rowEnd = $getAllData->get()->last();
        $row = [];
        $chart = [];
        $getAllData->get()->map(function ($item) use (&$row,&$chart) {
            $data = json_decode($item->data, true);
            if ($data['proccess-s'] == 1) {
                $row['sps']['t1'][] = $data['temp-t1'] / 10 ;
                $row['sps']['t2'][] = $data['temp-t2'] / 10 ;
                $row['sps']['t3'][] = $data['temp-t3'] / 10 ;
                $row['sps']['t4'][] = $data['temp-t4'] / 10 ;
                $row['sps']['t5'][] = $data['temp-t5'] / 10 ;
                $row['sps']['t6'][] = $data['temp-t6'] / 10 ;
                $row['sps']['th'][] = $data['temp-th'] / 10 ;
                $row['sps']['tl'][] = $data['temp-tl'] / 10 ;
                $row['sps']['tm'][] = $data['temp-tm'] / 10 ;
                $row['sps']['p'][] = $data['pressure'];
            }

            $chart['t1'][] = $data['temp-t1'] / 10 ;
            $chart['t2'][] = $data['temp-t2'] / 10 ;
            $chart['t3'][] = $data['temp-t3'] / 10 ;
            $chart['t4'][] = $data['temp-t4'] / 10 ;
            $chart['t5'][] = $data['temp-t5'] / 10 ;
            $chart['t6'][] = $data['temp-t6'] / 10 ;
            $chart['th'][] = $data['temp-th'] / 10 ;
            $chart['tm'][] = $data['temp-tm'] / 10 ;
            $chart['tl'][] = $data['temp-tl'] / 10 ;
            $chart['ps'][] = $data['pressure'] ;
            $chart['time'][]= $item->created_at->format('H:i:s');

            if ($data['proccess-f'] == 1) {
                $row['pd']['filling'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure'],
                ];
                $row['va']['filling'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            } else if ($data['proccess-h'] == 1) {
                $row['pd']['heating'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure'],
                ];
                $row['va']['heating'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            } else if ($data['proccess-s'] == 1) {
                $row['pd']['sterilization'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure'],
                ];
                $row['va']['sterilization'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            } else if ($data['proccess-c'] == 1) {
                $row['pd']['cooling'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure'],
                ];
                $row['va']['cooling'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            } else if ($data['proccess-d'] == 1) {
                $row['pd']['drain'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure']
                ];
                $row['va']['drain'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            } else if ($data['proccess-e'] == 1) {
                $row['pd']['end'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['temp-t1'] / 10,
                    $data['temp-t2'] / 10,
                    $data['temp-t3'] / 10,
                    $data['temp-t4'] / 10,
                    $data['temp-t5'] / 10,
                    $data['temp-t6'] / 10,
                    $data['temp-th'] / 10,
                    $data['temp-tm'] / 10,
                    $data['temp-tl'] / 10,
                    $data['pressure'],
                ];
                $row['va']['end'][] = [
                    $item->created_at->format('H:i:s'),
                    $data['v1'],
                    $data['v2'],
                    $data['v3'],
                    $data['v4'],
                    $data['v5'],
                    $data['v6'],
                    $data['v7'],
                    $data['v8'],
                    $data['v9'],
                    $data['v10'],
                    $data['v11'],
                    $data['v12'],
                    $data['v14'],
                    $data['v15'],
                    $data['v16'],
                    $data['v17'],
                ];
            }

            $listMessage = [
                'adop' => 'Alarm Door Overpressure',
                'adcc' => 'Alarm Door Can\'t Closed',
                'ansd' => 'Alarm Not Sealed Door',
                'asotld1235' => 'Alarm Sterilization over temperature lebih dari 123.5 C',
                'asltdd121' => 'Alarm Sterilization low temperature dibawah dari 121 C',
                'aodth' => 'Alarm Open door temperature hight',
                'aep' => 'Alarm Excessive pressure',
                'apb' => 'Alarm Pressure Broken',
                'aepf' => 'Alarm Electricity Power Fault',
                'acwpob' => 'Alarm Circulation Water Pump Overload Broken',
                'ahtol' => 'Alarm Heating Time Over Limit',
                'actol' => 'Alarm Cooling Time Over Limit',
                'asotld124' => 'Alarm Sterilization over temperature lebih dari 124 C',
                'asltdd121c' => 'Alarm Sterilization low temperature dibawah dari 121 C'
            ];

            foreach ($listMessage as $index => $message) {
                if (isset($data[$index]) && $data[$index]) {
                    $row['alarm'][] = [$item->created_at->format('H:i:s'), $message];
                }
            }
        });
        unset($getAllData, $rowToGetSetData,$resultRow);
        $rowData = Utils::funToArray($rowEnd->data);
        $config = [
            'date'=>Carbon::now()->format('Y-m-d'),
            'mesin'=>$rowEnd->device == 'autoclaveb' ? 'Chamber B':'Chamber A',
            'Batch'=> str_replace('_',' ',$rowData['idName']),
            'ds'=>[
                'time' => round($rowData['proccess-st']),
                'start' => Carbon::createFromFormat('d/m/y H:i:s',$rowData['start'])->format('H:i:s'),
                'end' => Carbon::createFromFormat('d/m/y H:i:s',$rowData['end'])->format('H:i:s'),
            ],
            'sps'=> [
                'table' => [
                    ['max',
                        max($row['sps']['t1']),
                        max($row['sps']['t2']),
                        max($row['sps']['t3']),
                        max($row['sps']['t4']),
                        max($row['sps']['t5']),
                        max($row['sps']['t6']),
                        max($row['sps']['th']),
                        max($row['sps']['tm']),
                        max($row['sps']['tl']),
                        max($row['sps']['p'])
                    ],
                    ['avg',
                        round(array_sum($row['sps']['t1']) / count($row['sps']['t1']),1),
                        round(array_sum($row['sps']['t2']) / count($row['sps']['t2']),1),
                        round(array_sum($row['sps']['t3']) / count($row['sps']['t3']),1),
                        round(array_sum($row['sps']['t4']) / count($row['sps']['t4']),1),
                        round(array_sum($row['sps']['t5']) / count($row['sps']['t5']),1),
                        round(array_sum($row['sps']['t6']) / count($row['sps']['t6']),1),
                        round(array_sum($row['sps']['th']) / count($row['sps']['th']),1),
                        round(array_sum($row['sps']['tm']) / count($row['sps']['tm']),1),
                        round(array_sum($row['sps']['tl']) / count($row['sps']['tl']),1),
                        round(array_sum($row['sps']['p']) / count($row['sps']['p']),1),
                    ],
                    ['min',
                        min($row['sps']['t1']),
                        min($row['sps']['t2']),
                        min($row['sps']['t3']),
                        min($row['sps']['t4']),
                        min($row['sps']['t5']),
                        min($row['sps']['t6']),
                        min($row['sps']['th']),
                        min($row['sps']['tm']),
                        min($row['sps']['tl']),
                        min($row['sps']['p'])
                    ],
                ],
                'start'=> $row['pd']['sterilization'][0][0],
                'end'=> $row['pd']['sterilization'][count($row['pd']['sterilization'])-1][0]
            ],
            'chart'=>$chart,
            'pd'=>$row['pd'],
            'va'=>$row['va'],
            'alarm'=>$row['alarm']?? false,
        ];
        unset($row,$rowEnd,$chart,$rowData);
        return view ('admin.line2.autoclave.pdf.template',['config'=>$config]);
    }

    public function getTemplate()
    {
        return view ('admin.line2.autoclave.pdf.template');
    }

    public function dashboard(){
        return view ('admin.dashboard');
    }

    public function user(){
        $users = User::all();
        return view ('admin.user.manager.index',['users'=>$users]);
    }

    public function dataManajer(){
        return view ('admin.fileManajer.index');
    }


    public function profile(Request $request){
        $request->session()->put('userAdAdmin',Auth::getUser()->type);
        if ($request->has('idData')) {
            $data = User::findOrFail($request->idData);
        } else {
            $data = Auth::getUser();
        }
        return view('admin.user.profile',['user'=>$data]);
    }

    public function setting(Request $request){
        $request->session()->put('userAdAdmin',Auth::getUser()->type);
        if ($request->has('idData')) {
            $data = User::findOrFail($request->idData);
        } else {
            $data = Auth::getUser();
        }
        return view ('admin.user.setting',['user'=>$data]);
    }

    public  function userAdd()
    {
        return view('admin.user.manager.add');
    }


    public function deviceManager(){
        $data = lineTableList::all();
        return view ('admin.deviceManajer.index',compact('data'));
    }

    public function deviceAdd(){
        return view ('admin.deviceManajer.add');
    }

    public function deviceEdit(Request $request){
        $data = lineTableList::findOrFail($request->input('idData'));
        return view ('admin.deviceManajer.edit',compact('data'));
    }

    public function deviceEditPost(Request $request)
    {
        $mesin = lineTableList::findOrFail($request->input('idData'));
        $data = $request->validate([
            'mode' => 'required|string|in:always,trigger|max:255',
            'variable' => 'nullable|string|max:255',
        ],[
            'mode.required' => 'Mode harus dipilih.',
            'mode.string' => 'Mode harus berupa string.',
            'mode.in' => 'Mode yang dipilih tidak valid.',
            'variable.string' => 'Variable harus berupa string.',
            'variable.max' => 'Variable maksimal 255 karakter.',
        ]);

        $mesin->savedata = $data['mode'];
        if($data['mode'] == "trigger"){
            $mesin->variable = $data['variable'];
        } else {
            $mesin->variable = null;
        }
        $mesin->save();

        return redirect()->route('device-manager')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function devicePost(Request $request)
    {
        $data = $request->validate([
            'line' => 'required|string|in:line1,line2,line3',
            'nama-mesin' => 'required|string|max:255',
            'mode' => 'required|string|in:always,trigger|max:255',
            'variable' => 'nullable|string|max:255',
        ],[
            'line.required' => 'Line harus dipilih.',
            'line.string' => 'Line harus berupa string.',
            'line.in' => 'Line yang dipilih tidak valid.',
            'nama-mesin.required' => 'Nama Mesin tidak boleh kosong.',
            'nama-mesin.string' => 'Nama Mesin harus berupa string.',
            'nama-mesin.max' => 'Nama Mesin maksimal 255 karakter.',
            'mode.required' => 'Mode harus dipilih.',
            'mode.string' => 'Mode harus berupa string.',
            'mode.in' => 'Mode yang dipilih tidak valid.',
            'variable.string' => 'Variable harus berupa string.',
            'variable.max' => 'Variable maksimal 255 karakter.',
        ]);

        $lineTable = new lineTableList();
        $lineTable->line = $data['line'];
        $lineTable->device = $data['nama-mesin'];
        $lineTable->savedata = $data['mode'];
        $lineTable->variable = $data['variable'] ?? null;
        $lineTable->tableName = Utils::getTableName($data['line'], $data['nama-mesin']);
        $lineTable->save();

        $line = Utils::lName($data['line']);
        $device = Utils::getTableName($data['line'],$data['nama-mesin']);


        $migrationName = 'create_' . $device . '_table';
        $migrationFileName = date('Y_m_d_His') . '_' . $migrationName;

        $templateMigration = base_path('database/migrations/templates/migration_template_sensor.php');

        $migrationContent = file_get_contents($templateMigration);

        $migrationContent = str_replace([ '%TABLE_NAME%'], [ $device], $migrationContent);
        $migrationPath = database_path('migrations/' . $migrationFileName . '.php');

        $migrationDirectory = database_path('migrations');

        $files = scandir($migrationDirectory);

        foreach ($files as $file) {
            if (str_contains($file, 'create_' . $device . '_table')) {
                $migrationPath = $migrationDirectory . '/' . $file;
                if (file_exists($migrationPath)) {
                    unlink($migrationPath);
                }
            }
        }
        File::put($migrationPath, $migrationContent);

        Artisan::call("migrate:refresh");

        return redirect()->route('device-manager')->with('success', 'Data Berhasil Ditambahkan');
    }
}
