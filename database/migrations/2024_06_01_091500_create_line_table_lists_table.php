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
            Schema::create('line_table_lists', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->string('device');
                $table->unique("device");
//                $table->string('link');
                $table->string('tableName');
                $table->enum('savedata',['always','trigger'])->default('always');
                $table->string('variable')->nullable();
                $table->boolean("status")->nullable()->default(0);
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("line_table_lists")) {
                return;
            }
            Schema::create('line_table_lists', function (Blueprint $table) {
                $table->id();
                $table->string('line');
                $table->string("device");
                $table->unique("device");
//                $table->string('link');
                $table->string('tableName');
                $table->enum('savedata',['always','trigger'])->default('always');
                $table->string('variable')->nullable();
                $table->boolean("status")->nullable()->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("line_table_lists")) {
            return;
        }
        Schema::dropIfExists('line_table_lists');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];

        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
