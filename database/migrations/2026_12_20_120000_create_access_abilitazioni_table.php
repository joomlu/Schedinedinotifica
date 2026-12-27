<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('access_abilitazioni', function (Blueprint $table) {
            $table->string('ambito', 80)->primary();
            $table->boolean('abilitato');
            $table->uuid('versione');
            $table->timestamps();
        });
        Schema::create('access_abilitazioni_eventi', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('user_id')->nullable();
            $table->string('ambito', 80); $table->boolean('abilitato'); $table->timestamp('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('access_abilitazioni_eventi'); Schema::dropIfExists('access_abilitazioni'); }
};
