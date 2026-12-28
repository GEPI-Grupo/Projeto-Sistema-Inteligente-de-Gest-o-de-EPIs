<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item_Devolucao extends Model
{
    use HasFactory;

    protected $table = 'item_devolucao';
    protected $primaryKey = 'id_item_devolucao';

    protected $fillable = [
        'idDevolucao',
        'idEpi',
        'quantidade',
        'condicao',
    ];
    protected $casts = [
        "quantidade" => 'integer',
    ];

    public function devolucao(): BelongsTo
{
    return $this ->belongsTo(Devolucao::class, 'idDevolucao', 'id_devolucao');
}

public function epi():  BelongsTo
{
    return $this->belongsTo(Epi::class, 'idEpi', "id_epi"); 
}

}