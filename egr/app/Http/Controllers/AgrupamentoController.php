<?php

namespace App\Http\Controllers;

use App\Models\Agrupamento;
use App\Models\Criterio; // Necessário para listar os critérios pai
use Illuminate\Http\Request;

class AgrupamentoController extends Controller
{
    /**
     * Exibe uma listagem de todos os agrupamentos.
     */
    public function index()
    {
        // Carrega o relacionamento com Critérios para exibição eficiente (N+1)
        $agrupamentos = Agrupamento::with('criterios')->get();
        return view('agrupamentos.index', compact('agrupamentos'));
    }

    /**
     * Mostra o formulário para criar um novo agrupamento.
     */
    public function create()
    {
        // Lista todos os Critérios para o dropdown da Chave Estrangeira
        $criterios = Criterio::all();
        return view('agrupamentos.create', compact('criterios'));
    }

    /**
     * Armazena um novo agrupamento no banco de dados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'required|string|max:200',
            'criterios_id' => 'required|exists:criterios,id', // Verifica se o FK é válido
        ]);

        Agrupamentos::create($request->all());

        return redirect()->route('agrupamentos.index')
                         ->with('success', 'Agrupamento criado com sucesso!');
    }

    /**
     * Exibe o agrupamento especificado.
     */
    public function show($id)
    {
        $agrupamentos = Agrupamento::with('criterios')->findOrFail($id);
        return view('agrupamentos.show', compact('agrupamentos'));
    }

    /**
     * Mostra o formulário para editar o agrupamento especificado.
     */
    public function edit($id)
    {
        $agrupamentos = Agrupamento::findOrFail($id);
        $criterios = Criterio::all();
        return view('agrupamentos.edit', compact('agrupamentos', 'criterios'));
    }

    /**
     * Atualiza o agrupamento especificado no banco de dados.
     */
    public function update(Request $request, $id)
    {
        $agrupamentos = Agrupamento::findOrFail($id);

        $request->validate([
            'descricao' => 'required|string|max:200',
            'criterios_id' => 'required|exists:criterios,id',
        ]);

        $agrupamentos->update($request->all());

        return redirect()->route('agrupamentos.index')
                         ->with('success', 'Agrupamento atualizado com sucesso!');
    }

    /**
     * Remove o agrupamento especificado do banco de dados.
     */
    public function destroy($id)
    {
        $agrupamentos = Agrupamento::findOrFail($id);
        $agrupamentos->delete();

        return redirect()->route('agrupamentos.index')
                         ->with('success', 'Agrupamento removido com sucesso!');
    }
}
