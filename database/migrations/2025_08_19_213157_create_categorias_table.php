<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('categorias', function (Blueprint $table) {
    $table->id();
    $table->foreignId('evento_id')->constrained()->onDelete('cascade');
    $table->string('nombre'); // Ej: INFANTIL 5 KUMITE FEM -1,15M
    $table->string('edad')->nullable(); // INFANTIL_5
    $table->enum('genero', ['FEM', 'MAS']);
    $table->enum('modalidad', ['KATA', 'KUMITE']);
    $table->string('subdivision')->nullable(); // Ej: -1,15M
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
