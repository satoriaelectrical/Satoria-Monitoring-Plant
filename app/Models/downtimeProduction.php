<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class downtimeProduction extends Model
{
    use HasFactory;

    protected $table = "downtime_Production";
    protected $fillable = ["line",
    "tanggal",
    "batch",
    "group",
    "shift",
    "start",
    "end",
    "durasitotal",
    "bagian",
    "planned_unplanned",
    "area",
    "submesin",
    "kasus",
    "downtime",
        ];
}
