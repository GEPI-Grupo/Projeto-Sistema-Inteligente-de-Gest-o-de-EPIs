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
            $table->id();
            $table->string('nome_usuario', 100);
            $table->date('data_nascimento');
            $table->string('senha')->unique();
            $table->string('email')->unique();
            $table->string('cpf', 11)->unique();
            $table->enum('tipo_usuario', ['adm', 'funcionario','rge'])->default('geral');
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