<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mesinProduction extends Model
{
    use HasFactory;

    protected $table = "mch_manager_production";

    protected $fillable = [
        'line', 'area','class', 'totalsubmesin'
    ];

    public function subMesins(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(submesinProduction::class, 'mesin_id');
    }
}
