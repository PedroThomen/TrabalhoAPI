<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;

class ColaboradorController extends Controller
{
    public function atualizarLocalizacao(Request $r, $id)
    {
        $data = $r->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $colab = Colaborador::findOrFail($id);

        // atualiza posição atual
        $colab->update([
            'latitude_atual'  => $data['latitude'],
            'longitude_atual' => $data['longitude']
        ]);

        // salva no histórico (não substitui)
        $colab->historico()->create([
            'latitude'  => $data['latitude'],
            'longitude' => $data['longitude']
        ]);

        return response()->json(['msg' => 'Localização atualizada']);
    }

    public function detalhes($id)
    {
        return Colaborador::with('ativos')->findOrFail($id);
    }

    public function historico($id)
    {
        return Colaborador::findOrFail($id)->historico;
    }
}