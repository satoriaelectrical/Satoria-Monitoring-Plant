<?php

use App\Http\Controllers\Utils;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        if (Utils::isFresh()) {
            Schema::create('telegraph_bots', function (Blueprint $table) {
                $table->id();
                $table->string('token')->unique();
                $table->string('name')->nullable();

                $table->timestamps();
            });
        } else {
            if(Schema::hasTable("telegraph_bots")) {
                return;
            }
            Schema::create('telegraph_bots', function (Blueprint $table) {
                $table->id();
                $table->string('token')->unique();
                $table->string('name')->nullable();

                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasTable("telegraph_bots")) {
            return;
        }
        Schema::dropIfExists('telegraph_bots');
    }
};
