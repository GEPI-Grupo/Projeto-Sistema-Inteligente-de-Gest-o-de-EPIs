<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fornecedor extends Model
{
    use HasFactory;



     protected $table = 'fornecedor';

     protected $primaryKey = 'id_fornecedor';

     protected $fillable = [
         'nome_fornecedor',
         'cnpj',
         'telefone',
         'email',
     ];

     public function epis(): BelongsToMany{
        return $this->BelongsToMany(Epi::class, 'fornece', 'idFornecedor', 'idEpi');
     }
}