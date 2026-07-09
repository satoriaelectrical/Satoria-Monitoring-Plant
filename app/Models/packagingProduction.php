<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class packagingProduction extends Model
{
    use HasFactory;
    protected $table = 'packaging_production';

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
        'rejectcpsobek',
        'rejectbocor',
        'rejectgoresan',
        'rejectlain2',
        'sampelipc',
        'finishedgood',
        'startlineclearance',
        'endlineclearance',
        'totallineclearance',
        'note',
    ];
}
