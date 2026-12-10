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
        Schema::create('associado', function (Blueprint $table) {
            $table->id('id_associado');

            // CHAVES ESTRANGEIRAS (2)
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')
                ->references('id_usuario')
                ->on('usuario')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('restrict');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('associado');
    }
};
