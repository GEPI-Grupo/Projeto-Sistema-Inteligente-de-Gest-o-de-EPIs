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
        Schema::create('usuario', function (Blueprint $table) {
            $table->id()->primary();
            $table->sting('nome_usuario', 100);
            $table->dateTime('data_nascimento');
            $table->string('senha')->unique;
            $table->string('e-mail');
            $table->string('cpf', 11)->unique;
            $table->string('tipo_usuario');
            $table->bolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usurio');
    }
};
