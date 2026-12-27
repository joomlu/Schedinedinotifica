<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanggo_clienti', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->foreignId('proprietario_id')->unique()->constrained('proprietari')->restrictOnDelete();
            $table->foreignId('struttura_principale_id')->nullable()->constrained('struttura')->restrictOnDelete();
            $table->timestamps();
        });
        // Anche una revoca arrivata prima dell'attivazione lascia una riga irreversibile.
        Schema::create('tanggo_licenze', function (Blueprint $table) {
            $table->uuid('ordine_id')->primary();
            $table->uuid('cliente_id')->index();
            $table->string('sku', 80);
            $table->string('codice_schedina', 40)->unique();
            $table->string('codice_id', 40)->unique();
            $table->string('impronta', 64);
            $table->unsignedTinyInteger('max_strutture');
            $table->string('unita', 20);
            $table->unsignedBigInteger('inizio_il');
            $table->unsignedBigInteger('scade_il')->index();
            $table->boolean('revocata')->default(false);
            $table->foreignId('assegnazione_schedina_id')->nullable()->constrained('licenza_assegnazioni')->restrictOnDelete();
            $table->foreignId('assegnazione_id_id')->nullable()->constrained('licenza_assegnazioni')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanggo_licenze');
        Schema::dropIfExists('tanggo_clienti');
    }
};
