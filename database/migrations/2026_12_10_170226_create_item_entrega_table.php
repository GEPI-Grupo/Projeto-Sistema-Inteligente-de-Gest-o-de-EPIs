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
        Schema::create('item_entrega', function (Blueprint $table) {
            $table->id('id_item');

            $table->unsignedBigInteger('idEntrega');
            $table->foreign('idEntrega')
                ->references('id_entrega')
                ->on('entrega')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idDevolucao');
            $table->foreign('idDevolucao')
                ->references('id_devolucao')
                ->on('devolucao')
                ->onDelete('restrict');

            $table->integer('quantidade');
            $table->string('observacao', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_entrega');
    }
};
