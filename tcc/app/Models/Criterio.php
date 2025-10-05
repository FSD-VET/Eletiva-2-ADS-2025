<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterio extends Model
{
    protected $table = 'criterios';
    public $timestamps = false;

    protected $fillable = [
        'descricao',
        'peso',
        'tipo_riscos_id',       // FK
        'respostas_avaliacao_id', // FK
    ];

    // Relações Belongs To
    public function tipoRisco()
    {
        return $this->belongsTo(TipoRisco::class, 'tipo_riscos_id');
    }

    public function respostaAvaliacao()
    {
        return $this->belongsTo(RespostaAvaliacao::class, 'respostas_avaliacao_id');
    }

    // Relação Has Many
    public function tipoCriterios()
    {
        return $this->hasMany(TipoCriterio::class, 'criterios_id');
    }
}
