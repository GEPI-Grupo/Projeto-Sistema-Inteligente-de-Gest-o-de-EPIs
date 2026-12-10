<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cargo extends Model;
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'slug',
        'permissao',
         'cor',
         ];
}

