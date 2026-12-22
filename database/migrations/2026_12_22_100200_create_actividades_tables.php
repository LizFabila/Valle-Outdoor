<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Actividades y su disponibilidad.
 * - actividad_requisito: tabla asignada (muchos a muchos).
 * - horarios: tabla asignada entre actividades y dias_semana con datos propios.
 *   No guarda hora_fin porque se calcula con hora_inicio + duracion_min (3FN).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->unsignedTinyInteger('categoria_id');
            $table->unsignedSmallInteger('zona_id');
            $table->string('nombre', 80);
            $table->string('slug', 90)->unique();
            $table->text('descripcion');
            $table->unsignedSmallInteger('duracion_min');      // 90 = 1 h 30 min
            $table->decimal('precio', 8, 2);                    // por persona
            $table->unsignedTinyInteger('cupo_maximo');         // personas por salida
            $table->string('imagen', 255)->nullable();
            $table->boolean('activa')->default(true);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();

            $table->foreign('categoria_id')->references('id')->on('categorias');
            $table->foreign('zona_id')->references('id')->on('zonas');
        });

        Schema::create('actividad_requisito', function (Blueprint $table) {
            $table->unsignedSmallInteger('actividad_id');
            $table->unsignedSmallInteger('requisito_id');
            $table->primary(['actividad_id', 'requisito_id']);

            $table->foreign('actividad_id')->references('id')->on('actividades')->cascadeOnDelete();
            $table->foreign('requisito_id')->references('id')->on('requisitos')->cascadeOnDelete();
        });

        Schema::create('horarios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedSmallInteger('actividad_id');
            $table->unsignedTinyInteger('dia_semana_id');
            $table->time('hora_inicio');
            $table->boolean('activo')->default(true);

            $table->unique(['actividad_id', 'dia_semana_id', 'hora_inicio']);
            $table->foreign('actividad_id')->references('id')->on('actividades')->cascadeOnDelete();
            $table->foreign('dia_semana_id')->references('id')->on('dias_semana');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
        Schema::dropIfExists('actividad_requisito');
        Schema::dropIfExists('actividades');
    }
};
