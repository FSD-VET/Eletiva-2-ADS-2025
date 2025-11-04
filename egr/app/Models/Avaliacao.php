<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avaliacao extends Model
{
    protected $table = 'avaliacoes';
    public $timestamps = false;
    //protected $dates = ['data_avaliacao'];
    protected $casts = [
        'data_avaliacao' => 'date', // Converte para objeto Carbon (data)
    ];

    protected $fillable = [
        'data_avaliacao',
        'pontuacao_total',
        'classificacoes_id', // FK
        'eventos_id',        // FK
    ];

    // Relações Belongs To
    public function classificacao()
    {
        return $this->belongsTo(Classificacao::class, 'classificacoes_id');
    }

    public function evento()
    {
        return $this->belongsTo(Evento::class, 'eventos_id');
    }

    // Relações Has Many
    public function respostasAvaliacao()
    {
        return $this->hasMany(RespostaAvaliacao::class, 'avaliacoes_id');
    }

    public function planosMitigacao()
    {
        return $this->hasMany(PlanoMitigacao::class, 'avaliacoes_id');
    }
}