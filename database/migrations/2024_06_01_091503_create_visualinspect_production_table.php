<?php

use App\Http\Controllers\Utils;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Utils::isFresh()) {
            Schema::create('vispek_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->date('tanggal');
                $table->integer('batch')->unique();
                $table->char('group',1);
                $table->integer('shift');
                $table->time('start');
                $table->time('end');
                $table->time('total');
                $table->integer('inputbotol')->nullable();
                $table->integer('partikelmelayang')->nullable();
                $table->integer('partikelmenempel')->nullable();
                $table->integer('partikellelehan')->nullable();
                $table->integer('penyok')->nullable();
                $table->integer('miring')->nullable();
                $table->integer('kotmir')->nullable();
                $table->integer('botolkuning')->nullable();
                $table->integer('botolcebol')->nullable();
                $table->integer('botoltipis')->nullable();
                $table->integer('botolbulat')->nullable();
                $table->integer('botolgembungsebelah')->nullable();
                $table->integer('botolgendut')->nullable();
                $table->integer('botolkotak')->nullable();
                $table->integer('leherpenyok')->nullable();
                $table->integer('botollebar')->nullable();
                $table->integer('TBB')->nullable();
                $table->integer('penyokpundak')->nullable();
                $table->integer('goresan')->nullable();
                $table->integer('goresdlm')->nullable();
                $table->integer('mataikanbtl')->nullable();
                $table->integer('mataikancapset')->nullable();
                $table->integer('bottom')->nullable();
                $table->integer('capsobek')->nullable();
                $table->integer('capkuning')->nullable();
                $table->integer('capmiring')->nullable();
                $table->integer('caplepas')->nullable();
                $table->integer('capembun')->nullable();
                $table->integer('hangerpatahlelehan')->nullable();
                $table->integer('hangerpatahringluar')->nullable();
                $table->integer('hangerpatahringdalam')->nullable();
                $table->integer('hkuning')->nullable();
                $table->integer('tanpahanger')->nullable();
                $table->integer('hangerhitam')->nullable();
                $table->integer('hpatahlidah')->nullable();
                $table->integer('volumelebih')->nullable();
                $table->integer('volumekurang')->nullable();
                $table->integer('buram')->nullable();
                $table->integer('relent')->nullable();
                $table->integer('skalatidakterbaca')->nullable();
                $table->integer('sealer')->nullable();
                $table->integer('pinbottommiring')->nullable();
                $table->integer('bocor')->nullable();
                $table->integer('capfiber')->nullable();
                $table->integer('blackspotcap')->nullable();
                $table->integer('sampleipc');
                $table->integer('outputinchamber')->nullable();
                $table->time('startlineclearance');
                $table->time('endlineclearance');
                $table->time('totallineclearance')->nullable();
                $table->integer('sampelqc')->nullable();
                $table->string('note')->nullable();
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("vispek_production")) {
                return;
            }
            Schema::create('vispek_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->date('tanggal');
                $table->integer('batch')->unique();
                $table->char('group',1);
                $table->integer('shift');
                $table->time('start');
                $table->time('end');
                $table->time('total');
                $table->integer('inputbotol')->nullable();
                $table->integer('partikelmelayang')->nullable();
                $table->integer('partikelmenempel')->nullable();
                $table->integer('partikellelehan')->nullable();
                $table->integer('penyok')->nullable();
                $table->integer('miring')->nullable();
                $table->integer('kotmir')->nullable();
                $table->integer('botolkuning')->nullable();
                $table->integer('botolcebol')->nullable();
                $table->integer('botoltipis')->nullable();
                $table->integer('botolbulat')->nullable();
                $table->integer('botolgembungsebelah')->nullable();
                $table->integer('botolgendut')->nullable();
                $table->integer('botolkotak')->nullable();
                $table->integer('leherpenyok')->nullable();
                $table->integer('botollebar')->nullable();
                $table->integer('TBB')->nullable();
                $table->integer('penyokpundak')->nullable();
                $table->integer('goresan')->nullable();
                $table->integer('goresdlm')->nullable();
                $table->integer('mataikanbtl')->nullable();
                $table->integer('mataikancapset')->nullable();
                $table->integer('bottom')->nullable();
                $table->integer('capsobek')->nullable();
                $table->integer('capkuning')->nullable();
                $table->integer('capmiring')->nullable();
                $table->integer('caplepas')->nullable();
                $table->integer('capembun')->nullable();
                $table->integer('hangerpatahlelehan')->nullable();
                $table->integer('hangerpatahringluar')->nullable();
                $table->integer('hangerpatahringdalam')->nullable();
                $table->integer('hkuning')->nullable();
                $table->integer('tanpahanger')->nullable();
                $table->integer('hangerhitam')->nullable();
                $table->integer('hpatahlidah')->nullable();
                $table->integer('volumelebih')->nullable();
                $table->integer('volumekurang')->nullable();
                $table->integer('buram')->nullable();
                $table->integer('relent')->nullable();
                $table->integer('skalatidakterbaca')->nullable();
                $table->integer('sealer')->nullable();
                $table->integer('pinbottommiring')->nullable();
                $table->integer('bocor')->nullable();
                $table->integer('capfiber')->nullable();
                $table->integer('blackspotcap')->nullable();
                $table->integer('sampleipc');
                $table->integer('outputinchamber')->nullable();
                $table->time('startlineclearance');
                $table->time('endlineclearance');
                $table->time('totallineclearance')->nullable();
                $table->integer('sampelqc')->nullable();
                $table->string('note')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("vispek_production")) {
            return;
        }
        Schema::dropIfExists('vispek_production');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];

        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
