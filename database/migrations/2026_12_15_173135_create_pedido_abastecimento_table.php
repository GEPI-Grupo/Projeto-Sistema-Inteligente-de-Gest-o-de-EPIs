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
        Schema::create('pedido_abastecimento', function (Blueprint $table) {
            $table->id('id_pedido_abastecimento');

            $table->unsignedBigInteger('idFornecedor');
            $table->foreign('idFornecedor')
                ->references('id_fornecedor')
                ->on('fornecedor')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('restrict');

            $table->integer('quantidade');
            $table->date('data_limite');
            $table->string('local_entrega', 100);
            $table->string('status', 30)->default('Pendente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedido_abastecimento');
    }
};
