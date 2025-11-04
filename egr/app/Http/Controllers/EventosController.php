<?php

namespace App\Http\Controllers;

use App\Models\Eventos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EventosController extends Controller
{
    public function index() { $eventos = Eventos::all(); return view('eventos.index', compact('eventos')); }
    public function create() { return view('eventos.create'); }
    public function store(Request $request) {
        $request->validate([
            'nome' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'local' => 'required|string|max:100',
        ]);
        try {
        Eventos::create($request->all());
        return redirect()->route('eventos.index')->with('success', 'Evento criado!');
        } catch (\Exception $e) {
            // Loga o erro, incluindo a mensagem da exceção e os dados da requisição
            Log::error("Erro ao salvar o evento! " . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('eventos.index')->with('error', 'Erro ao criar o evento!');
        }
    }

    public function show($id) { 
        $eventos = Eventos::findOrFail($id); 
        return view('eventos.show', compact('evento')); }
    public function edit($id) { 
        $eventos = Eventos::findOrFail($id);
        return view('eventos.edit', compact('evento')); 
    }

    public function update(Request $request, Eventos $eventos) {
        $request->validate([
            'nome' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'local' => 'required|string|max:100',
        ]);

        try {
            $eventos->update($request->all());
            return redirect()->route('eventos.index')->with('success', 'Evento atualizado!');
        } catch (\Exception $e) {
            // Loga o erro, incluindo o ID do evento e os dados da requisição
            Log::error("Erro ao atualizar o evento ID: {$eventos->id}! " . $e->getMessage(), [
                'evento_id' => $eventos->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('eventos.index')->with('error', 'Erro ao atualizar o evento!');
        }
    }

    public function destroy(Eventos $eventos) {
         try {
                $eventos->delete(); 
                return redirect()->route('eventos.index')->with('success', 'Evento excluído!'); 
        } catch (\Exception $e) {
            // Loga o erro, incluindo o ID do evento que falhou na exclusão
            Log::error("Erro ao excluir o evento ID: {$eventos->id}! " . $e->getMessage(), [
                'evento_id' => $eventos->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('eventos.index')->with('error', 'Erro ao excluir o evento!');
        }
    }
}
