<?php

namespace App\Http\Controllers;

use App\Events\visualInspectL2BC;
use App\Services\sheetLine2;
use App\Services\sheetLine4;
use App\Services\sheetLine3;
use Illuminate\Http\Request;
use App\Services\sheetLine1;
use function MongoDB\BSON\toJSON;

class SheetControllerFlow extends Controller
{
    /**
     * @var sheetLine1
     */
    public function line1sheet()
    {
        $sheetLine1 = new sheetLine1('F');
        return $sheetLine1->readSheet();
    }

    public function insert1LineSheet()
    {
        $data = [
            "1" => [
                "Tanggal",
                "No Batch",
                "Grup",
                "Shift",
                "Start1",
                "End1",
                "Durasi1",
                "Input (Botol dari chamber)1",
                "Reject Bocor1",
                "Reject Hanger Patah Ring1",
                "Reject Hanger Patah Lidah1",
                "Reject Hanger Patah Lelehan1",
                "Reject Bocor",
                "Sample IPC1",
                "Output masuk inspeksi1",
                "Start Line Clearance1",
                "End Line Clearance1",
                "Total Line Clearance 1",
                "Note1",
                "Start2",
                "End2",
                "Durasi2",
                "Input Botol dari Autoclave After2",
                "Partikel Melayang2",
                "Partikel Menempel2",
                "Partikel Lelehan2",
                "Penyok2",
                "Miring2",
                "Kotmir2",
                "Botol Kuning2",
                "Botol Cebol2",
                "Botol Tipis2",
                "Botol Bulat2",
                "Botol Gembung sebelah2",
                "Botol Gendut2",
                "Botol Kotak2",
                "Leher Penyok2",
                "Botol Lebar2",
                "TBB2",
                "Penyok Pundak2",
                "Goresan2",
                "Gores Dalam2",
                "Mata Ikan (botol)2",
                "Mata Ikan (capset)2",
                "Bottom2",
                "Cap Sobek2",
                "Cap Kuning2",
                "Cap Miring2",
                "Cap Lepas2",
                "Cap Embun2",
                "Hanger Patah Lelehan2",
                "Hanger Patah Ring Luar2",
                "Hanger Patah Ring Dalam2",
                "H. Kuning2",
                "Tanpa Hanger2",
                "Hanger Hitam2",
                "Hanger Patah Lidah2",
                "Volume Lebih2",
                "Volume Kurang2",
                "Buram2",
                "Relent2",
                "Skala tidak terbaca2",
                "Sealer2",
                "Pin Bottom Miring2",
                "Bocor2",
                "Cap Fiber2",
                "Blackspot Cap2",
                "Sampel IPC2",
                "Output masuk packaging2",
                "Start Line Clearance2",
                "End Line Clearance2",
                "Total Line Clearance2",
                "Sampel QC2",
                "Note 2",
                "Start3",
                "End3",
                "Durasi3",
                "Input masuk packaging3",
                "Reject cap sobek3",
                "Reject bocor3",
                "Reject goresan3",
                "Reject lain-lain23",
                "Sampel IPC3",
                "Finished Good",
                "Start Line Clearance3",
                "End Line Clearance3",
                "Total Line Clearance3",
                "Note3"
            ]
        ];
        $sheetLine1 = new sheetLine4();
        // Panggil fungsi untuk memasukkan data ke Google Sheets
        return $sheetLine1->insertDataToSheet($data);
    }

    public function triggerEvent()
    {
        $messages = [
            'bottle' => 100,
            'reject' => 5,
            'total' => 105,
            'speedbottle' => 200,
            'bottlea' => 50,
            'bottleb' => 50,
            'speedbottlea' => 100,
            'speedbottleb' => 100,
        ];
        $line = "Line 1";
        $device = "Device A";

        event(new visualInspectL2BC((array)json_encode($messages), $line, $device));

        return response()->json(['status' => 'Event triggered!']);
    }
}
