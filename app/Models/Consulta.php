<?php

use App\Models;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\DataBase\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Consulta extends Model
{
    use HasFactory;

    protected $table = 'consulta';
    protected $primaryKey = 'id_consulta';

    protected $fillable = [
        'idUsuario',
        'idAlerta',
    ];

    public function usuario(): BelongsTo
{
    return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario');
}

    public function alerta(): BelongsTo
{
    return $this->belongsTo(Alerta::class, 'idAlerta', 'id_alerta');
}
}