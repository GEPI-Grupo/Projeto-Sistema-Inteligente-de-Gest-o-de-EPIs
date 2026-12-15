<?php 

use App\Models;
use App\Models\MovimentacaoEstoque;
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
        'obersavao'
    ]

    public function Epi() : BelongsTo 
    {
        return $this->belongsTo(movimentacao_estoque::class, 'idEpi')    
    }

    public
}