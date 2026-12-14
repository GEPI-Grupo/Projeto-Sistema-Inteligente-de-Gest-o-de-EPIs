<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Estoque extends Model
{
    use HasFactory;

    protected $table = 'estoque';
    protected $primaryKey = 'id_estoque';

    protected $fillable = [
        'idEpi',
        'idFornecedor',
        'quantidade_disponivel',
        'quantidade_minima',
        'localizacao',
    ];

    protected $casts = [
        'quantidade_disponivel' => 'integer',
        'quantidade_minima'     => 'integer',
    ];

    public function epi(): BelongsTo
    {
        return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
    }

    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Fornecedor::class, 'idFornecedor', 'id_fornecedor');
    }

    // Calcula automaticamente a situação para os cards e tabela
    public function getSituacaoAttribute(): string
    {
        if ($this->quantidade_disponivel <= 0) {
            return 'Esgotado';
        }
        if ($this->quantidade_disponivel <= $this->quantidade_minima) {
            return 'Abaixo';
        }
        return 'Disponivel';
    }
}