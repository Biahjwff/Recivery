<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PontoColeta extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'detalhes', 'foto', 'latitude', 'longitude', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function residuos()
    {
        return $this->belongsToMany(Residuo::class, 'ponto_coleta_residuos', 'ponto_coleta_id', 'residuo_id'); // Correção dos nomes das colunas
    }
}

