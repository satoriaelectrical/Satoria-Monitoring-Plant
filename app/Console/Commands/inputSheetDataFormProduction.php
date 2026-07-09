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
use App\Services\sheetLine1;
use App\Services\sheetLine2;
use App\Services\sheetLine3;
use App\Services\sheetLine4;
use Illuminate\Console\Command;

class inputSheetDataFormProduction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'productionForm:sheet {idBatch} {form}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This will input data from a form production and batch into a sheet
                                FORM TYPE:
                                C = FORM C
                                F = FORM F
                                DC = DownTIME C
                                DF = Downtime F';

    protected $sheetLine1;
    protected $sheetLine2;
    protected $sheetLine3;
    protected $sheetLine4;

    protected $formDone;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $form = strtolower($this->argument('form'));

        switch ($form) {
            case 'c':
                $form = "C form";
                $this->formDone = "formc";
                break;
            case 'f':
                $form = "F";
                $this->formDone = "formf";
                break;
            case 'dc':
                $form = "DT C";
                break;
            case 'df':
                $form = "DT F";
                break;
            default:
                return 0;
        }
        $this->sheetLine1 = new sheetLine1($form);
        $this->sheetLine2 = new sheetLine2($form);
        $this->sheetLine3 = new sheetLine3($form);
        $this->sheetLine4 = new sheetLine4($form);

        $idBatch = $this->argument('idBatch');

        $batch = batchProduction::findOrFail($idBatch);

        if( $this->formDone == 'formc'){
            $blowing = blowingProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $filling = fillingProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $autoclaveb = autoclavebProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $rejectBotolBlowing = $blowing->counterblow - $filling->counterfilling;
            $hasilBaikBlowing = $blowing->counterblow - ($rejectBotolBlowing + $blowing->sampelipc);
            $data = [
                '1' => [
                    "Tanggal" => $blowing->tanggal,
                    "No Batch" => $batch->batch,
                    "Grup" => $blowing->group,
                    "Shift" => $blowing->shift,
                    "Start1" => $blowing->start,
                    "End1" => $blowing->end,
                    "Durasi1" => $blowing->total,
                    "Counter Blowing1" => $blowing->counterblow,
                    "Counter Preform1" => $blowing->counterpreform,
                    "Reject Botol1" => $rejectBotolBlowing,
                    "Reject Preform1" => $blowing->rejectpreform,
                    "Sample IPC1" => $blowing->sampelipc,
                    "Hasil Baik1" => $hasilBaikBlowing,
                    "Note1" => $blowing->note,
                    "Start2" => $filling->start,
                    "End2" => $filling->end,
                    "Durasi2" => $filling->total,
                    "Counter Filling2" => $filling->counterfilling,
                    "Reject Tanpa Cap2" => $filling->rejectnocap,
                    "Reject Bocor2" => $filling->rejectbocor,
                    "Reject Lain - lain2 2" => $filling->rejectother,
                    "Sample IPC2" => $filling->sampelipc,
                    "Hasil Baik2" => $filling->hasilbaik,
                    "Note2" => $filling->note,
                    "Start3" => $autoclaveb->start,
                    "End3" => $autoclaveb->end,
                    "Durasi3" => $autoclaveb->total,
                    "Input Botol3" => $autoclaveb->inputbotol,
                    "Reject Tanpa Cap3" => $autoclaveb->rejectnocap,
                    "Reject Bocor3" => $autoclaveb->rejectbocor,
                    "Reject Thermo3" => $autoclaveb->rejectthermo,
                    "Reject Lain-Lain2 3" => $autoclaveb->rejectother,
                    "Output masuk chamber3" => $autoclaveb->outputmasukchamber,
                    "Start Line Clearence3" => $autoclaveb->startlinecr,
                    "End Line Clearence3" => $autoclaveb->endlinecr,
                    "Total Line Clearence3" => $autoclaveb->totallinecr,
                    "Note3" => $autoclaveb->note,
                ]
            ];
        } elseif ( $this->formDone == 'formf'){
            $autoclavea = autoclaveaProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $vispek = visualinspectProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $packaging = packagingProduction::where('line', $batch->line)->where('batch', $batch->id)->first();
            $data = [
                '1' => [
                    "Tanggal" => $autoclavea->tanggal,
                    "No Batch" => $batch->batch,
                    "Grup" => $autoclavea->group,
                    "Shift" => $autoclavea->shift,
                    "Start1" => $autoclavea->start,
                    "End1" => $autoclavea->end,
                    "Durasi1" => $autoclavea->total,
                    "Input (Botol dari chamber)1" => $autoclavea->inputbotol,
                    "Reject Bocor1" => $autoclavea->rejectbocor,
                    "Reject Hanger Patah Ring1" => $autoclavea->rejecthangerpatahring,
                    "Reject Hanger Patah Lidah1" => $autoclavea->rejecthangerpatahlidah,
                    "Reject Hanger Patah Lelehan1" => $autoclavea->rejecthangerpatahlelehan,
                    "Sample IPC1" => $autoclavea->sampelipc,
                    "Output masuk inspeksi1" => $autoclavea->outputmasukvispek,
                    "Start Line Clearance1" => $autoclavea->startlineclearence,
                    "End Line Clearance1" => $autoclavea->endlineclearence,
                    "Total Line Clearance 1" => $autoclavea->totallineclearence,
                    "Note1" => $autoclavea->note,
                    "Start2" => $vispek->start,
                    "End2" => $vispek->end,
                    "Durasi2" => $vispek->total,
                    "Input Botol dari Autoclave After2" => $vispek->inputbotol,
                    "Partikel Melayang2" => $vispek->partikelmelayang,
                    "Partikel Menempel2" => $vispek->partikelmenempel,
                    "Partikel Lelehan2" => $vispek->partikellelehan,
                    "Penyok2" => $vispek->penyok,
                    "Miring2" => $vispek->miring,
                    "Kotmir2" => $vispek->kotmir,
                    "Botol Kuning2" => $vispek->botolkuning,
                    "Botol Cebol2" => $vispek->botolcebol,
                    "Botol Tipis2" => $vispek->botoltipis,
                    "Botol Bulat2" => $vispek->botolbulat,
                    "Botol Gembung sebelah2" => $vispek->botolgembungsebelah,
                    "Botol Gendut2" => $vispek->botolgendut,
                    "Botol Kotak2" => $vispek->botolkotak,
                    "Leher Penyok2" => $vispek->leherpenyok,
                    "Botol Lebar2" => $vispek->botollebar,
                    "TBB2" => $vispek->TBB,
                    "Penyok Pundak2" => $vispek->penyokpundak,
                    "Goresan2" => $vispek->goresan,
                    "Gores Dalam2" => $vispek->goresdlm,
                    "Mata Ikan (botol)2" => $vispek->mataikanbtl,
                    "Mata Ikan (capset)2" => $vispek->mataikancapset,
                    "Bottom2" => $vispek->bottom,
                    "Cap Sobek2" => $vispek->capsobek,
                    "Cap Kuning2" => $vispek->capkuning,
                    "Cap Miring2" => $vispek->capmiring,
                    "Cap Lepas2" => $vispek->caplepas,
                    "Cap Embun2" => $vispek->capembun,
                    "Hanger Patah Lelehan2" => $vispek->hangerpatahlelehan,
                    "Hanger Patah Ring Luar2" => $vispek->hangerpatahringluar,
                    "Hanger Patah Ring Dalam2" => $vispek->hangerpatahringdalam,
                    "H. Kuning2" => $vispek->hkuning,
                    "Tanpa Hanger2" => $vispek->tanpahanger,
                    "Hanger Hitam2" => $vispek->hangerhitam,
                    "Hanger Patah Lidah2" => $vispek->hpatahlidah,
                    "Volume Lebih2" => $vispek->volumelebih,
                    "Volume Kurang2" => $vispek->volumekurang,
                    "Buram2" => $vispek->buram,
                    "Relent2" => $vispek->relent,
                    "Skala tidak terbaca2" => $vispek->skalatidakterbaca,
                    "Sealer2" => $vispek->sealer,
                    "Pin Bottom Miring2" => $vispek->pinbottommiring,
                    "Bocor2" => $vispek->bocor,
                    "Cap Fiber2" => $vispek->capfiber,
                    "Blackspot Cap2" => $vispek->blackspotcap,
                    "Sampel IPC2" => $vispek->sampleipc,
                    "Output masuk packaging2" => $vispek->outputinchamber,
                    "Start Line Clearance2" => $vispek->startlineclearance,
                    "End Line Clearance2" => $vispek->endlineclearance,
                    "Total Line Clearance2" => $vispek->totallineclearance,
                    "Sampel QC2" => $vispek->sampelqc,
                    "Note 2" => $vispek->note,
                    "Start3" => $packaging->start,
                    "End3" => $packaging->end,
                    "Durasi3" => $packaging->total,
                    "Input masuk packaging3" => $packaging->inputbotol,
                    "Reject cap sobek3" => $packaging->rejectcpsobek,
                    "Reject bocor3" => $packaging->rejectbocor,
                    "Reject goresan3" => $packaging->rejectgoresan,
                    "Reject lain-lain23" => $packaging->rejectlain2,
                    "Sampel IPC3" => $packaging->sampelipc,
                    "Finished Good" => $packaging->finishedgood,
                    "Start Line Clearance3" => $packaging->startlineclearance,
                    "End Line Clearance3" => $packaging->endlineclearance,
                    "Total Line Clearance3" => $packaging->totallineclearance,
                    "Note3" => $packaging->note,
                ]
            ];
        } else {
            $downtime = downtimeProduction::where('batch',$idBatch)->orderByDesc('id')->first();
            $data = [
                "1" => [
                    "Tanggal"=> $downtime->tanggal,
                    "Grup"=> $downtime->group,
                    "Shift"=> $downtime->shift,
                    "No Batch"=> $batch->batch,
                    "Start"=> $downtime->start,
                    "End"=> $downtime->end,
                    "Durasi total"=> $downtime->durasitotal,
                    "Planned/Unplanned"=> $downtime->planned_unplanned,
                    "Bagian/Dept"=> $downtime->bagian,
                    "Area" => $downtime->bagian,
                    "Sub Mesin"=> $downtime->submesin,
                    "Kasus"=> $downtime->kasus,
                ]
            ];
        }

        if ($batch->line == 'line1') {
            $output = $this->sheetLine1->insertDataToSheet($data);
        } elseif ($batch->line == 'line2') {
            $output = $this->sheetLine2->insertDataToSheet($data);
        } elseif ($batch->line == 'line3') {
            $output = $this->sheetLine3->insertDataToSheet($data);
        } else {
            $output = $this->sheetLine4->insertDataToSheet($data);
        }

        $this->info($output);
        if ($this->formDone == 'formc') {
            $batch->formc = 'submit';
        } else if ($this->formDone == 'formf') {
            $batch->formf = 'submit';
        }
        $batch->save();
        $this->info("form has been submitted into sheet {$batch->line}");
        return 0;
    }
}
