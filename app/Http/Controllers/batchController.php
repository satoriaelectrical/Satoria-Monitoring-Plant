<?php

namespace App\Http\Controllers;

use App\Models\autoclavebProduction;
use App\Models\batchProduction;
use App\Models\blowingProduction;
use App\Models\fillingProduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class batchController extends Controller
{
    public function line1Batch()
    {
        $line ='line1';
        $bList = batchProduction::where('line',$line)->orderByDesc('id')->get();
        $config =  [
          'line'=>$line,
            'batchList'=> $bList,
        ];

        return view('admin.production.batchTable',['config'=>$config]);
    }
    public function line2Batch()
    {
        $line ='line2';
        $bList = batchProduction::where('line',$line)->orderByDesc('id')->get();
        $config =  [
            'line'=>$line,
            'batchList'=> $bList,
        ];

        return view('admin.production.batchTable',['config'=>$config]);
    }
    public function line3Batch()
    {
        $line ='line3';
        $bList = batchProduction::where('line',$line)->orderByDesc('id')->get();
        $config =  [
            'line'=>$line,
            'batchList'=> $bList,
        ];

        return view('admin.production.batchTable',['config'=>$config]);
    }
    public function line4Batch()
    {
        $line ='line4';
        $bList = batchProduction::where('line',$line)->orderByDesc('id')->get();
        $config =  [
            'line'=>$line,
            'batchList'=> $bList,
        ];

        return view('admin.production.batchTable',['config'=>$config]);
    }

    public function lineBatchPost(Request $request)
    {
        $batchSrc = $request->validate([
            'batchName' => 'string|required',
            'line' => 'string|required'
        ],[
            'line.required' => 'why line is null?',
            'batchName.required'=>'tolong Masukkan no Batch dengan benar',
            'batchName.string'=>'batch tidak boleh kosong'
        ]);

        $batch = new batchProduction();
        $batch->line = $batchSrc['line'];
        $batch->batch = $batchSrc['batchName'];
        $batch->save();
        return back()->with('success','Successfully add data');
    }

    public function lineBatchDelete(Request $request)
    {
        $id = $request->validate(['id'=>'integer|required']);
        Artisan::call("productionForm:deleteBatch {$id['id']}");

        return back()->with('success',Artisan::output());
    }
}
