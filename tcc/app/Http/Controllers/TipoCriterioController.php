<?php

namespace App\Http\Controllers;

use App\Models\TipoCriterio;
use App\Models\Criterio;
use App\Models\RespostaAvaliacao;
use Illuminate\Http\Request;

class TipoCriterioController extends Controller
{
    public function index() { $tipos = TipoCriterio::with(['criterio', 'respostaAvaliacao'])->get(); return view('tipo_criterios.index', compact('tipos')); }
    public function create() {
        $criterios = Criterio::all();
        $respostasAvaliacao = RespostaAvaliacao::all();
        return view('tipo_criterios.create', compact('criterios', 'respostasAvaliacao'));
    }
    public function store(Request $request) {
        $request->validate([
            'descricao' => 'required|string|max:200',
            'valor' => 'required|integer',
            'criterios_id' => 'required|exists:criterios,id',
            'respostas_avaliacao_id' => 'required|exists:respostas_avaliacao,id',
        ]);
        TipoCriterio::create($request->all());
        return redirect()->route('tipo-criterios.index')->with('success', 'Tipo de Critério criado!');
    }
    public function show($id) { $tipoCriterio->load(['criterio', 'respostaAvaliacao']); return view('tipo_criterios.show', compact('tipoCriterio')); }
    public function edit($id) {
        $tipoCriterio = TipoCriterio::findOrFail($id);
        $criterios = Criterio::all();
        $respostasAvaliacao = RespostaAvaliacao::all();
        return view('tipo_criterios.edit', compact('tipoCriterio', 'criterios', 'respostasAvaliacao'));
    }
    public function update(Request $request, TipoCriterio $tipoCriterio) {
        $request->validate([
            'descricao' => 'required|string|max:200',
            'valor' => 'required|integer',
            'criterios_id' => 'required|exists:criterios,id',
            'respostas_avaliacao_id' => 'required|exists:respostas_avaliacao,id',
        ]);
        $tipoCriterio->update($request->all());
        return redirect()->route('tipo-criterios.index')->with('success', 'Tipo de Critério atualizado!');
    }
    public function destroy(TipoCriterio $tipoCriterio) { $tipoCriterio->delete(); return redirect()->route('tipo-criterios.index')->with('success', 'Tipo de Critério excluído!'); }
}
