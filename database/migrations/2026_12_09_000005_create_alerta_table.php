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
        Schema::create('alerta', function (Blueprint $table) {
            $table->id('id_alerta');
            
            $table->unsignedBigInteger('idEpi');
            $table->foreign('idEpi')
                ->references('id_epi')
                ->on('epi')
                ->onDelete('restrict');

            $table->string('tipo_alerta', 50);
            $table->string('descricao_alerta' ,500);
            $table->datetime('data_emissao');
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alerta');
    }
};
