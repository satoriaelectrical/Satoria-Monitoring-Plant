<?php

namespace App\Http\Controllers\api;

use App\Events\AirHandlingUnitL2;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Round;

class AHULine2 {
    public function ahu(Request $request,$device,$table){
        if($table['device'] === 'ahu102'){
            $this->ahu102($device,$table);
        } else if ($table['device'] === 'ahu103'){
            $this->ahu103($device,$table);
        }
    }

    public function ahu102($device,$table)
    {
//        Log::info($table);
        $timestamp = Carbon::now()->format('Y-m-d H:i:s');
        $data = [
            "device" => $table['device'],
            "Suhu_di_Kanan"=> round($table['suhudikanan'],1),
            "Suhu_di_Kiri"=> round($table['suhudikiri'],1),
            "Kelembapan_di_Kanan"=> round($table['rhdikanan'],1),
            "Kelembapan_di_Kiri"=> round($table['rhdikiri'],1),
            "Pressure"=> \round($table['pressure'],2),
            "timestamp" => $timestamp,
        ];
        event(new AirHandlingUnitL2($table['device'],$data));
    }

    public function ahu103($device,$table)
    {
        $timestamp = Carbon::now()->format('Y-m-d H:i:s');
        $data = [
            "device" => $table['device'],
            "Suhu_di_Kanan"=> round($table['suhudikanan'],1),
            "Suhu_di_Kiri"=> round($table['suhudikiri'],1),
            "Kelembapan_di_Kanan"=> round($table['rhdikanan'],1),
            "Kelembapan_di_Kiri"=> round($table['rhdikiri'],1),
            "timestamp" => $timestamp,
        ];
        event(new AirHandlingUnitL2($table['device'],$data));
    }


    private function saveDataAHU($tableName,$data,int $timer){

    }
}
