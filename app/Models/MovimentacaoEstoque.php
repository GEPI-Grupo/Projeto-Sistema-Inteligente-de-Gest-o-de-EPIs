<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimentacaoEstoque extends Model
{
    use HasFactory;

    protected $table = 'movimentacao_estoque';
    protected $primaryKey = 'id_movimentacao';

    protected $fillable = [
        'idEpi',
        'idUsuario',
        'tipo_movimentacao',
        'quantidade',
        'data_movimentacao',
        'validade',
        'local_entrega',
        'observacao',
    ];

    protected $casts = [
        'quantidade'        => 'integer',
        'data_movimentacao' => 'date',
        'validade'          => 'date',
    ];

    public function epi(): BelongsTo
    {
        return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario');
    }
}