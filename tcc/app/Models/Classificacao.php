<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classificacao extends Model
{
    protected $table = 'classificacoes';
    public $timestamps = false;

    protected $fillable = [
        'tipo_class',
        'intervalo_min',
        'intervalo_max',
    ];

    public function avaliacoes()
    {
        return $this->hasMany(Avaliacao::class, 'classificacoes_id');
    }
}