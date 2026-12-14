<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    protected $fillable = [
        'nome',
        'data_nascimento',
        'senha',
        'email',
        'cpf',
        'tipo_usuario',
        'cargo',
        'setor',
        'status',
    ];
    protected $hidden = [
        'senha',
    ];

    protected function casts(): array
    {
        return [
            'senha' => 'hashed',
        ];
    }
}
?>