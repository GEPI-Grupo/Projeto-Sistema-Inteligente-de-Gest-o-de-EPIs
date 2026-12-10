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

            //colunas tabela
            $table->string('nome', 100);
            $table->string('descricao', 300);
            $table->string('vida_util', 100);
            $table->datetime('data_fabricacao');
            $table->timestamps();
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
