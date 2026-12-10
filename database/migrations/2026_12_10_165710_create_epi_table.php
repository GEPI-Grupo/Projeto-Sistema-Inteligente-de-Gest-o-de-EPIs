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
        Schema::create('epi', function (Blueprint $table) {
            $table->id('id_epi');

            // CHAVES ESTRANGEIRAS (3)
            $table->unsignedBigInteger('idEstoque');
            $table->foreign('idEstoque')
                ->references('id_estoque')
                ->on('estoque')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idAlerta');
            $table->foreign('idAlerta')
                ->references('id_alerta')
                ->on('alerta')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idPedidoTroca');
            $table->foreign('idPedidoTroca')
                ->references('id_pedido_troca')
                ->on('Pedido-de-Troca')
                ->onDelete('restrict');

            //colunas tabela
            $table->string('nome', 100);
            $table->string('descricao', 300);
            $table->string('vida_util', 100);
            $table->datetime('data_fabricacao');
            $table->$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epi');
    }
};
