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
        Schema::create('fornece', function (Blueprint $table) {
            $table->id('id_fornece');

            // CHAVES ESTRANGEIRAS (2)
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fornece');
    }
};
