<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Epi extends Model
{
    protected $table = 'epi';
    protected $primaryKey = 'id';
    public $timestamps = True;
    protected $fillable = [
        'idEstoque',
        'idAlerta',
        'idPedidoTroca',
        'nome',
        'descricao',
        'vida_util',
        'data_fabricacao',
    ];

    protected $casts = [
        'data_fabricacao' => 'datetime',
    ];


    public function estoque()
    {
        return $this->belongsTo(Estoque::class, 'idEstoque', 'id_estoque');
    }

 
    public function alerta()
    {
        return $this->belongsTo(Alerta::class, 'idAlerta', 'id_alerta');
    }


    public function pedidoTroca()
    {
        return $this->belongsTo(PedidoTroca::class, 'idPedidoTroca', 'id_pedido_troca');
    }

}

