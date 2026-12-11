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
            $table->id('id_usuario');
            $table->string('nome', 100);
            $table->date('data_nascimento');
            $table->string('senha')->unique();
            $table->string('email')->unique();
            $table->string('cpf', 11)->unique();
            $table->enum('tipo_usuario', ['adm', 'funcionario', 'rge'])->default('funcionario');
            $table->string('cargo', 100)->nullable();
            $table->string('setor', 100)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};