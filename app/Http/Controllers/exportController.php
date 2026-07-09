<?php

namespace App\Http\Controllers;

use App\Jobs\dataExportAsCSV;
use App\Jobs\dataExportAsExcel;
use App\Jobs\dataExportAsPPDF;
use App\Models\CustomTableMachine;
use App\Models\fileManagerSaver;
use App\Models\lineTableList;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\View;

class exportController extends Controller
{
    public function exportData(Request $request)
    {
        $rules = [
            'namaDatasheet' => 'required|string|max:255',
            'fileFormat' => 'required|in:pdf,csv,xlsx',
        ];
        $messages = [
            'namaDatasheet.required' => 'Nama file wajib diisi.',
            'dataIdName.required' => 'Nama file wajib diisi.',
            'namaDatasheet.string' => 'Nama file harus berupa teks.',
            'dataIdName.string' => 'Nama file harus berupa teks.',
            'namaDatasheet.max' => 'Nama file tidak boleh lebih dari 255 karakter.',
            'startDateSelect.required' => 'Tanggal awal wajib diisi.',
            'startDateSelect.integer' => 'Tanggal awal harus berupa angka.',
            'startDateSelect.min' => 'Tanggal awal minimal adalah 0 hari.',
            'startDateSelect.max' => 'Tanggal awal maksimal adalah 28 hari.',
            'endDateSelect.required' => 'Tanggal akhir wajib diisi.',
            'endDateSelect.integer' => 'Tanggal akhir harus berupa angka.',
            'endDateSelect.min' => 'Tanggal akhir minimal adalah 0 hari.',
            'endDateSelect.max' => 'Tanggal akhir maksimal adalah 28 hari.',
            'endDateSelect.lte' => 'Tanggal akhir harus lebih besar atau sama dengan tanggal awal.',
            'fileFormat.required' => 'Format file wajib dipilih.',
            'fileFormat.in' => 'Format file harus salah satu dari: pdf, csv, atau excel.',
        ];

        $tableName = $request['tableName'];
        $deviceType = strtolower(lineTableList::where('tableName', $tableName)->first('device')['device']);

        if (str_contains($tableName, 'visualinspect')) {
            $rules['startDateSelect'] = 'required|integer|min:0|max:28';
            $rules['endDateSelect'] = 'required|integer|min:0|max:28|lte:startDateSelect';
        }
        if (str_contains($tableName, 'autoclave')) {
            $rules['dataIdName'] = 'required|integer';
        }

        $srcFile = $request->validate($rules, $messages);
        $model = new fileManagerSaver;

        switch ($deviceType) {
            case str_contains($tableName, 'visualinspect'):
                $start = Carbon::now()->subDays($srcFile['startDateSelect'])->format('Y-m-d');
                $end = Carbon::now()->subDays($srcFile['endDateSelect'])->format('Y-m-d');
                $model->mch = 'visualinspect';
                $model->start = $start;
                $model->end = $end;
                break;
            case str_contains($tableName, 'autoclave'):
                $dataAutoclave = new CustomTableMachine;
                $dataAutoclave->setTable($request['tableName']);

                $dataColAutoclave = $dataAutoclave->findOrFail($request['dataIdName'])->data;
                $dataColAutoclave = json_decode($dataColAutoclave, true);
                $model->start = Carbon::createFromFormat('d/m/y H:i:s', $dataColAutoclave['start'])->format('Y-m-d');
                $model->end = Carbon::createFromFormat('d/m/y H:i:s', $dataColAutoclave['start'])->format('Y-m-d');
                $model->mch = 'autoclave';
                break;
            default:
                break;
        }

        $model->creator = $request->session()->get('name');
        $model->file = $srcFile['namaDatasheet'];
        $model->tableName = $request['tableName'];
        $model->idName = $request['dataIdName'];
        $model->format = $srcFile['fileFormat'];
        $model->save();
        Artisan::call("bot:FileStatusQueue {$model->id}");

        if ($srcFile['fileFormat'] == 'csv') {
            dataExportAsCSV::dispatch($model->id)->onQueue('queue-file');
        } elseif ($srcFile['fileFormat'] == 'xlsx') {
            dataExportAsExcel::dispatch($model->id)->onQueue('queue-file');
        } elseif ($srcFile['fileFormat'] == 'pdf') {
            dataExportAsPPDF::dispatch($model->id)->onQueue('queue-file');
        }

        return redirect()->route('data-manajer')->with('success', "Berhasil membuat queue untuk data download {$model->mch}");
    }

    public function viewPdf()
    {
        $model = new CustomTableMachine;
        $model->setTable('line1_MCHvisualinspect');

        return \view('admin.exportTemplate.excel', ['data' => $model->take(200)->get()]);
    }

    public function exportRetry(Request $request)
    {
        $iD = $request->validate([
            'id' => 'required',
        ]);

        $file = fileManagerSaver::findOrFail($iD['id']);
        $file->status = '0';
        $file->save();
        if ($file->format == 'csv') {
            dataExportAsCSV::dispatch($iD['id'])->onQueue('queue-file');
        } elseif ($file->format == 'xlsx') {
            dataExportAsExcel::dispatch($iD['id'])->onQueue('queue-file');
        } elseif ($file->format == 'pdf') {
            dataExportAsPPDF::dispatch($iD['id'])->onQueue('queue-file');
        }

        return redirect()->route('data-manajer')->with('success', 'Berhasil membuat ulang queue');
    }

    /**
     * Function to view all data from visualinspect table
     */
    public function viewAllVisualInspectData()
    {
        // Choosing the model according to table name
        $model = new CustomTableMachine;
        $model->setTable('line2_MCHvisualinspect');

        // Fetching all records from the table
        $data = $model->get();

        // Returning the data as a json response for simplicity (in real cases, should be passed to views or exported as requested)
        return view('admin.exportTemplate.excel', ['data' => $data]);
    }

    public function exportDel(Request $request)
    {
        $iD = $request->validate([
            'id' => 'required',
        ]);
        $data = fileManagerSaver::findOrFail($iD['id']);
        $filePath = storage_path("app/public/{$data->link}");
        Utils::deleteDirectory($filePath);
        $db = fileManagerSaver::findOrFail($iD['id'])->delete();

        return redirect()->route('data-manajer')->with('success', "Berhasil menghapus {$data->link}");
    }
}
