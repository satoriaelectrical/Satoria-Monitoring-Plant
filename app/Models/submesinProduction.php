<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class submesinProduction extends Model
{
    use HasFactory;

    protected $table = "mch_submesin_production";

    protected $fillable = [
        'mesin_id', 'nama'
    ];

    public function mesin()
    {
        return $this->belongsTo(Mesin::class, 'mesin_id');
    }
}
