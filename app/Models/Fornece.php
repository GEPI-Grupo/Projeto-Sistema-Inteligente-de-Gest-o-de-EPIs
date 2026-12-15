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
