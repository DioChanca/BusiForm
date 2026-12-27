<?php

namespace App\Http\Controllers;

use App\Models\Dispositivo;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DispositivoController extends Controller
{
    public function index()
    {
        return view('dispositivos.index', ['items' => Dispositivo::with('equipamento.tipo')->latest()->paginate(20)]);
    }

    public function create()
    {
        return $this->formulario(new Dispositivo(['estado' => 'pendente']));
    }

    public function store(Request $request)
    {
        $dispositivo = Dispositivo::create($this->validar($request));

        return redirect()->route('dispositivos.show', $dispositivo)->with('status', 'Dispositivo registado.');
    }

    public function show(Dispositivo $dispositivo)
    {
        return view('dispositivos.show', ['item' => $dispositivo]);
    }

    public function edit(Dispositivo $dispositivo)
    {
        return $this->formulario($dispositivo);
    }

    public function update(Request $request, Dispositivo $dispositivo)
    {
        $dispositivo->update($this->validar($request, $dispositivo));

        return redirect()->route('dispositivos.show', $dispositivo)->with('status', 'Dispositivo atualizado.');
    }

    public function destroy(Dispositivo $dispositivo)
    {
        $dispositivo->delete();

        return redirect()->route('dispositivos.index')->with('status', 'Dispositivo removido.');
    }

    private function formulario(Dispositivo $dispositivo)
    {
        return view('dispositivos.form', [
            'item' => $dispositivo,
            'equipamentos' => Equipamento::with('tipo')
                ->where(fn ($q) => $q->whereDoesntHave('dispositivo')->orWhere('id', $dispositivo->equipamento_id))
                ->get()->mapWithKeys(fn ($e) => [$e->id => $e->designacao()]),
        ]);
    }

    private function validar(Request $request, ?Dispositivo $dispositivo = null): array
    {
        return $request->validate([
            'nome_dispositivo' => ['required', 'string', 'max:255'],
            'identificador' => ['nullable', 'string', 'max:255', Rule::unique('dispositivos')->ignore($dispositivo)],
            'endereco_ip' => ['required', 'ip', Rule::unique('dispositivos')->ignore($dispositivo)],
            'equipamento_id' => ['nullable', 'required_if:estado,aprovado', Rule::exists('equipamentos', 'id')->withoutTrashed(), Rule::unique('dispositivos')->ignore($dispositivo)],
            'estado' => ['required', Rule::in(['pendente', 'aprovado', 'bloqueado'])],
        ], ['equipamento_id.required_if' => 'Para aprovar o dispositivo, escolhe o equipamento a que pertence.']);
    }
}
