<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Colaborador extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'colaboradores';

    protected $fillable = [
        'nome', 'idade', 'email', 'password', 'latitude_atual', 'longitude_atual'
    ];

    protected $hidden = ['password'];

    public function ativos()
    {
        return $this->hasMany(Ativo::class);
    }

    public function historico()
    {
        return $this->hasMany(Localizacao::class);
    }
}