<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respostas_avaliacao', function (Blueprint $table) {
            $table->id(); // id INT
            $table->integer('valor_atribuido'); // INT

            // CHAVE ESTRANGEIRA
            $table->foreignId('avaliacoes_id')
                  ->constrained('avaliacoes')
                  ->onDelete('cascade');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('respostas_avaliacao');
    }
};
