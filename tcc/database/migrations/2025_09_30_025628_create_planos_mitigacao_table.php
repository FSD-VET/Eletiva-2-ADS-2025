<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planos_mitigacao', function (Blueprint $table) {
            $table->id(); // id INT
            $table->longText('descricao'); // LONGTEXT
            $table->date('data_criacao'); // DATE

            // CHAVE ESTRANGEIRA
            $table->foreignId('avaliacoes_id')
                  ->constrained('avaliacoes')
                  ->onDelete('cascade'); // ✅ ao apagar a avaliação, apaga as respostas
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('planos_mitigacao');
    }
};
