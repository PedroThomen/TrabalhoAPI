<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Localizacao extends Model
{
    protected $table = 'localizacoes';

    protected $fillable = ['colaborador_id', 'latitude', 'longitude'];

    public function colaborador()
    {
        return $this->belongsTo(Colaborador::class);
    }
}