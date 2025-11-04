<?php

namespace App\Http\Controllers;

use App\Models\TipoRiscos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TipoRiscosController extends Controller
{
    public function index()
    {
        $tipoRiscos = TipoRiscos::all();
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
            TipoRiscos::create($request->all());
            return redirect()->route('tipo_riscos.index')->with('success', 'Tipo de Risco criado!');
        } catch (\Exception $e) {
            Log::error("Erro ao criar tipo_risco! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo_riscos.index')->with('error', 'Erro ao criar tipo de risco!');
        }
    }

    public function show(TipoRiscos $tipoRiscos)
    {
        $tipoRiscos->load('criterios');
        return view('tipo_riscos.show', compact('tipoRiscos'));
    }

    public function edit(TipoRiscos $tipoRiscos)
    {
        return view('tipo_riscos.edit', compact('tipoRiscos'));
    }

    public function update(Request $request, TipoRiscos $tipoRiscos)
    {
        $request->validate([
            'risco' => 'required|string|max:150',
        ]);

        try {
            $tipoRiscos->update($request->all());
            return redirect()->route('tipo_riscos.index')->with('success', 'Tipo de Risco atualizado!');
        } catch (\Exception $e) {
            Log::error("Erro ao atualizar tipo_riscos ID: {$tipoRiscos->id}! " . $e->getMessage(), [
                'id' => $tipoRiscos->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo_riscos.index')->with('error', 'Erro ao atualizar tipo de risco!');
        }
    }

    public function destroy(TipoRiscos $tipoRiscos)
    {
        try {
            $tipoRiscos->delete();
            return redirect()->route('tipo_riscos.index')->with('success', 'Tipo de Risco excluído!');
        } catch (\Exception $e) {
            Log::error("Erro ao excluir tipo_riscos ID: {$tipoRiscos->id}! " . $e->getMessage(), [
                'id' => $tipoRiscos->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('tipo_riscos.index')->with('error', 'Erro ao excluir tipo de risco!');
        }
    }
}
