<?php

use App\Http\Controllers\api\receiver;
use App\Http\Controllers\dataGatherSource;
use App\Http\Controllers\SheetControllerFlow;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\api;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::prefix("dataReceiver")->group(function () {
    Route::post("insert/{line}/{device}",[receiver::class,"apiReceiver"])->name("receiver")->middleware([\App\Http\Middleware\PLCVerifyAPI::class]);
//    Route::post("create/{line}/{device}",[receiver::class,"createTable"])->name('create-tabel');
});

Route::prefix('line2')->group(function () {
    Route::get("/VisualInspect/V2/stc/json",[dataGatherSource::class,"responseToStcJsonVILine2"])->name("getMchAPIJSONStcVILineII");
    Route::get("/AutoClave/{type}/L2/stc/json",[dataGatherSource::class,"responseToStcJsonACLine2"])->name("getMchAPIJSONStcACLineII");
});

Route::get('production/mesin',[\App\Http\Controllers\ProductionController::class,'apiDowntimeProduction']);

//Route::get("testBC",[SheetControllerFlow::class,'triggerEvent'])->name("testBC");

// Route::get('testsheet',[SheetControllerFlow::class,'line1sheet']);
//Route::get('inputsheet',[SheetControllerFlow::class,'insert1LineSheet']);

Route::get('dashboard',[dataGatherSource::class,'getDashboardData'])->name('data-dashboard-get');
Route::get('fileManagerListApi',[dataGatherSource::class,'getFileManagerList'])->name('fileManagerListApi');
