<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id(); // id INT
            $table->date('data_avaliacao'); // DATE
            $table->integer('pontuacao_total'); // INT

            // CHAVES ESTRANGEIRAS
            $table->foreignId('classificacoes_id') // Laravel Helper para FK
                  ->constrained('classificacoes')// Referencia a tabela 'classificacoes'
                  ->onDelete('cascade'); // ✅ se quiser que ao apagar a classificação, apague as avaliações                  ->onDelete('cascade'); //se quiser que ao apagar a classificação, apague as avaliações
            
                  $table->foreignId('eventos_id')
                  ->constrained('eventos')
                  ->onDelete('cascade'); //ao apagar o evento, apaga as avaliações
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};
