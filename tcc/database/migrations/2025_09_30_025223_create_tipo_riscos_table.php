<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipo_riscos', function (Blueprint $table) {
            $table->id(); // id INT
            $table->string('risco', 150); // VARCHAR(150)
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('tipo_riscos');
    }
};
