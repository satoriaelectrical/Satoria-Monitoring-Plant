<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lineTableList extends Model
{
    protected $table = "line_table_lists";
    protected $fillable = [
        "line",
        "savedata", "variable",
        "device",
        "tableName",
        'status',
    ];
}
