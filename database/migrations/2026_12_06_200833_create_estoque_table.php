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
        Schema::create('estoque', function (Blueprint $table) {
            $table->id('id_estoque');

            
            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('restrict');
   
            $table->unsignedBigInteger('idFornecedor')->nullable();
            $table->foreign('idFornecedor')
                ->references('id_fornecedor')
                ->on('fornecedor')
                ->onDelete('restrict');

            $table->integer('quantidade_disponivel');
            $table->integer('quantidade_minima');
            $table->string('localizacao', 100);
            $table->timestamps();
        });
    }

 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoque');
    }
};
