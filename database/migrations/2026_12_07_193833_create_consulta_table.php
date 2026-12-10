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
        Schema::create('consulta', function (Blueprint $table) {
            $table->id('id_consulta');

            // chave estrangeira USUARIO;
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')
                ->references('id_usuario')
                ->on('usuario')
                ->onDelete('restrict');

                // chave estrangeira ALERTA;
            $table->unsignedBigInteger('idAlerta');
            $table->foreign('idAlerta')
                ->references('id_alerta')
                ->on('alerta')
                ->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consulta');
    }
};
