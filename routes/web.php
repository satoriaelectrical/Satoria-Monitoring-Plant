<?php

use App\Http\Controllers\batchController;
use App\Http\Controllers\dataGatherSource;
use App\Http\Controllers\exportController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Line1Controller;
use App\Http\Controllers\Line2Controller;
use App\Http\Controllers\Line3Controller;
use App\Http\Controllers\loginControlller;
use App\Http\Controllers\StreamingController;
use App\Http\Controllers\userManager;
use App\Http\Controllers\SearchController;
use App\Http\Middleware\UserAccess;
use App\Http\Controllers\ProductionController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect(route("loginPage"));
});




Route::prefix('user')->group(function () {
    Route::get("loginPage",[loginControlller::class,'loginPage'])->name("loginPage");
    Route::post("loginData",[loginControlller::class,"loginHandle"])->name("loginData");
    Route::get("email",[loginControlller::class,"emailToReset"])->name("email");
    Route::get("reset",[loginControlller::class,"resetPassword"])->name("reset");
    Route::get('logout',[loginControlller::class,'logoutDevice'])->name('logout');
    Route::get('exportView',[exportController::class,'viewPdf'])->name('export.pdf-view');
//    Route::get('exportViewExcel',[exportController::class,'viewAllVisualInspectData'])->name('export.pdf-view');
});

