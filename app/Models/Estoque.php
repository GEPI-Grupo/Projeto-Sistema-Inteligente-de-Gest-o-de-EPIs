<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Estoque extends Model
{
    use HasFactory;

    protected $table = 'estoque';

    protected $primaryKey = 'id_estoque';

    protected $fillable = [
        'idEpi',
        'quantidade_disponivel',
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

    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Fornecedor::class, 'idFornecedor', 'id_fornecedor');
    }

}
