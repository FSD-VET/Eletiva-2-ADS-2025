<?php

namespace App\Http\Controllers;

use App\Models\PlanosMitigacao;
use App\Models\Avaliacoes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PlanosMitigacaoController extends Controller
{
    public function index()
    {
        $planos = PlanosMitigacao::with('avaliacoes.evento')->get();
        return view('planos_mitigacao.index', compact('planos'));
    }

    public function create()
    {
        $avaliacoes = Avaliacoes::with('eventos')->get();
        return view('planos_mitigacao.create', compact('avaliacoes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'nullable|string',
            'data_criacao' => 'nullable|date',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            PlanosMitigacao::create($request->all());
            return redirect()->route('planos_mitigacao.index')->with('success', 'Plano de mitigação criado!');
        } catch (\Exception $e) {
            Log::error("Erro ao salvar planos_mitigacao! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos_mitigacao.index')->with('error', 'Erro ao criar plano de mitigação!');
        }
    }

    public function show(PlanosMitigacao $planos_mitigacao)
    {
        $planos_mitigacao->load('avaliacoes.eventos');
        return view('planos_mitigacao.show', ['plano' => $planos_mitigacao]);
    }

    public function edit(PlanosMitigacao $planos_mitigacao)
    {
        $avaliacoes = Avaliacoes::with('eventos')->get();
        return view('planos_mitigacao.edit', compact('planos_mitigacao', 'avaliacoes'));
    }

    public function update(Request $request, PlanosMitigacao $planos_mitigacao)
    {
        $request->validate([
            'descricao' => 'nullable|string',
            'data_criacao' => 'nullable|date',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            $planos_mitigacao->update($request->all());
            return redirect()->route('planos_mitigacao.index')->with('success', 'Plano de mitigação atualizado!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar planos_mitigacao ID: {$planos_mitigacao->id}! " . $e->getMessage(), [
                'id' => $planos_mitigacao->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos_mitigacao.index')->with('error', 'Erro ao atualizar plano de mitigação!');
        }
    }

    public function destroy(PlanosMitigacao $planos_mitigacao)
    {
        try {
            $planos_mitigacao->delete();
            return redirect()->route('planos_mitigacao.index')->with('success', 'Plano de mitigação excluído!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir planos_mitigacao ID: {$planos_mitigacao->id}! " . $e->getMessage(), [
                'id' => $planos_mitigacao->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos_mitigacao.index')->with('error', 'Erro ao excluir plano de mitigação!');
        }
    }
}
