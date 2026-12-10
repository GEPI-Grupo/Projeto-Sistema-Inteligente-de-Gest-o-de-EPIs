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
        Schema::create('compoe', function (Blueprint $table) {
            $table->id('id_compoe');

            // CHAVES ESTRANGEIRAS (2)
            $table->unsignedBigInteger('id_entrega');
            $table->foreign('id_entrega')
                  ->references('id_entrega')
                  ->on('entrega')
                  ->onDelete('restrict');

            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                   ->references('id_epi')
                   ->on('epi')
                   ->onDelete('restrict');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compoe');
    }
};
