<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use App\Models\Classificacao;
use App\Models\Evento;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{
    public function index() { $avaliacoes = Avaliacao::with(['classificacao', 'evento'])->get(); return view('avaliacoes.index', compact('avaliacoes')); }
    public function create() {
        $classificacoes = Classificacao::all();
        $eventos = Evento::all();
        return view('avaliacoes.create', compact('classificacoes', 'eventos'));
    }
    public function store(Request $request) {
        $request->validate([
            'data_avaliacao' => 'required|date',
            'pontuacao_total' => 'required|integer|min:0',
            'classificacoes_id' => 'required|exists:classificacoes,id',
            'eventos_id' => 'required|exists:eventos,id',
        ]);
        Avaliacao::create($request->all());
        return redirect()->route('avaliacoes.index')->with('success', 'Avaliação registrada!');
    }
    public function show($id) { 
    // 1. Busca a avaliação pelo ID. Se não encontrar, lança um erro 404.
    $avaliacao = \App\Models\Avaliacao::findOrFail($id); // Substitua 'App\Models\Avaliacao' pelo caminho real do seu modelo

    // 2. Carrega os relacionamentos na variável $avaliacao
    $avaliacao->load(['classificacao', 'evento', 'planosMitigacao', 'respostasAvaliacao']); 
    
    // 3. Retorna a view, passando a variável $avaliacao
    return view('avaliacoes.show', compact('avaliacoes')); 
    }
    public function edit($id) {
        $avaliacao = Avaliacao::findOrFail($id);
        $classificacoes = Classificacao::all();
        $eventos = Evento::all();
        return view('avaliacoes.edit', compact('avaliacoes', 'classificacoes', 'eventos'));
    }
   public function update(Request $request, $id)
{
    $avaliacao = Avaliacao::findOrFail($id);
    $avaliacao->update($request->all());

    return redirect()->route('avaliacoes.index')
                     ->with('success', 'Avaliação atualizada com sucesso!');
}

public function destroy($id)
{
    $avaliacao = Avaliacao::findOrFail($id);
    $avaliacao->delete();

    return redirect()->route('avaliacoes.index')
                     ->with('success', 'Avaliação excluída!');
}

}