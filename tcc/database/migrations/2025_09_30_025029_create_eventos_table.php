<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id(); // id INT
            $table->longText('nome'); // LONGTEXT
            $table->dateTime('data_inicio', 2); // DATETIME(2)
            $table->dateTime('data_fim', 2); // DATETIME(2)
            $table->text('local', 100); // TEXT(100)
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
