<?php

namespace App\Http\Controllers;

use App\Models\Criterios;
use App\Models\TipoRiscos;
use App\Models\RespostasAvaliacao;
use Illuminate\Http\Request;

class CriteriosController extends Controller
{
    public function index() { $criterios = Criterios::with(['tipoRiscos', 'respostasAvaliacao'])->get(); return view('criterios.index', compact('criterios')); }
    public function create() {
        $tipoRiscos = TipoRiscos::all();
        $respostasAvaliacao = RespostasAvaliacao::all();
        return view('criterios.create', compact('tipoRiscos', 'respostasAvaliacao'));
    }
    public function store(Request $request) {
        $request->validate([
            'descricao' => 'required|string',
            'tipo_riscos_id' => 'required|exists:tipo_riscos,id',
        ]);
        Criterios::create($request->all());
        return redirect()->route('criterios.index')->with('success', 'Critério criado!');
    }
    public function show($id) { $criterios->load(['tipoRiscos', 'respostasAvaliacao']); return view('criterios.show', compact('criterios')); }
    public function edit($id) {
        $criterios = Criterios::findOrFail($id);
        $tipoRiscos = TipoRiscos::all();
        $respostasAvaliacao = RespostasAvaliacao::all();
        return view('criterios.edit', compact('criterios', 'tipoRiscos', 'respostasAvaliacao'));
    }
    public function update(Request $request, Criterios $criterios) {
        $request->validate([
            'descricao' => 'required|string',
            'tipo_riscos_id' => 'required|exists:tipo_riscos,id',
        ]);
        $criterios->update($request->all());
        return redirect()->route('criterios.index')->with('success', 'Critério atualizado!');
    }
    public function destroy(Criterios $criterios) { $criterios->delete(); return redirect()->route('criterios.index')->with('success', 'Critério excluído!'); }
}
