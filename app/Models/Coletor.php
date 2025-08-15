<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coletor extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'telefone', 'foto', 'detalhes', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function residuos()
    {
        return $this->belongsToMany(Residuo::class, 'coletor_residuos', 'coletor_id', 'residuo_id'); // Correção dos nomes das colunas
    }
}