Route::middleware([UserAccess::class,\App\Http\Middleware\prefentBackHistory::class])->group(function (){
//    Route::get("{line}",[dataGatherSource::class,"getLineList"]);
    Route::post('export',[exportController::class,'exportData'])->name('exportdata');
    Route::post('exportRetry',[exportController::class,'exportRetry'])->name('export-retry');
    Route::delete('exportDel',[exportController::class,'exportDel'])->name('export-deleted');

    Route::prefix("admin/line1")->group(function () {
        Route::get("autoclave1img", [Line1Controller::class,'autoclave1img'])->name('autoclave1img');
        Route::get("autoclave1statistics", [Line1Controller::class,'autoclave1statistics'])->name('autoclave1statistics');
        Route::get("prefrom1imgmobile", [Line1Controller::class,'prefrom1imgmobile'])->name('prefrom1imgmobile');
        Route::get("blowing1imgmobile", [Line1Controller::class,'blowing1imgmobile'])->name('blowing1imgmobile');
        Route::get("blowing1img", [Line1Controller::class,'blowing1img'])->name('blowing1img');
        Route::get("blowing1statistics", [Line1Controller::class,'blowing1statistics'])->name('blowing1statistics');
        Route::get("filling1img", [Line1Controller::class,'filling1img'])->name('filling1img');
        Route::get("filling1statistics", [Line1Controller::class,'filling1statistics'])->name('filling1statistics');
        Route::get("visualinspek1img", [Line1Controller::class,'visualinspek1img'])->name('visualinspek1img');
        Route::get("visualinspek1statistics", [Line1Controller::class,'visualinspek1statistics'])->name('visualinspek1statistics');
        Route::get("packaging", [Line1Controller::class,'packaging1'])->name('packaging1');
    });

    Route::prefix("admin/line2")->group(function () {
        Route::get("ahu1022img", [Line2Controller::class,'ahu1022img'])->name('ahu1022img');
        Route::get("ahu1032img", [Line2Controller::class,'ahu1032img'])->name('ahu1032img');
        Route::get("ahu1022statistics", [Line2Controller::class,'ahu2statistics'])->name('ahu1022statistics');
        Route::get("ahu1032statistics", [Line2Controller::class,'ahu2statistics'])->name('ahu1032statistics');


        Route::get("autoclaveA2img", [Line2Controller::class,'autoclavea2img'])->name('autoclaveA2img');
        Route::get("autoclaveB2img", [Line2Controller::class,'autoclaveb2img'])->name('autoclaveB2img');
        Route::get("autoclavea2statistics", [Line2Controller::class,'statisticsA'])->name('autoclavea2statistics');
        Route::get("autoclaveb2statistics", [Line2Controller::class,'statisticsB'])->name('autoclaveb2statistics');
        Route::get("prefrom2imgmobile", [Line2Controller::class,'prefrom2imgmobile'])->name('prefrom2imgmobile');
        Route::get("blowing2imgmobile", [Line2Controller::class,'blowing2imgmobile'])->name('blowing2imgmobile');
        Route::get("blowing2img", [Line2Controller::class,'blowing2img'])->name('blowing2img');
        Route::get("blowing2statistics", [Line2Controller::class,'blowing2statistics'])->name('blowing2statistics');
        Route::get("filling2img", [Line2Controller::class,'filling2img'])->name('filling2img');
        Route::get("filling2statistics", [Line2Controller::class,'filling2statistics'])->name('filling2statistics');
        Route::get("visualinspek2img", [Line2Controller::class,'visualinspek2img'])->name('visualinspek2img');
        Route::get("visualinspek2statistics", [Line2Controller::class,'visualinspek2statistics'])->name('visualinspek2statistics');
        Route::get("packaging", [Line2Controller::class,'packaging2'])->name('packaging2');
    });

    Route::prefix("admin/line3")->group(function () {
        Route::get("bfs", [Line3Controller::class,'bfs'])->name('bfs');
        Route::get("autoclave", [Line3Controller::class,'autoclave3'])->name('autoclave3');
        Route::get("packaging", [Line3Controller::class,'packaging3'])->name('packaging3');
    });

    Route::prefix("admin/streaming")->group(function () {
        Route::get("streaming1", [StreamingController::class,'streaming1'])->name('streaming1');
        Route::get("streaming2", [StreamingController::class,'streaming2'])->name('streaming2');
        Route::get("streaming3", [StreamingController::class,'streaming3'])->name('streaming3');
    });

    Route::post('admin/productionPost/BatchInputFormPost',[batchController::class,'lineBatchPost'])->name('BatchInputFormPost');
    Route::delete('admin/productionPost/BatchInputFormPost',[batchController::class,'lineBatchDelete']);
    Route::post('admin/productionPost/formBlowingPost',[ProductionController::class,'blowingPost'])->name('formBlowingPost');
    Route::post('admin/productionPost/formFillingPost',[ProductionController::class,'fillingPost'])->name('formFillingPost');
    Route::post('admin/productionPost/formAutoclavebPost',[ProductionController::class,'autoclavebPost'])->name('formAutoclavebPost');
    Route::post('admin/productionPost/formAutoclaveaPost',[ProductionController::class,'autoclaveaPost'])->name('formAutoclaveaPost');
    Route::post('admin/productionPost/formVispekPost',[ProductionController::class,'vispekPost'])->name('formVispekPost');
    Route::post('admin/productionPost/formPackagingPost',[ProductionController::class,'packagingPost'])->name('formPackagingPost');
    Route::post('admin/productionPost/formDowntimePost',[ProductionController::class,'downtimePost'])->name('formDowntimePost');

    Route::prefix("admin/production/line1")->group(function () {
        Route::get('BatchInputForm1',[batchController::class,'line1Batch'])->name('BatchInputForm1');
        Route::get("formBlowing1", [ProductionController::class,'line1Blowing'])->name('formBlowing1');
        Route::get("formFilling1", [ProductionController::class,'line1Filling'])->name('formFilling1');
        Route::get("formAutoclaveb1", [ProductionController::class,'line1Autoclaveb'])->name('formAutoclaveb1');
        Route::get("downtimeC1", [ProductionController::class,'line1downtimec'])->name('downtimeC1');
        Route::get("downtimeF1", [ProductionController::class,'line1downtimef'])->name('downtimeF1');
        Route::get("formAutoclavea1", [ProductionController::class,'line1Autoclavea'])->name('formAutoclavea1');
        Route::get("formvisualInspect1", [ProductionController::class,'line1visualInspect'])->name('formvisualInspect1');
        Route::get("formpackaging1", [ProductionController::class,'line1packaging'])->name('formpackaging1');
    });

    Route::prefix("admin/production/line2")->group(function () {
        Route::get('BatchInputForm2',[batchController::class,'line2Batch'])->name('BatchInputForm2');
        Route::get("formBlowing2", [ProductionController::class,'line2Blowing'])->name('formBlowing2');
        Route::get("formFilling2", [ProductionController::class,'line2Filling'])->name('formFilling2');
        Route::get("formAutoclaveb2", [ProductionController::class,'line2Autoclaveb'])->name('formAutoclaveb2');
        Route::get("downtimeC2", [ProductionController::class,'line2downtimec'])->name('downtimeC2');
        Route::get("downtimeF2", [ProductionController::class,'line2downtimef'])->name('downtimeF2');
        Route::get("formAutoclavea2", [ProductionController::class,'line2Autoclavea'])->name('formAutoclavea2');
        Route::get("formvisualInspect2", [ProductionController::class,'line2visualInspect'])->name('formvisualInspect2');
        Route::get("formpackaging2", [ProductionController::class,'line2packaging'])->name('formpackaging2');
    });

    Route::prefix("admin/production/line3")->group(function () {
        Route::get('BatchInputForm3',[batchController::class,'line3Batch'])->name('BatchInputForm3');
        Route::get("formBlowing3", [ProductionController::class,'line3Blowing'])->name('formBlowing3');
        Route::get("formFilling3", [ProductionController::class,'line3Filling'])->name('formFilling3');
        Route::get("formAutoclaveb3", [ProductionController::class,'line3Autoclaveb'])->name('formAutoclaveb3');
        Route::get("downtimeC3", [ProductionController::class,'line3downtimec'])->name('downtimeC3');
        Route::get("downtimeF3", [ProductionController::class,'line3downtimef'])->name('downtimeF3');
        Route::get("formAutoclavea3", [ProductionController::class,'line3Autoclavea'])->name('formAutoclavea3');
        Route::get("formvisualInspect3", [ProductionController::class,'line3visualInspect'])->name('formvisualInspect3');
        Route::get("formpackaging3", [ProductionController::class,'line3packaging'])->name('formpackaging3');
    });

    Route::prefix("admin/production/line4")->group(function () {
        Route::get('BatchInputForm4',[batchController::class,'line4Batch'])->name('BatchInputForm4');
        Route::get("formBlowing4", [ProductionController::class,'line4Blowing'])->name('formBlowing4');
        Route::get("formFilling4", [ProductionController::class,'line4Filling'])->name('formFilling4');
        Route::get("formAutoclaveb4", [ProductionController::class,'line4Autoclaveb'])->name('formAutoclaveb4');
        Route::get("downtimeC4", [ProductionController::class,'line4downtimec'])->name('downtimeC4');
        Route::get("downtimeF4", [ProductionController::class,'line4downtimef'])->name('downtimeF4');
        Route::get("formAutoclavea4", [ProductionController::class,'line4Autoclavea'])->name('formAutoclavea4');
        Route::get("formvisualInspect4", [ProductionController::class,'line4visualInspect'])->name('formvisualInspect4');
        Route::get("formpackaging4", [ProductionController::class,'line4packaging'])->name('formpackaging4');
    });

    Route::prefix('user')->group(function (){
        Route::get('/dashboard', [HomeController::class,'dashboard'])->name('dashboard');
        Route::post('/template', [HomeController::class,'template'])->name('template-ATV');
//        Route::get('/template', [HomeController::class,'getTemplate'])->name('template-ATV');
        Route::get('/search', [SearchController::class, 'search'])->name('search');
        Route::get('/user', [HomeController::class,'user'])->name('user');
        Route::get('/profile-page', [HomeController::class,'profile'])->name('profile');
        Route::post("profile-update",[userManager::class,'updateProfile'])->name('profile-update');
        Route::post("profile-Delete",[userManager::class,'deleteProfile'])->name('profile-Delete');
        Route::post("profile-Delete",[userManager::class,'deleteProfile'])->name('profile-Delete');
        Route::get('/profile-setting', [HomeController::class,'setting'])->name('setting');
        Route::post('/profile-password-update', [userManager::class,'updatePassword'])->name('password-update');
        Route::get('/user-add', [HomeController::class,'userAdd'])->name('user-add');
        Route::post("user-add",[userManager::class,'postUser'])->name('user-post');
        Route::get('/data-manajer', [HomeController::class,'dataManajer'])->name('data-manajer');
        Route::get('/device-manager', [HomeController::class,'deviceManager'])->name('device-manager');
        Route::get('/device-add', [HomeController::class,'deviceAdd'])->name('device-add');
        Route::post('/device-add-post',[HomeController::class,'devicePost'])->name('device-add-post');
        Route::get('/device-edit',[HomeController::class,'deviceEdit'])->name('device-edit');
        Route::patch('/device-edit',[HomeController::class,'deviceEditPost'])->name('device-edit');
        Route::get('/machine-manager', [ProductionController::class,'machineManajer'])->name('machine-manager');
        Route::get('/machine-add', [ProductionController::class,'machineAdd'])->name('machine-add');
        Route::post('/machine-add', [ProductionController::class,'machinePost'])->name('machine-post');
        Route::get('/machine-edit', [ProductionController::class,'machineEdit'])->name('machine-edit');
        Route::post('/machine-edit', [ProductionController::class,'machineEditPost']);
        Route::delete('/machine-edit', [ProductionController::class,'machineEditDelete']);
        Route::delete('/machine-delete/{id}', [ProductionController::class,'machineDelete'])->name('machine-delete');
//        Route::post("user-delete",[userManager::class,'deleteUser'])->name('user-delete');
    });
});



