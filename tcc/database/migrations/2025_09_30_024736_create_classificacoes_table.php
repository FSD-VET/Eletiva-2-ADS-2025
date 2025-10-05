<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
    {
        Schema::create('classificacoes', function (Blueprint $table) {
            $table->id(); // id INT (Primary Key, Auto-increment)
            $table->string('tipo_class', 100); // VARCHAR(100)
            $table->integer('intervalo_min'); // INT
            $table->integer('intervalo_max'); // INT
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classificacoes');
    }
};
