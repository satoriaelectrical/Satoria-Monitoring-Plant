<?php

namespace App\Http\Controllers;

use App\Models\lineTableList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class telegramNotifier extends Controller
{
    public static function botDaily()
    {
        Artisan::call("bot:infoDaily line2_MCHvisualinspec");
        $logFile = storage_path('logs/laravel.log');

        if (file_exists($logFile) && is_writable($logFile)) {
            unlink($logFile);
        }
    }
}
