<?php 

use App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Associado extends Model
{
    use HasFactory;

    
    protected $table = 'associado';
    protected $primaryKey = 'id_associado';

    protected $fillable = [
        'idUsuario',
        'idEpi',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario');
    }

    public function epi(): BelongsTo
    {
        return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
    }
}


