<?php

namespace App\Http\Controllers;

use App\Models\Ativo;
use Illuminate\Http\Request;

class AtivoController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'nome'                   => 'required|string|max:120',
            'valor_contabil'         => 'required|numeric|min:0',
            'latitude_distribuicao'  => 'required|numeric',
            'longitude_distribuicao' => 'required|numeric',
            'colaborador_id'         => 'required|exists:colaboradores,id',
            'status'                 => 'nullable|in:NOVO,EM_USO,MANUTENCAO',
        ]);

        $ativo = Ativo::create($data);

        return response()->json($ativo, 201);
    }
}