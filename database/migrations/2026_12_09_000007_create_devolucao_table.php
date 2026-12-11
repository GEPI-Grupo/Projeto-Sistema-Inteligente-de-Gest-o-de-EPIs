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
        Schema::create('devolucao', function (Blueprint $table) {
            $table->id('id_devolucao');

            //Chave Estrangeira Usuario(1)
            $table->unsignedBigInteger('idUsuario');
            $table->foreign('idUsuario')
                ->references('id_usuario')
                ->on('usuario')
                ->onDelete('restrict');

            $table->dateTime('data_devolucao');
            $table->integer('quantidade');
            $table->string('condicao', 50);
            $table->string('observacao', 150)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devolucao');
    }
};
