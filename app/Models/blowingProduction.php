<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class blowingProduction extends Model
{
    protected $table = 'blowing_production';

    protected $fillable = ['line',
    'tanggal',
    'batch',
    'group',
    'shift',
    'start',
    'end',
    'total',
    'counterblow',
    'counterpreform',
    'rejectbotol',
    'rejectpreform',
    'sampelipc',
    'hasilbaik',
    'note',
        ];
}
