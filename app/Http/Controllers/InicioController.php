<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Politica;
use App\Models\Ticket;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(Request $request)
    {
        $utilizador = $request->user();
        $hora = now('Europe/Lisbon')->hour;

        return view('welcome', [
            'saudacao' => $hora < 12 ? 'Bom dia' : ($hora < 20 ? 'Boa tarde' : 'Boa noite'),
            'openTickets' => Ticket::envolvendo($utilizador)->where('estado', '!=', 'fechado')->count(),
            'documentCount' => Documento::acessivelA($utilizador)->whereNull('arquivado_em')->count(),
            'politicas' => Politica::acessivelA($utilizador)->with('departamento')->where('classificacao', 'publico')->where('estado', 'publicada')->orderBy('titulo')->get(),
            'policyCount' => Politica::acessivelA($utilizador)->where('estado', 'publicada')->count(),
            'equipmentCount' => $utilizador->equipamentosAtivos()->count(),
            'recentTickets' => Ticket::envolvendo($utilizador)->latest('updated_at')->limit(5)->get(),
        ]);
    }
}
