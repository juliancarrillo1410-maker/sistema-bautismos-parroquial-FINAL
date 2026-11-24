<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('padrinos', function (Blueprint $table) {
            $table->id();
            // Al eliminar DEFINITIVAMENTE un bautismo se eliminan sus padrinos.
            // Enviar a la papelera (soft delete) no los toca, para poder restaurar.
            $table->foreignId('bautismo_id')->constrained('bautismos')->cascadeOnDelete();
            $table->string('nombre_completo', 200);
            $table->unsignedSmallInteger('orden')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('padrinos');
    }
};
