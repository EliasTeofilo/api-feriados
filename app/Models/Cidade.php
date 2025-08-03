<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cidade extends Model
{
    use HasFactory;

    protected $fillable = ['cod_ibge', 'cidade', 'uf'];

    public function feriados()
    {
        return $this->hasMany(Feriado::class);
    }
}
