<?php

namespace App\Console\Commands;

use App\Models\CustomTableMachine;
use DefStudio\Telegraph\Facades\Telegraph;
use DefStudio\Telegraph\Models\TelegraphChat;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class telegramNotifierBatchAlarmATV extends Command
{
    public $idName,$tableName;

    private $replyMessage =1552;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:infoAlarmBatchATV {idName} {tablename}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command for telegram for autoclave for alarm list batch';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->tableName = $this->argument('tablename');
        $this->idName = $this->argument('idName');
        $model = new CustomTableMachine();
        $model->setTable($this->tableName);
        // Log::info($this->tableName);

        $indices = [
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
        $temp = [
            'temp-t1',
            'temp-t2',
            'temp-t3',
            'temp-t4',
            'temp-t5',
            'temp-t6',
            'temp-th',
            'temp-tm',
            'temp-tl',
        ];

        $alarmResult = [];

        $dataAll = $model->where('data','like', '%' . $this->idName . '%')->get()->map( function($item) use ($indices,$temp,&$alarmResult){
            $data = json_decode($item->data,true);
            $valve = [];
            foreach($indices as $index => $value){
                if($data[$index] == true){
                    if(!isset($alarmResult[$index])){
                        $alarmResult[$index] = $item->created_at->format('H:i:s') . ": " . $value . ' ( ';
                        foreach ($temp as $t){
                            if($data[$t] <= 1210){
                                $name = explode('-',$t)[1];
                                $valve[$name] = $data[$t]/10 . "°C";
                            }
                        }
                        foreach ($valve as $key => $val){
                            $alarmResult[$index] .= $key . ' : '. $val . ', ';
                        }
                        $alarmResult[$index] .= ')';
                    }
                }
            }
            unset($valve,$data);
        });
        unset($dataAll);
        $msnnm = Str::upper(explode('MCH',$this->tableName)[1]);

        $message = "
Batch Alarm ATV
--------------------------------
Batch Name   : $this->idName
Machine Name : $msnnm
--------------------------------
";

        foreach($alarmResult as $key => $value){
            $message .= "$value\n";
        }

        $message .= "--------------------------------\n";

        $chat = TelegraphChat::find(3)->message($message)->reply($this->replyMessage);
        $log =$chat->send();
        Log::info($log->dump());
    }
}
