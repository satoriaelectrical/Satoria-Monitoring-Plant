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
            Schema::create('mch_manager_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->char('class')->default('c');
                $table->string('area');
                $table->integer('totalsubmesin')->default(0);
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("mch_manager_production")) {
                return;
            }
            Schema::create('mch_manager_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->char('class')->default('c');
                $table->string('area');
                $table->integer('totalsubmesin')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("mch_manager_production")) {
            return;
        }
        Schema::dropIfExists('mch_manager_production');
    }
};
