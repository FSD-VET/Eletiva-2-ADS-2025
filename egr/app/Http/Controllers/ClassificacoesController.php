<?php

namespace App\Http\Controllers;

use App\Models\Classificacoes;
use Illuminate\Http\Request;

class ClassificacoesController extends Controller
{
    /**
     * Exibe uma listagem de todas as classificações.
     */
    public function index()
    {
        $classificacoes = Classificacoes::all();
        return view('classificacoes.index', compact('classificacoes'));
    }

    /**
     * Mostra o formulário para criar uma nova classificação.
     */
    public function create()
    {
        return view('classificacoes.create');
    }

    /**
     * Armazena uma nova classificação no banco de dados.
     */
    public function store(Request $request)
    {
        // 1. Validação dos dados
        $request->validate([
            'tipo_class' => 'required|string|max:100',
            'intervalo_min' => 'required|integer',
            'intervalo_max' => 'required|integer|gte:intervalo_min',
        ]);

        // 2. Criação do recurso
        Classificacoes::create($request->all());

        // 3. Redirecionamento com mensagem de sucesso
        return redirect()->route('classificacoes.index')
                         ->with('success', 'Classificação criada com sucesso!');
    }

    /**
     * Exibe a classificação especificada.
     */
    public function show($id)
    {
        $classificacoes = Classificacoes::findOrFail($id);
        // Não há relacionamentos obrigatórios para carregar aqui, mas é bom para um show simples.
        return view('classificacoes.show', compact('classificacoes'));
    }

    /**
     * Mostra o formulário para editar a classificação especificada.
     */
    public function edit($id)
    {
        $classificacoes = Classificacoes::findOrFail($id);
        return view('classificacoes.edit', compact('classificacoes'));
    }

    /**
     * Atualiza a classificação especificada no banco de dados.
     */
    public function update(Request $request, $id)
    {
        $classificacoes = Classificacoes::findOrFail($id);

        // 1. Validação dos dados
        $request->validate([
            'tipo_class' => 'required|string|max:100',
            'intervalo_min' => 'required|integer',
            'intervalo_max' => 'required|integer|gte:intervalo_min',
        ]);

        // 2. Atualização do recurso
        $classificacoes->update($request->all());

        // 3. Redirecionamento
        return redirect()->route('classificacoes.index')
                         ->with('success', 'Classificação atualizada com sucesso!');
    }

    /**
     * Remove a classificação especificada do banco de dados.
     */
    public function destroy($id)
    {
        $classificacoes = Classificacoes::findOrFail($id);
        $classificacoes->delete();

        return redirect()->route('classificacoes.index')
                         ->with('success', 'Classificação removida com sucesso!');
    }
}
