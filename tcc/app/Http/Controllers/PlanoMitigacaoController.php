<?php

namespace App\Http\Controllers;

use App\Models\PlanoMitigacao;
use App\Models\Avaliacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PlanoMitigacaoController extends Controller
{
    public function index()
    {
        $planos = PlanoMitigacao::with('avaliacao.evento')->get();
        return view('planos_mitigacao.index', compact('planos'));
    }

    public function create()
    {
        $avaliacoes = Avaliacao::with('evento')->get();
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
            PlanoMitigacao::create($request->all());
            return redirect()->route('planos-mitigacao.index')->with('success', 'Plano de mitigação criado!');
        } catch (\Exception $e) {
            Log::error("Erro ao salvar plano_mitigacao! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos-mitigacao.index')->with('error', 'Erro ao criar plano de mitigação!');
        }
    }

    public function show(PlanoMitigacao $planos_mitigacao)
    {
        $planos_mitigacao->load('avaliacao.evento');
        return view('planos_mitigacao.show', ['plano' => $planos_mitigacao]);
    }

    public function edit(PlanoMitigacao $planos_mitigacao)
    {
        $avaliacoes = Avaliacao::with('evento')->get();
        return view('planos_mitigacao.edit', compact('planos_mitigacao', 'avaliacoes'));
    }

    public function update(Request $request, PlanoMitigacao $planos_mitigacao)
    {
        $request->validate([
            'descricao' => 'nullable|string',
            'data_criacao' => 'nullable|date',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            $planos_mitigacao->update($request->all());
            return redirect()->route('planos-mitigacao.index')->with('success', 'Plano de mitigação atualizado!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar plano_mitigacao ID: {$planos_mitigacao->id}! " . $e->getMessage(), [
                'id' => $planos_mitigacao->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos-mitigacao.index')->with('error', 'Erro ao atualizar plano de mitigação!');
        }
    }

    public function destroy(PlanoMitigacao $planos_mitigacao)
    {
        try {
            $planos_mitigacao->delete();
            return redirect()->route('planos-mitigacao.index')->with('success', 'Plano de mitigação excluído!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir plano_mitigacao ID: {$planos_mitigacao->id}! " . $e->getMessage(), [
                'id' => $planos_mitigacao->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('planos-mitigacao.index')->with('error', 'Erro ao excluir plano de mitigação!');
        }
    }
}
