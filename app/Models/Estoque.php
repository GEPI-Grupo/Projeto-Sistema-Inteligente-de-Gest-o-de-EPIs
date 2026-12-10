<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    use HasFactory;

    protected $table = 'estoque';

    protected $primaryKey = 'id_estoque';

    protected $fillable = [
        'idEpi',
        'quantidade_disponível',
        'quantidade_minima',
        'localizacao',
    ];
    protected $casts = [
        'quantidade_disponivel' => 'integer',
        'quantidade_minima' => 'integer',

    ];

    public function epi(): BelonsgTo
    {
    return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
    }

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