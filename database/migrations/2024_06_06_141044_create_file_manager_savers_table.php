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
            Schema::create('file_manager_savers', function (Blueprint $table) {
                $table->id();
                $table->string('file');
                $table->date('start');
                $table->date('end');
                $table->string('creator');
                $table->string('tableName')->nullable();
                $table->string('mch');
                $table->enum('format',['pdf','csv','xlsx']);
                $table->enum('status',["0","1","2","3"])->default(0);
                $table->string('link')->nullable();
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("file_manager_savers")) {
                return;
            }
            Schema::create('file_manager_savers', function (Blueprint $table) {
                $table->id();
                $table->string('file');
                $table->date('start');
                $table->date('end');
                $table->string('creator');
                $table->string('tableName')->nullable();
                $table->string('mch');
                $table->string('idName')->nullable();
                $table->enum('format',['pdf','csv','xlsx']);
                $table->enum('status',["0","1","2","3"])->default(0);
                $table->string('link')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("file_manager_savers")) {
            return;
        }
        Schema::dropIfExists('file_manager_savers');
    }
};
