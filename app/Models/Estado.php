<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    use HasFactory;

    protected $fillable = ['descricao', 'sigla'];
    public $sortable = ['id', 'descricao', 'sigla'];

    public function municipios()
    {
        return $this->hasMany('App\Models\Cidade');
    }
}
