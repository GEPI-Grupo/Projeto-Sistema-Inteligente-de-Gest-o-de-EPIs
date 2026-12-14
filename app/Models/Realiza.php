<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Realiza extends Model;
{
    use HasFactory;

    protected $table = 'realiza';
    protected $primaryKey= 'id_realiza';

}