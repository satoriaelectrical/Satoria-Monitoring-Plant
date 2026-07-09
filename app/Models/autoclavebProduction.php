<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class autoclavebProduction extends Model
{
    use HasFactory;
    protected $table = 'autoclaveb_production';

    protected $fillable = [
        'line',
        'tanggal',
        'batch',
        'group',
        'shift',
        'start',
        'end',
        'total',
        'inputbotol',
        'rejectnocap',
        'rejectbocor',
        'rejectthermo',
        'rejectother',
        'outputmasukchamber',
        'note',
        'startlinecr',
        'endlinecr',
        'totallinecr',
        'waktu',
    ];
}
