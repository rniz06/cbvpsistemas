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
        Schema::table('CCA_servicios_existentes', function (Blueprint $table) {
            $table->foreignId('acontecimiento_id')->after('estado_id')->nullable()->constrained('CCA_servicios_existentes', 'id_servicio_existente')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('CCA_servicios_existentes', function (Blueprint $table) {
            $table->dropForeign(['acontecimiento_id']);
            $table->dropColumn('acontecimiento_id');
        });
    }
};
