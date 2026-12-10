<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'nome_usuario',
        'email',
        'cpf',
        'data_nascimento',
        'senha',
        'tipo_usuario',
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