<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feriado extends Model
{
    use HasFactory;

    protected $fillable = ['cidade_id', 'data', 'descricao'];
    
    public function cidade()
    {
        return $this->belongsTo(Cidade::class);
    }
}
