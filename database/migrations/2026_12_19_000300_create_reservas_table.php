<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 20)->unique()->nullable();
            $table->foreignId('servicio_id')->constrained('servicios')->restrictOnDelete();
            $table->date('fecha');
            $table->string('horario', 5);
            $table->unsignedSmallInteger('personas');
            $table->decimal('total', 10, 2);
            $table->string('nombre', 120);
            $table->string('correo', 150);
            $table->string('telefono', 20);
            $table->string('estado', 30)->default('pendiente_pago')->index();
            $table->string('comprobante_ruta')->nullable();
            $table->string('comprobante_nombre')->nullable();
            $table->string('motivo_rechazo')->nullable();
            $table->timestamp('apartado_hasta')->nullable();
            $table->timestamp('validada_en')->nullable();
            $table->foreignId('validada_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['servicio_id', 'fecha', 'horario']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
