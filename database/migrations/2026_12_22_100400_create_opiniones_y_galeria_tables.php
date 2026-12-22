<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Opiniones y galería.
 * - Cualquier visitante puede opinar (lo decidió el equipo), por eso la opinión
 *   guarda nombre y correo del autor en lugar de colgar de una reserva.
 * - El estado de moderación es un catálogo (estados_opinion).
 * - En la galería, categoria_id NULL significa "El equipo".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opiniones', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('actividad_id');
            $table->string('nombre', 80);
            $table->string('email', 150);
            $table->unsignedTinyInteger('calificacion');            // 1 a 5
            $table->text('comentario');
            $table->string('foto', 255)->nullable();
            $table->unsignedTinyInteger('estado_opinion_id')->default(1);
            $table->text('respuesta')->nullable();
            $table->timestamp('respondida_en')->nullable();
            $table->timestamps();

            $table->foreign('actividad_id')->references('id')->on('actividades')->cascadeOnDelete();
            $table->foreign('estado_opinion_id')->references('id')->on('estados_opinion');
        });

        Schema::create('fotos_galeria', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('categoria_id')->nullable();
            $table->foreignId('subida_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->string('ruta', 255);
            $table->string('descripcion', 70);
            $table->boolean('visible')->default(true);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();

            $table->foreign('categoria_id')->references('id')->on('categorias')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fotos_galeria');
        Schema::dropIfExists('opiniones');
    }
};
