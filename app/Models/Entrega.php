<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entrega extends Model
{
    use HasFactory;

    protected $table = 'entrega';
    protected $primaryKey = 'id_entrega';

    protected $fillable = [
        'idUsuario',
        'data_entrega',
        'confirmacao',
    ];

    protected $casts = [
        'data_entrega' => 'datatime',
        'confirmacao' => 'boolean',
    ];

        public function usuario(): BelongsTo
        {
            return $this->belongsTo (Usuario::class, 'idUsuario', 'id_usuario');
        }
}