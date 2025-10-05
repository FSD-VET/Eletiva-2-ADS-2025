<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('tipo_criterios', function (Blueprint $table) {
            $table->id(); // id INT
            $table->string('descricao', 200); // VARCHAR(200)
            $table->integer('valor'); // INT

            // CHAVES ESTRANGEIRAS
            $table->foreignId('criterios_id')
                  ->constrained('criterios')
                  ->onDelete('cascade');

            $table->foreignId('respostas_avaliacao_id')
                  ->constrained('respostas_avaliacao')
                  ->onDelete('cascade');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('tipo_criterios');
    }
};
