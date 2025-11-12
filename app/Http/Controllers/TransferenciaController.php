<?php

namespace App\Http\Controllers;

use App\Models\Ativo;
use App\Models\Transferencia;
use Illuminate\Http\Request;

class TransferenciaController extends Controller
{
    public function transferir(Request $r)
    {
        $data = $r->validate([
            'origem_id'      => 'required|exists:colaboradores,id',
            'destino_id'     => 'required|exists:colaboradores,id|different:origem_id',
            'ativos_origem'  => 'required|array|min:1',
            'ativos_destino' => 'required|array|min:1',
        ]);

        $origem  = Ativo::whereIn('id', $data['ativos_origem'])->get();
        $destino = Ativo::whereIn('id', $data['ativos_destino'])->get();

        if ($origem->sum('valor_contabil') != $destino->sum('valor_contabil')) {
            return response()->json(['erro' => 'Valores contábeis não equivalentes'], 400);
        }

        foreach ($origem as $ativo) {
            $ativo->update(['colaborador_id' => $data['destino_id']]);
        }

        foreach ($destino as $ativo) {
            $ativo->update(['colaborador_id' => $data['origem_id']]);
        }

        Transferencia::create([
            'origem_id'  => $data['origem_id'],
            'destino_id' => $data['destino_id']
        ]);

        return response()->json(['msg' => 'Transferência realizada com sucesso']);
    }
}