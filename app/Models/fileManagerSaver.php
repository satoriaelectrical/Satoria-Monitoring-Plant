<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class fileManagerSaver extends Model
{
    protected $fillable = [
        'idName',
        'mch',
      'end',
      'start',
      'status',
        'format',
      'file',
      'link'
    ];
}
