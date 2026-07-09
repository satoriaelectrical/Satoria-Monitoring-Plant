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
            Schema::create('line2_MCHvisualinspect', function (Blueprint $table) {
                $table->id();
                $table->string('device');
                $table->mediumText('data');
                $table->boolean("reset")->default(false)->nullable();
                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("line2_MCHvisualinspect")) {
                return;
            }
            Schema::create('line2_MCHvisualinspect', function (Blueprint $table) {
                $table->id();
                $table->string('device');
                $table->mediumText('data');
                $table->boolean("reset")->default(false)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("line2_MCHvisualinspect")) {
            return;
        }
        Schema::dropIfExists('line2_MCHvisualinspect');
    }

    protected function isFresh(): bool
    {
        // Get the command line arguments
        $args = $_SERVER['argv'] ?? [];
        return app()->runningInConsole() && app()->runningInConsole() && in_array('--fresh', $args);
    }
};
