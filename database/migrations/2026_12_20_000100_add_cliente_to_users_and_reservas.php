<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Reservar ahora requiere cuenta: cada reserva queda ligada al cliente que la hizo.
 * user_id es opcional para no romper las reservas que ya existían.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telefono', 20)->nullable()->after('email');
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('servicio_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('telefono');
        });
    }
};
