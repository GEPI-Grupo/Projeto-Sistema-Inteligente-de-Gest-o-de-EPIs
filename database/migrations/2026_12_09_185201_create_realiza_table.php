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

            $table->unsignedBigInteger('idTroca');
            $table->foreign('idTroca')
                    ->references('id_usuario')
                    ->on('usuario') 
                    ->onDelete('restrict');

            $table->usingedBigInteger('idFuncionario') //Criar a tabela
            $table->foreign('idFuncionario') //nome da coluna estrangeira
                  ->references('id_usuario') //id da chave estrangeira
                  ->on('usuario') //nome da tabela
                  ->onDelete('restrict'); // segurança em caso de exlusão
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
