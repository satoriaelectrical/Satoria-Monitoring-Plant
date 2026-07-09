<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class visualinspectProduction extends Model
{
    use HasFactory;

    protected $table = "vispek_production";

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
        'partikelmelayang',
        'partikelmenempel',
        'partikellelehan',
        'penyok',
        'miring',
        'kotmir',
        'botolkuning',
        'botolcebol',
        'botoltipis',
        'botolbulat',
        'botolgembungsebelah',
        'botolgendut',
        'botolkotak',
        'leherpenyok',
        'botollebar',
        'TBB',
        'penyokpundak',
        'goresan',
        'goresdlm',
        'mataikanbtl',
        'mataikancapset',
        'bottom',
        'capsobek',
        'capkuning',
        'capmiring',
        'caplepas',
        'capembun',
        'hangerpatahlelehan',
        'hangerpatahringluar',
        'hangerpatahringdalam',
        'hkuning',
        'tanpahanger',
        'hangerhitam',
        'hpatahlidah',
        'volumelebih',
        'volumekurang',
        'buram',
        'relent',
        'skalatidakterbaca',
        'sealer',
        'pinbottommiring',
        'bocor',
        'capfiber',
        'blackspotcap',
        'sampleipc',
        'outputinchamber',
        'startlineclearance',
        'endlineclearance',
        'totallineclearance',
        'sampelqc',
        'note',
    ];
}
