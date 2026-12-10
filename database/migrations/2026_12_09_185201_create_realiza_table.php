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
        Schema::create('realiza', function (Blueprint $table) {
            $table->id('id_realiza');

            // CHAVES ESTRANGEIRAS (2)
            $table->unsignedBigInteger('idPedidoTroca');
            $table->foreign('idPedidoTroca')
                ->references('id_pedido_troca')
                ->on('Pedido-de-Troca')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idUsuario'); // Cria a coluna
            $table->foreign('idUsuario') // Nome da coluna estrangeira
                ->references('id_usuario') // ID da chave estrangeira
                ->on('usuario') // Nome da tabela
                ->onDelete('restrict'); // Segurança em caso de exclusão
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('realiza');
    }
};
