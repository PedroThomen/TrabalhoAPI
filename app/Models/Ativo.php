<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ativo extends Model
{
    protected $fillable = [
        'nome', 'valor_contabil', 'latitude_distribuicao', 
        'longitude_distribuicao', 'colaborador_id', 'status'
    ];

    public function colaborador()
    {
        return $this->belongsTo(Colaborador::class);
    }
}