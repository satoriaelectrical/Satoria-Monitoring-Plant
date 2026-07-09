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
            Schema::create('batch_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->string('batch');
                $table->boolean('blowing')->default(false);
                $table->boolean('filling')->default(false);
                $table->boolean('autoclaveb')->default(false);
                $table->enum('formc',['submit','pending'])->default('pending');
                $table->bigInteger("hasilbaikc")->default(0);
                $table->boolean('autoclavea')->default(false);
                $table->boolean('visualinspect')->default(false);
                $table->boolean('packaging')->default(false);
                $table->enum('formf',['submit','pending'])->default('pending');
                $table->bigInteger("finishedgood")->default(0);
                $table->integer('totaldowntimef')->default(0);
                $table->integer('totaldowntimec')->default(0);
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("batch_production")) {
                return;
            }
            Schema::create('batch_production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->string('batch');
                $table->boolean('blowing')->default(false);
                $table->boolean('filling')->default(false);
                $table->boolean('autoclaveb')->default(false);
                $table->enum('formc',['submit','pending'])->default('pending');
                $table->bigInteger("hasilbaikc")->default(0);
                $table->boolean('autoclavea')->default(false);
                $table->boolean('visualinspect')->default(false);
                $table->boolean('packaging')->default(false);
                $table->enum('formf',['submit','pending'])->default('pending');
                $table->bigInteger("finishedgood")->default(0);
                $table->integer('totaldowntimef')->default(0);
                $table->integer('totaldowntimec')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("batch_production")) {
            return;
        }
        Schema::dropIfExists('batch_production');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];

        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
