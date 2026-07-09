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
            Schema::create('packaging_production', function (Blueprint $table) {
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
                $table->integer('rejectcpsobek')->nullable();
                $table->integer('rejectbocor')->nullable();
                $table->integer('rejectgoresan')->nullable();
                $table->integer('rejectlain2')->nullable();
                $table->integer('sampelipc');
                $table->integer('finishedgood')->nullable();
                $table->time('startlineclearance');
                $table->time('endlineclearance');
                $table->time('totallineclearance')->nullable();
                $table->string('note')->nullable();
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("packaging_production")) {
                return;
            }
            Schema::create('packaging_production', function (Blueprint $table) {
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
                $table->integer('rejectcpsobek')->nullable();
                $table->integer('rejectbocor')->nullable();
                $table->integer('rejectgoresan')->nullable();
                $table->integer('rejectlain2')->nullable();
                $table->integer('sampelipc');
                $table->integer('finishedgood')->nullable();
                $table->time('startlineclearance');
                $table->time('endlineclearance');
                $table->time('totallineclearance')->nullable();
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
        if(Schema::hasTable("packaging_production")) {
            return;
        }
        Schema::dropIfExists('packaging_production');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];

        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
