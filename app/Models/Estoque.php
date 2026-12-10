<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    //
}
        // Schema::create('estoque', function (Blueprint $table) {
        //     $table->id('id_estoque');
        //     $table->unsignedBigInteger('idEpi');
        //     $table->foreign('idEpi')
        //         ->references('id_epi')
        //         ->on('epi')
        //         ->onDelete('restrict');
        //     $table->integer('quantidade_disponivel');
        //     $table->integer('quantidade_minima');
        //     $table->string('localizacao', 100);
        //     $table->timestamps();
        // });