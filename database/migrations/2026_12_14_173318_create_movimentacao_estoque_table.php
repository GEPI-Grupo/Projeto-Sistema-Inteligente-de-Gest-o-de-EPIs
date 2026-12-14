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
        Schema::create('movimentacao_estoque', function (Blueprint $table) {
            $table->id('id_movimentacao');

            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('cascade');

            $table->unsignedBigInteger('idUsuario')->nullable();
            $table->foreign('idUsuario')
                ->references('id_usuario')
                ->on('usuario')
                ->onDelete('set null');

            $table->enum('tipo_movimentacao', ['Abastecimento', 'Entrega', 'Devolução', 'Troca']);
            $table->integer('quantidade');
            $table->date('data_movimentacao');
            $table->date('validade')->nullable();
            $table->string('local_entrega', 100)->nullable();
            $table->text('observacao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacao_estoque');
    }
};