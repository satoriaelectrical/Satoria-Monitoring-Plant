<?php

namespace App\Jobs;

use App\Exports\dataExportAutoClave;
use App\Exports\dataExportVisualInspect;
use App\Http\Controllers\Utils;
use App\Models\CustomTableMachine;
use App\Models\fileManagerSaver;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;
use ZipArchive;

class dataExportAsPPDF implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $timeout = 3 * 24 * 60 * 60;
    protected $rowId;
    protected $startDate;
    protected $endDate;
    protected $tableName;
    protected $fileManageBase;
    /**
     * Create a new job instance.
     */
    public function __construct($row,$table = '')
    {
        $this->rowId = $row;
        $this->fileManageBase = fileManagerSaver::findOrFail($this->rowId);
        $this->tableName = $table;
    }

    /**
     * Change status of file.
     *
     * @param string $value The status value to set. Default is "3".
     *
     * @return FileManageBase The updated FileManageBase object.
     */
    private function changeStatusFile($value = "3")
    {
        $fileManage = $this->fileManageBase;
        $fileManage->status = $value;
        $fileManage->save();
        return $fileManage;
    }

    /**
     * Retrieve data from CustomTableMachine.
     *
     * @return CustomTableMachine
     */
    public function retrieveDataFromCustomTableMachine(): CustomTableMachine
    {
        if(isset($this->tableName)){
            $this->tableName = $this->fileManageBase->tableName;
        }
        // Retrieve data from CustomTableMachine
        $mc = new CustomTableMachine();
        $mc->setTable($this->tableName);
        return $mc;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->changeStatusFile("1");
        $start = Carbon::parse($this->fileManageBase->start)->startOfDay()->addHours(6);
        $end = Carbon::parse($this->fileManageBase->end)->startOfDay()->addHours(6);
        $now = Carbon::now()->startOfDay()->addHours(6);
        if ($now == $end) {
            $end->addDays(2);
        }
        if(isset($this->tableName)){
            $this->tableName = $this->fileManageBase->tableName;
        }

        try {
            $fileBase = str_replace(' ', '-', $this->fileManageBase->file);
            $class = '';
            if ($this->fileManageBase->mch == 'visualinspect') {
                $getAllData = $this->retrieveDataFromCustomTableMachine()->whereBetween('created_at', [$start, $end]);
                $created_at = Carbon::createFromFormat('Y-m-d H:i:s',$this->fileManageBase->created_at)->format('H-i-s');
                $fileName = "VI_{$fileBase}_{$created_at}";
                $class = dataExportVisualInspect::class;
            } elseif ($this->fileManageBase->mch == 'autoclave') {
                $resultRow = $this->retrieveDataFromCustomTableMachine()->findOrFail($this->fileManageBase->idName)->data;
                $rowToGetSetData = json_decode($resultRow, true)['idName'];
                $getAllData = $this->retrieveDataFromCustomTableMachine()->where('data', 'like', '%' . $rowToGetSetData . '%');
                $created_at = Carbon::createFromFormat('Y-m-d H:i:s',$this->fileManageBase->created_at)->format('H-i-s');
                $fileName = "AC_{$fileBase}_{$created_at}";
                $class = dataExportAutoClave::class;
            }

            $objectExport = function ($rows, $type) use ($class) {
                return new $class($rows, $type);
            };

            $folderPathS3 = 'public/';

            $fileArrayZip = [];
//            Log::info($filePath);
            $chunkSize = 2000;
            if ($getAllData->count() > $chunkSize) {
                if (!is_dir(storage_path('app/public/'. $fileName))) {
                    mkdir(storage_path('app/public/'. $fileName), 0777, true);
                }
                $getAllData->chunk($chunkSize, function ($data, $chunkNumber) use ($objectExport, $fileName, &$fileArrayZip) {
//                     Log::info("Processing chunk number: " . $chunkNumber );
                    $data = collect($data);
                    $data = $data->map(function ($row) {
                        $ret = collect(['id'=>$row->id,'created_at'=>$row->created_at]);
                        return $ret->merge(json_decode($row->data));
                    });
//                  Log::info($data);
                    $fileNameChunk = 'public/' . $fileName . '/data_chunk_' . $chunkNumber . '.' . $this->fileManageBase->format;
                    Excel::store($objectExport($data, $this->fileManageBase->format), $fileNameChunk, 'local',\Maatwebsite\Excel\Excel::DOMPDF);
                    $fileArrayZip[] = storage_path('app/'.$fileNameChunk);
                });
                $filePath = storage_path('app/public/' . $fileName . '.' . "zip") ;
                Utils::deleteDirectory($filePath);
                $zip = new \ZipArchive;

                // Create a zip and add all the excel files into it
                if ($zip->open($filePath, \ZipArchive::CREATE || \ZipArchive::OVERWRITE) === true) {
                    foreach ($fileArrayZip as $file) {
                        $zip->addFile($file, basename($file));
                    }
                    $zip->close();
                }
                Utils::deleteDirectory(storage_path('app/public/'. $fileName));
                Storage::disk('s3')->put($folderPathS3.$fileName.'.zip', file_get_contents($filePath));
                Utils::deleteDirectory($filePath);
                $filePath =$folderPathS3.$fileName.'.zip';
            } else {
                $filePath = $folderPathS3 . $fileName . '.' . $this->fileManageBase->format;
                $getAll = $getAllData->get()->map(function ($data) {
                    $ret = collect(['id' => $data->id, 'created_at' => $data->created_at]);
                    return $ret->merge(json_decode($data->data));
                });
                $class = '';
                if ($this->fileManageBase->mch == 'visualinspect') {
                    $class = dataExportVisualInspect::class;
                } elseif ($this->fileManageBase->mch == 'autoclave') {
                    $class = dataExportAutoClave::class;
                }

                $objectExport = function ($rows, $type) use ($class) {
                    return new $class($rows, $type);
                };
                Excel::store($objectExport($getAll, $this->fileManageBase->format), $filePath, 's3', \Maatwebsite\Excel\Excel::DOMPDF);
            }

            $this->fileManageBase->link = Storage::disk('s3')->url($filePath);
            $this->fileManageBase->status = "2";
            $this->fileManageBase->save();
            Artisan::call("bot:FileStatusQueue {$this->fileManageBase->id}");
        } catch (Exception $e) {
            Log::error($e);
            $this->fileManageBase->status = "3";
            $this->fileManageBase->save();
            Artisan::call("bot:FileStatusQueue {$this->fileManageBase->id}");

        }
    }

    public function failed(?Throwable $exception): void
    {
        $fileBase = str_replace(' ', '-', $this->fileManageBase->file);
        $created_at = Carbon::createFromFormat('Y-m-d H:i:s',$this->fileManageBase->created_at)->format('H-i-s');
        $fileName = "AC_{$fileBase}_{$created_at}";
        Utils::deleteDirectory(storage_path('app/public/' . $fileName));
        $this->changeStatusFile("3");
        Log::error($exception);
        Artisan::call("bot:FileStatusQueue {$this->fileManageBase->id}");
    }
}
