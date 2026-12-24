<?php

namespace App\Models;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pedido_Troca extends Model
{
    use HasFactory;

    protected $table = 'pedido_troca';
    protected $primaryKey = 'id_pedido_troca';

    protected $fillable = [
        'idUsusario',
        'idEpi',
        'data_solicitacao',
        'motivo',
        'status',
    ];

    protected $casts = [
        'data_solicitacao' => 'datatime'
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsusario', 'id_usuario');
    }
}