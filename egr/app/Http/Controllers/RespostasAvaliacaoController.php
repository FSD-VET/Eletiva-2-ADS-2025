<?php

namespace App\Http\Controllers;

use App\Models\RespostasAvaliacao;
use App\Models\Avaliacoes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RespostasAvaliacaoController extends Controller
{
    public function index()
    {
        $respostas = RespostasAvaliacao::with('avaliacoes.evento')->get();
        return view('respostas_avaliacao.index', compact('respostas'));
    }

    public function create()
    {
        $avaliacoes = Avaliacoes::with('eventos')->get();
        return view('respostas_avaliacao.create', compact('avaliacoes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'valor_atribuido' => 'required|integer',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            RespostasAvaliacao::create($request->all());
            return redirect()->route('respostas_avaliacao.index')->with('success', 'Resposta da avaliação criada!');
        } catch (\Exception $e) {
            Log::error("Erro ao salvar resposta_avaliacao! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas_avaliacao.index')->with('error', 'Erro ao criar resposta da avaliação!');
        }
    }

    // --- NOTE: uso consistente de $resposta como nome da variável ---
    public function show(RespostasAvaliacao $respostas)
    {
        $respostas->load('avaliacoes.evento','criterios');
        return view('respostas_avaliacao.show', compact('respostas'));
    }

    public function edit(RespostasAvaliacao $respostas)
    {
        $avaliacoes = Avaliacoes::with('evento')->get();
        return view('respostas_avaliacao.edit', compact('respostas', 'avaliacoes'));
    }

    public function update(Request $request, RespostasAvaliacao $respostas)
    {
        $request->validate([
            'valor_atribuido' => 'required|integer',
            'avaliacoes_id' => 'required|exists:avaliacoes,id',
        ]);

        try {
            $respostas->update($request->all());
            return redirect()->route('respostas_avaliacao.index')->with('success', 'Resposta da avaliação atualizada!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar respostas_avaliacao ID: {$respostas->id}! " . $e->getMessage(), [
                'id' => $respostas->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas_avaliacao.index')->with('error', 'Erro ao atualizar resposta da avaliação!');
        }
    }

    public function destroy(RespostasAvaliacao $respostas)
    {
        try {
            // Logging extra para debugar por que nada é removido
            Log::info("Destroy chamado para respostas_avaliacao ID={$respostas->id}");

            $deleted = $respostas->delete();

            Log::info("Resultado delete() para ID={$respostas->id} => " . ($deleted ? 'true' : 'false'));

            return redirect()->route('respostas_avaliacao.index')->with('success', 'Resposta da avaliação excluída!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir resposta_avaliacao ID: {$respostas->id}! " . $e->getMessage(), [
                'id' => $respostas->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('respostas_avaliacao.index')->with('error', 'Erro ao excluir resposta da avaliação!');
        }
    }
}

