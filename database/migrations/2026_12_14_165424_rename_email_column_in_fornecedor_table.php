<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fornecedor', function (Blueprint $table) {
            $table->renameColumn('e-mail', 'email');
        });
    }

    public function down(): void
    {
        Schema::table('fornecedor', function (Blueprint $table) {
            $table->renameColumn('email', 'e-mail');
        });
    }
};