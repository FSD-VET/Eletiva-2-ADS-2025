<?php

namespace App\Http\Controllers;

use App\Models\Criterio;
use App\Models\TipoRisco;
use App\Models\RespostaAvaliacao;
use Illuminate\Http\Request;

class CriterioController extends Controller
{
    public function index() { $criterios = Criterio::with(['tipoRisco', 'respostaAvaliacao'])->get(); return view('criterios.index', compact('criterios')); }
    public function create() {
        $tipoRiscos = TipoRisco::all();
        $respostasAvaliacao = RespostaAvaliacao::all();
        return view('criterios.create', compact('tipoRiscos', 'respostasAvaliacao'));
    }
    public function store(Request $request) {
        $request->validate([
            'descricao' => 'required|string',
            'tipo_riscos_id' => 'required|exists:tipo_riscos,id',
            'respostas_avaliacao_id' => 'required|exists:respostas_avaliacao,id',
        ]);
        //$data = $request->only(['descricao', 'tipo_riscos_id', 'respostas_avaliacao_id']);
        Criterio::create($request->all());
        return redirect()->route('criterios.index')->with('success', 'Critério criado!');
    }
    public function show($id) { 
        $criterio = Criterio::findOrFail($id);
        $criterio->load(['tipoRisco', 'respostaAvaliacao']);
        return view('criterios.show', compact('criterio')); }

    public function edit($id) {
        $criterio = Criterio::findOrFail($id);
        $tipoRiscos = TipoRisco::all();
        $respostasAvaliacao = RespostaAvaliacao::all();
        return view('criterios.edit', compact('criterio', 'tipoRiscos', 'respostasAvaliacao'));
    }
    public function update(Request $request, Criterio $criterio) {
        $request->validate([
            'descricao' => 'required|string',
            'tipo_riscos_id' => 'required|exists:tipo_riscos,id',
            'respostas_avaliacao_id' => 'required|exists:respostas_avaliacao,id',
        ]);
        $criterio->update($request->all());
        return redirect()->route('criterios.index')->with('success', 'Critério atualizado!');
    }
    public function destroy(Criterio $criterio) { $criterio->delete(); return redirect()->route('criterios.index')->with('success', 'Critério excluído!'); }
}
