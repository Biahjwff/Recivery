<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PontoColetaResiduo extends Model
{
    use HasFactory;

    
    protected $fillable = ['residuo_id','ponto_coleta_id'];

    public function residuo()
    {
        return $this->belongsTo(Residuo::class,'residuo_id');       
    }
    public function pontoColeta()
    {
        return $this->belongsTo(PontoColeta::class,'ponto_coleta_id');       
    }
}
