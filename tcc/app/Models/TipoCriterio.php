<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoCriterio extends Model
{
    protected $table = 'tipo_criterios';
    public $timestamps = false;

    protected $fillable = [
        'descricao',
        'valor',
        'criterios_id',         // FK
        'respostas_avaliacao_id', // FK
    ];

    // Relações Belongs To
    public function criterio()
    {
        return $this->belongsTo(Criterio::class, 'criterios_id');
    }

    public function respostaAvaliacao()
    {
        return $this->belongsTo(RespostaAvaliacao::class, 'respostas_avaliacao_id');
    }
}