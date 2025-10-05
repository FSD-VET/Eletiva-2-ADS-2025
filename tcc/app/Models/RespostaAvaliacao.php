<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RespostaAvaliacao extends Model
{
    use HasFactory;

    protected $table = 'respostas_avaliacao';
    public $timestamps = false;

    protected $fillable = [
        'valor_atribuido',
        'avaliacoes_id',
    ];

    // Relação: pertence a uma Avaliacao
    public function avaliacao()
    {
        return $this->belongsTo(Avaliacao::class, 'avaliacoes_id');
    }

    // Relação: possui vários Criterios (conforme seu schema)
    public function criterios()
    {
        return $this->hasMany(Criterio::class, 'respostas_avaliacao_id');
    }

    // Relação: possui vários TipoCriterios (se necessário)
    public function tipoCriterios()
    {
        return $this->hasMany(TipoCriterio::class, 'respostas_avaliacao_id');
    }
}
