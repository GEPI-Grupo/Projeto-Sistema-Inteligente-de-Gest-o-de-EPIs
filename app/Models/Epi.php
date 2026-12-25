<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Epi extends Model
{
    use HasFactory;

    protected $table = 'epi';
    protected $primaryKey = 'id_epi';
    public $timestamps = true;

    protected $fillable = [
        'nome',
        'descricao',
        'vida_util',
        'data_fabricacao',
    ];

    protected $casts = [
        'data_fabricacao' => 'datetime',
    ];

    public function estoques(): HasMany
    {
        return $this->hasMany(Estoque::class, 'idEpi', 'id_epi');
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(Alerta::class, 'idEpi', 'id_epi');
    }

    public function pedidosTroca(): HasMany
    {
        return $this->hasMany(PedidoTroca::class, 'idEpi', 'id_epi');
    }
    public function estoque()
    {
        return $this->hasOne(Estoque::class, 'idEpi', 'id_epi');
    }
}
