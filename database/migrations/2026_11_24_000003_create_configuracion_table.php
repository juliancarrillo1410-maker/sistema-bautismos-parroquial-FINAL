<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de una sola fila con la identidad visual del sistema.
        Schema::create('configuracion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_sistema', 120)->default('Sistema de Bautismos Parroquial');
            $table->string('nombre_parroquia', 200)->nullable();
            $table->string('logo_ruta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion');
    }
};
