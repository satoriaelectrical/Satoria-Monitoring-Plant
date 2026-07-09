<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class autoclaveaProduction extends Model
{
    use HasFactory;
    protected $table = 'autoclavea_production';
    protected $fillable = [
        'line',
        'tanggal',
        'batch',
        'group',
        'shift',
        'start',
        'end',
        'total',
        "inputbotol",
        'rejecthangerpatahring',
        'rejecthangerpatahlidah',
        'rejecthangerpatahlelehan',
        'rejectbocor',
        'sampelipc',
        'outputmasukvispek',
        'startlineclearence',
        'note',
        'endlineclearence',
        'totallineclearence',
    ];
}
