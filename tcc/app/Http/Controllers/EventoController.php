<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EventoController extends Controller
{
    public function index() { $eventos = Evento::all(); return view('eventos.index', compact('eventos')); }
    public function create() { return view('eventos.create'); }
    public function store(Request $request) {
        $request->validate([
            'nome' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'local' => 'required|string|max:100',
        ]);
        try {
        Evento::create($request->all());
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
        $evento = Evento::findOrFail($id); 
        return view('eventos.show', compact('evento')); }
    public function edit($id) { 
        $evento = Evento::findOrFail($id);
        return view('eventos.edit', compact('evento')); 
    }

    public function update(Request $request, Evento $evento) {
        $request->validate([
            'nome' => 'required|string',
            'data_inicio' => 'required|date',
            'data_fim' => 'nullable|date|after_or_equal:data_inicio',
            'local' => 'required|string|max:100',
        ]);

        try {
            $evento->update($request->all());
            return redirect()->route('eventos.index')->with('success', 'Evento atualizado!');
        } catch (\Exception $e) {
            // Loga o erro, incluindo o ID do evento e os dados da requisição
            Log::error("Erro ao atualizar o evento ID: {$evento->id}! " . $e->getMessage(), [
                'evento_id' => $evento->id,
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('eventos.index')->with('error', 'Erro ao atualizar o evento!');
        }
    }

    public function destroy(Evento $evento) {
         try {
                $evento->delete(); 
                return redirect()->route('eventos.index')->with('success', 'Evento excluído!'); 
        } catch (\Exception $e) {
            // Loga o erro, incluindo o ID do evento que falhou na exclusão
            Log::error("Erro ao excluir o evento ID: {$evento->id}! " . $e->getMessage(), [
                'evento_id' => $evento->id,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('eventos.index')->with('error', 'Erro ao excluir o evento!');
        }
    }
}