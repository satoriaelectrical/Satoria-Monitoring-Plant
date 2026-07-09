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
            Schema::create('downtime_Production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->date('tanggal');
                $table->integer('batch')->unique();
                $table->char('group',1);
                $table->integer('shift');
                $table->time('start');
                $table->time('end');
                $table->time('durasitotal')->nullable();
                $table->string('bagian');
                $table->string('planned_unplanned');
                $table->string('area');
                $table->string('submesin');
                $table->string('kasus');
                $table->enum('downtime',['f','c']);
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("downtime_Production")) {
                return;
            }
            Schema::create('downtime_Production', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->date('tanggal');
                $table->integer('batch');
                $table->char('group',1);
                $table->integer('shift');
                $table->time('start');
                $table->time('end');
                $table->time('durasitotal')->nullable();
                $table->string('bagian');
                $table->string('planned_unplanned');
                $table->string('area');
                $table->string('submesin');
                $table->string('kasus');
                $table->enum('downtime',['f','c']);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("downtime_Production")) {
            return;
        }
        Schema::dropIfExists('downtime_Production');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];

        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
