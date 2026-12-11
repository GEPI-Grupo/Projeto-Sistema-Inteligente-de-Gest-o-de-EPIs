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
        Schema::create('entrega', function (Blueprint $table) {
            $table->id('id_entrega');

            // CHAVES ESTRANGEIRAS (1)
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')
                  ->references('id_usuario')
                  ->on('usuario')
                  ->onDelete('restrict');
            $table->timestamps();

            $table->dateTime('data_entrega');
            $table->boolean('confirmacao')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entrega');
    }
};
