<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 80);
            $table->string('slug', 90)->unique();
            $table->string('categoria', 30);            // rapel, senderismo, parapente, escalada, kayak
            $table->string('duracion', 30);             // texto libre: "2 h", "1 h 30 min"
            $table->decimal('precio', 10, 2);           // precio por persona en MXN
            $table->unsignedSmallInteger('cupo');       // lugares por horario
            $table->json('horarios');                   // ["08:00","11:00"]
            $table->text('descripcion');
            $table->string('requisitos')->nullable();
            $table->string('imagen')->nullable();       // img/actividades/... o ruta en disco public
            $table->boolean('activo')->default(true);
            $table->unsignedSmallInteger('orden')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};
