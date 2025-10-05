<?php

namespace App\Http\Controllers;

use App\Models\Classificacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassificacaoController extends Controller
{
    /**
     * Lista todas as classificações.
     */
    public function index()
    {
        try {
            $classificacoes = Classificacao::all();
            return view('classificacoes.index', compact('classificacoes'));
        } catch (\Exception $e) {
            Log::error('Erro ao carregar classificações: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Não foi possível carregar as classificações.');
        }
    }

    /**
     * Exibe o formulário de criação.
     */
    public function create()
    {
        return view('classificacoes.create');
    }

    /**
     * Armazena uma nova classificação.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_class' => 'required|string|max:100',
            'intervalo_min' => 'required|numeric',
            'intervalo_max' => 'required|numeric|gte:intervalo_min',
        ], [
            'tipo_class.required' => 'O campo Tipo é obrigatório.',
            'intervalo_min.required' => 'Informe o valor mínimo.',
            'intervalo_max.required' => 'Informe o valor máximo.',
            'intervalo_max.gte' => 'O intervalo máximo deve ser maior ou igual ao mínimo.',
        ]);

        try {
            Classificacao::create($request->all());
            return redirect()->route('classificacoes.index')->with('success', 'Classificação criada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao criar classificação: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erro ao criar a classificação.');
        }
    }

    /**
     * Exibe uma classificação específica.
     */
    public function show($id)
    {
        try {
            $classificacao = Classificacao::findOrFail($id);
            return view('classificacoes.show', compact('classificacao'));
        } catch (\Exception $e) {
            Log::error('Erro ao exibir classificação: ' . $e->getMessage());
            return redirect()->route('classificacoes.index')->with('error', 'Classificação não encontrada.');
        }
    }

    /**
     * Exibe o formulário de edição.
     */
    public function edit($id)
    {
        try {
            $classificacao = Classificacao::findOrFail($id);
            return view('classificacoes.edit', compact('classificacao'));
        } catch (\Exception $e) {
            Log::error('Erro ao carregar classificação para edição: ' . $e->getMessage());
            return redirect()->route('classificacoes.index')->with('error', 'Não foi possível carregar a classificação.');
        }
    }

    /**
     * Atualiza uma classificação existente.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo_class' => 'required|string|max:100',
            'intervalo_min' => 'required|numeric',
            'intervalo_max' => 'required|numeric|gte:intervalo_min',
        ]);

        try {
            $classificacao = Classificacao::findOrFail($id);
            $classificacao->update($request->all());

            return redirect()->route('classificacoes.index')->with('success', 'Classificação atualizada com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar classificação: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Erro ao atualizar a classificação.');
        }
    }

    /**
     * Remove uma classificação.
     */
    public function destroy($id)
    {
        try {
            $classificacao = Classificacao::findOrFail($id);
            $classificacao->delete();

            return redirect()->route('classificacoes.index')->with('success', 'Classificação excluída com sucesso!');
        } catch (\Exception $e) {
            Log::error('Erro ao excluir classificação: ' . $e->getMessage());
            return redirect()->route('classificacoes.index')->with('error', 'Não foi possível excluir a classificação.');
        }
    }
}
