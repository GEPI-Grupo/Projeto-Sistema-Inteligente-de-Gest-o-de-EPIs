<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alerta extends Model
{
    use HasFactory;

    protected $table = 'alerta';
    protected $primaryKey = 'id_alerta';

    protected $fillable = [
        'idEpi',
        'tipo_alerta',
        'descricao_alerta',
        'data_emissao'
    ];
        protected $casts = [
            'data_emissao' => 'datetime',
        ];
        public function epi(): BelongsTo
        {
            return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
        }
}