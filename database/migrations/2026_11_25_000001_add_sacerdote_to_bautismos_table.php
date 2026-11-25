<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nombre del sacerdote que administró el bautismo ("De manos de" en el acta).
     * Es opcional para no invalidar los registros capturados antes de este cambio.
     */
    public function up(): void
    {
        Schema::table('bautismos', function (Blueprint $table) {
            $table->string('sacerdote', 200)->nullable()->after('parroquia');
        });
    }

    public function down(): void
    {
        Schema::table('bautismos', function (Blueprint $table) {
            $table->dropColumn('sacerdote');
        });
    }
};
