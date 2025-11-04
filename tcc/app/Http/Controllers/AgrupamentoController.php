<?php

namespace App\Http\Controllers;

use App\Models\Agrupamento;
use App\Models\Criterio;
use Illuminate\Http\Request;

class AgrupamentoController extends Controller
{
    public function index()
    {
        $agrupamentos = Agrupamento::with(['criterio'])->get();
        return view('agrupamentos.index', compact('agrupamentos'));
    }

    public function create()
    {
        $criterios = Criterio::all();
        return view('agrupamentos.create', compact('criterios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'required|string|max:200',
            'criterios_id' => 'required|exists:criterios,id',
        ]);

        Agrupamento::create($request->all());

        return redirect()->route('agrupamentos.index')
            ->with('success', 'Agrupamento criado com sucesso!');
    }

    public function show($id)
    {
        $agrupamento = Agrupamento::with(['criterio'])->findOrFail($id);
        return view('agrupamentos.show', compact('agrupamento'));
    }

    public function edit($id)
    {
        $agrupamento = Agrupamento::findOrFail($id);
        $criterios = Criterio::all();
        return view('agrupamentos.edit', compact('agrupamento', 'criterios'));
    }

    public function update(Request $request, Agrupamento $agrupamento)
    {
        $request->validate([
            'descricao' => 'required|string|max:200',
            'criterios_id' => 'required|exists:criterios,id',
        ]);

        $agrupamento->update($request->all());

        return redirect()->route('agrupamentos.index')
            ->with('success', 'Agrupamento atualizado com sucesso!');
    }

    public function destroy(Agrupamento $agrupamento)
    {
        $agrupamento->delete();

        return redirect()->route('agrupamentos.index')
            ->with('success', 'Agrupamento excluído com sucesso!');
    }
}
