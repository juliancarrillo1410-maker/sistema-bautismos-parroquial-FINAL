<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bautismos', function (Blueprint $table) {
            $table->id();

            // Datos del bautizado
            $table->string('nombres', 120);
            $table->string('apellido_paterno', 80);
            $table->string('apellido_materno', 80);

            // Datos de los padres
            $table->string('nombre_padre', 200)->nullable();
            $table->string('nombre_madre', 200)->nullable();

            // Datos del bautismo
            $table->date('fecha_bautismo');
            $table->string('lugar_bautismo', 200)->nullable();
            $table->string('parroquia', 200);

            // Libro parroquial
            $table->unsignedInteger('libro');
            $table->unsignedInteger('pagina');
            $table->unsignedInteger('acta');

            // Versión normalizada (minúsculas, sin acentos) del nombre completo.
            // Se calcula automáticamente en el modelo y permite buscar "jose"
            // y encontrar "José".
            $table->string('nombre_busqueda', 300)->index();

            $table->timestamps();
            $table->softDeletes();

            $table->index('fecha_bautismo');
            $table->index(['libro', 'pagina', 'acta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bautismos');
    }
};
