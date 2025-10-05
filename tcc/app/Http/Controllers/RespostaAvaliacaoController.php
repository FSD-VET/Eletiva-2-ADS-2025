<?php

namespace App\Http\Controllers;

use App\Models\RespostaAvaliacao;
use App\Models\Avaliacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RespostaAvaliacaoController extends Controller
{
    public function index()
    {
        $respostas = RespostaAvaliacao::with('avaliacao.evento')->get();
        return view('respostas_avaliacao.index', compact('respostas'));
    }

    public function create()
    {
        $avaliacoes = Avaliacao::with('evento')->get();
        return view('respostas_avaliacao.create', compact('avaliacoes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'valor_atribuido' => 'required|integer',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            RespostaAvaliacao::create($request->all());
            return redirect()->route('respostas-avaliacao.index')->with('success', 'Resposta da avaliação criada!');
        } catch (\Exception $e) {
            Log::error("Erro ao salvar resposta_avaliacao! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas-avaliacao.index')->with('error', 'Erro ao criar resposta da avaliação!');
        }
    }

    // --- NOTE: uso consistente de $resposta como nome da variável ---
    public function show(RespostaAvaliacao $resposta)
    {
        $resposta->load('avaliacao.evento','criterios');
        return view('respostas_avaliacao.show', compact('resposta'));
    }

    public function edit(RespostaAvaliacao $resposta)
    {
        $avaliacoes = Avaliacao::with('evento')->get();
        return view('respostas_avaliacao.edit', compact('resposta', 'avaliacoes'));
    }

    public function update(Request $request, RespostaAvaliacao $resposta)
    {
        $request->validate([
            'valor_atribuido' => 'required|integer',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            $resposta->update($request->all());
            return redirect()->route('respostas-avaliacao.index')->with('success', 'Resposta da avaliação atualizada!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar resposta_avaliacao ID: {$resposta->id}! " . $e->getMessage(), [
                'id' => $resposta->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas-avaliacao.index')->with('error', 'Erro ao atualizar resposta da avaliação!');
        }
    }

    public function destroy(RespostaAvaliacao $resposta)
    {
        try {
            // Logging extra para debugar por que nada é removido
            Log::info("Destroy chamado para resposta_avaliacao ID={$resposta->id}");

            $deleted = $resposta->delete();

            Log::info("Resultado delete() para ID={$resposta->id} => " . ($deleted ? 'true' : 'false'));

            return redirect()->route('respostas-avaliacao.index')->with('success', 'Resposta da avaliação excluída!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir resposta_avaliacao ID: {$resposta->id}! " . $e->getMessage(), [
                'id' => $resposta->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas-avaliacao.index')->with('error', 'Erro ao excluir resposta da avaliação!');
        }
    }
}

