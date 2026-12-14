<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Compoe extends Model
{
    use HasFactory;

    protected $table = 'compoe';
    protected $primaryKey = 'id_compoe';

public $timestamps = false;

protected $fillable = [
    'idEntrega',
    'idEpi',
];

public function entrega(): BelongsTo
{
    return $this->belongsTo(Entrega::class, 'idEntrega', 'id_entrega');
}

public function epi(): BelongsTo
{
    return $this->belongsTo(Epi::class, 'idEpi', 'id_epi');
}

}