<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColetorResiduo extends Model
{
    use HasFactory;

    protected $fillable = ['residuo_id', 'coletor_id'];

    public function residuos()
    {
        return $this->belongsTo(Residuo::class,'residuo_id');       
    }
    public function coletores()
    {
        return $this->belongsTo(Coletor::class,'coletor_id');       
    }
}
