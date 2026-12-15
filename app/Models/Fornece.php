<?php 

use App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fornece extends Model
{
    use HasFactory;

    protected $table = 'fornece';
    
    protected $primaryKey = 'id_fornece';

    protected $fillable = [
        'idEpi',
        'idFornecedor'
    ]

    public function Fornece(): BelongsTo
{
    return $this->belongsTo(Fornece::class, 'idFornecedor', 'id_fornecedor');
}

    public function Epi(): BelongsTo
{
    return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
}

}