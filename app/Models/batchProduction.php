<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class batchProduction extends Model
{
    use HasFactory;
    protected $table = 'batch_production';
    protected $fillable = [
        'line',
        'batch',
        'blowing',
        'filling',
        'autoclaveb',
        'formc',
        'autoclavea',
        'visualinspect',
        'totaldowntimef',
        'totaldowntimec',
        'packaging',
        '',
        'formf',
    ];
}
