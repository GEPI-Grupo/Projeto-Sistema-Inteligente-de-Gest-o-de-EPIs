<?php

use App\Models\Usuario;
use Illuminate\Database\Elloquent\Attributes\HasFactory;
use Illuminate\Database\Elloquent\Model;
use Illuminate\Database\Elloquent\Relations\BelongsTo;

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
        'confrimacao' => 'boolean',
    ]

        public function usuario(): BelongsTo
        {
            return $this->belongsTo (Usuario::class, 'idUsuario', 'id_ususario');
        }
}