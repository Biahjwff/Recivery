<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    use HasFactory;

    protected $fillable = ['latitude', 'longitude'];

    public function pontoColetas()
    {
        return $this->hasMany(PontoColeta::class);
    }
}
