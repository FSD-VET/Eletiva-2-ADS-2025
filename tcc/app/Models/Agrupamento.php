<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agrupamento extends Model
{
    protected $table = 'agrupamentos';
    public $timestamps = false;

    protected $fillable = [
        'descricao',
        'criterios_id',          // FK
    ];

    // Relações Belongs To
    public function criterio()
    {
        return $this->belongsTo(Criterio::class, 'criterios_id');
    }

}