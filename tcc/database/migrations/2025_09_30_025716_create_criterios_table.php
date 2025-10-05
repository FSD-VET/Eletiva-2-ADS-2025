<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criterios', function (Blueprint $table) {
            $table->id(); // id INT
            $table->longText('descricao'); // LONGTEXT
            $table->decimal('peso', 5, 2); // DECIMAL(5,2)

            // CHAVES ESTRANGEIRAS
            $table->foreignId('tipo_riscos_id')
                  ->constrained('tipo_riscos')
                  ->onDelete('cascade'); // ✅ opcional

            // Chave Estrangeira do N:M (usada para pivot)
            $table->foreignId('respostas_avaliacao_id')
                  ->constrained('respostas_avaliacao')
                  ->onDelete('cascade'); // ✅ se apagar resposta, apaga critérios
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criterios');
    }
};
