<?php 

namespace App\Models;

use App\Model\Item_Devolucao;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devolucao extends Model 
{
    use HasFactory;

    protected $table = 'devolucao';
    protected $primaryKey = 'id_devolucao';

    protected $fillable = [
        'idUsusario',
        'data_devolucao',
        'quantidade',
        'condicao',
        'observacao',
    ];

    protected $casts = [
        'data_devolucao' => 'datatime',
        'quantidade' => 'integer',
    ];

    public function usuario(): BelongsTo
{
    return $this->belongsTo(Usuario::class, 'idUsuario', 'id_usuario'); 
}

public function itens(): HasMany
{
    return $this->hasMany(Item_Devolucao::class, 'idDevolucao', 'id_devolucao');
}






}