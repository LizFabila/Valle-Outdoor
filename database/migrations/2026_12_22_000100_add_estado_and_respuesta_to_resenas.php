<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Las reseñas ahora pasan por moderación y pueden recibir respuesta del equipo.
 * - estado: 'en_revision' (por defecto en nuevas), 'publicada', 'oculta'.
 * - respuesta + respondida_en: respuesta del equipo que se muestra bajo la reseña.
 * - email y foto: el cliente los deja al enviar la reseña; la foto es opcional.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resenas', function (Blueprint $table) {
            $table->string('estado', 20)->default('en_revision')->after('publicada')->index();
            $table->string('email', 150)->nullable()->after('nombre');
            $table->string('foto', 255)->nullable()->after('comentario');
            $table->text('respuesta')->nullable()->after('foto');
            $table->timestamp('respondida_en')->nullable()->after('respuesta');
        });

        // Las reseñas que ya estaban publicadas se conservan como "publicada".
        DB::table('resenas')->where('publicada', true)->update(['estado' => 'publicada']);
        DB::table('resenas')->where('publicada', false)->update(['estado' => 'oculta']);
    }

    public function down(): void
    {
        Schema::table('resenas', function (Blueprint $table) {
            $table->dropColumn(['estado', 'email', 'foto', 'respuesta', 'respondida_en']);
        });
    }
};
