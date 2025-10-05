<?php

namespace App\Http\Controllers;

use App\Models\TipoRisco;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TipoRiscoController extends Controller
{
    public function index()
    {
        $tipoRiscos = TipoRisco::all();
        return view('tipo_riscos.index', compact('tipoRiscos'));
    }

    public function create()
    {
        return view('tipo_riscos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'risco' => 'required|string|max:150',
        ]);

        try {
            TipoRisco::create($request->all());
            return redirect()->route('tipo-riscos.index')->with('success', 'Tipo de Risco criado!');
        } catch (\Exception $e) {
            Log::error("Erro ao criar tipo_risco! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo-riscos.index')->with('error', 'Erro ao criar tipo de risco!');
        }
    }

    public function show(TipoRisco $tipoRisco)
    {
        $tipoRisco->load('criterios');
        return view('tipo_riscos.show', compact('tipoRisco'));
    }

    public function edit(TipoRisco $tipoRisco)
    {
        return view('tipo_riscos.edit', compact('tipoRisco'));
    }

    public function update(Request $request, TipoRisco $tipoRisco)
    {
        $request->validate([
            'risco' => 'required|string|max:150',
        ]);

        try {
            $tipoRisco->update($request->all());
            return redirect()->route('tipo-riscos.index')->with('success', 'Tipo de Risco atualizado!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar tipo_risco ID: {$tipoRisco->id}! " . $e->getMessage(), [
                'id' => $tipoRisco->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo-riscos.index')->with('error', 'Erro ao atualizar tipo de risco!');
        }
    }

    public function destroy(TipoRisco $tipoRisco)
    {
        try {
            $tipoRisco->delete();
            return redirect()->route('tipo-riscos.index')->with('success', 'Tipo de Risco excluído!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir tipo_risco ID: {$tipoRisco->id}! " . $e->getMessage(), [
                'id' => $tipoRisco->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo-riscos.index')->with('error', 'Erro ao excluir tipo de risco!');
        }
    }
}
