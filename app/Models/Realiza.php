<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Realiza extends Model

{
    use HasFactory;

    protected $table = 'realiza';
    protected $primaryKey= 'id_realiza';

    protected $fillable = [
        'idPedidoTroca',
        'idusuario',
    ];

    public function pedidoTroca(): BelongsTo
{
    return $this->belongsTo(pedidoTroca::class, 'idpedidoTroca', 'id_pedido_troca');
}

    public function usuario(): Belongsto
{
    return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario');
}

}