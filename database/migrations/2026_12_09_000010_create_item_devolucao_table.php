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
        Schema::create('item_devolucao', function (Blueprint $table) {
            $table->id('id_item_devolucao');

            $table->unsignedBigInteger('idDevolucao');
            $table->foreign('idDevolucao')
                ->references('id_devolucao')
                ->on('devolucao')
                ->onDelete('restrict');

            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('restrict');

            $table->integer('quantidade');
            $table->string('condicao', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_devolucao');
    }
};
