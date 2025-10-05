<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;
    
    // Nome da tabela no banco de dados
    protected $table = 'eventos';
    public $timestamps = false;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'nome',
        'data_inicio',
        'data_fim',
        'local',
    ];

    // Define que um Evento pode ter várias Avaliações (1:N)
    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'eventos_id');
    }
}
