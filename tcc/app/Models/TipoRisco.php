<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoRisco extends Model
{
    use HasFactory;

    protected $table = 'tipo_riscos';
    public $timestamps = false;

    protected $fillable = [
        'risco',
    ];

    public function criterios()
    {
        return $this->hasMany(Criterio::class, 'tipo_riscos_id');
    }
}
