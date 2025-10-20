<?php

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
        Schema::table('computations', function (Blueprint $table) {
            $table->enum('status', ['disponible','asignado'])
                  ->default('disponible')
                  ->after('type')
                  ->index();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('computations', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
