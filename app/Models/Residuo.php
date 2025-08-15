<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Residuo extends Model
{
    use HasFactory;

    protected $fillable = ['descricao'];

    public function pontosColeta()
    {
        return $this->belongsToMany(PontoColeta::class, 'ponto_coleta_residuos', 'residuo_id', 'ponto_coleta_id'); // Correção dos nomes das colunas
    }

    public function coletores()
    {
        return $this->belongsToMany(Coletor::class, 'coletor_residuos', 'residuo_id', 'coletor_id'); // Correção dos nomes das colunas
    }
}

