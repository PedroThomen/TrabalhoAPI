<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registro(Request $r)
    {
        $data = $r->validate([
            'nome'      => 'required|string|max:120',
            'idade'     => 'required|integer|min:16',
            'email'     => 'required|email|unique:colaboradores,email',
            'password'  => 'required|string|min:6',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $colab = Colaborador::create([
            'nome'           => $data['nome'],
            'idade'          => $data['idade'],
            'email'          => $data['email'],
            'password'       => Hash::make($data['password']),
            'latitude_atual' => $data['latitude'],
            'longitude_atual'=> $data['longitude'],
        ]);

        // grava o primeiro ponto do histórico
        $colab->historico()->create([
            'latitude'  => $data['latitude'],
            'longitude' => $data['longitude']
        ]);

        return response()->json($colab, 201);
    }

    public function acesso(Request $r)
    {
        $colab = Colaborador::where('email', $r->email)->first();

        if (!$colab || !Hash::check($r->password, $colab->password)) {
            return response()->json(['erro' => 'Credenciais inválidas'], 401);
        }

        return ['token' => $colab->createToken('acesso')->plainTextToken];
    }
}