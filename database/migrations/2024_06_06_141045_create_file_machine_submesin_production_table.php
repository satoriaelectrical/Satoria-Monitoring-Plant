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
            Schema::create('mch_submesin_production', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('mesin_id')->unsigned();
                $table->foreign('mesin_id')->references('id')->on('mch_manager_production')->onDelete('cascade');
                $table->string('nama');
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("mch_submesin_production")) {
                return;
            }
            Schema::create('mch_submesin_production', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('mesin_id')->unsigned();
                $table->foreign('mesin_id')->references('id')->on('mch_manager_production')->onDelete('cascade');
                $table->string('nama');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("mch_submesin_production")) {
            return;
        }
        Schema::dropIfExists('mch_submesin_production');
    }
};
