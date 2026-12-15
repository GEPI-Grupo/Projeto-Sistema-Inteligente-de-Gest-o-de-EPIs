<?php 

use App\Models;
use App\Models\Epi;
use App\Models\MovimentacaoEstoque;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class movimentacao_estoque extends Model
{
    use HasFactory;

    protected $table = 'movimentacao_estoque';
    protected $primarykey = 'id_movimentacao_estoque';
    protected $fillable = [
        'idEpi',
        'idusuario',
        'tipo_movimentacao',
        'quantidade',
        'data_movimentacao',
        'validade',
        'local_entrega',
        'obersavao',
    ]
    protected $casts = [
        'quantidade' => 'integer',
        'data_movimentacao' => 'datetime',
        'validade' => 'datetime',
    ] 

    public function Epi(): BelongsTo 
    {
        return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');    
    }

    public function Usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario');
    }
} 
