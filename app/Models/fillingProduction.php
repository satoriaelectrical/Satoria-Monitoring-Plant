<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fillingProduction extends Model
{
    use HasFactory;
    protected $table = 'filling_production';

    protected $fillable =[
        'line',
        'tanggal',
        'batch',
        'group',
        'shift',
        'start',
        'end',
        'total',
        'counterfilling',
        'rejectnocap',
        'rejectbocor',
        'rejectother',
        'sampelipc',
        'hasilbaik',
        'note',
    ];
}
