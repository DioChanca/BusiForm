<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_destinatarios', function (Blueprint $table) {
            // A aplicação valida que existe pelo menos um destino; departamento e pessoas podem coexistir.
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['ticket_id', 'utilizador_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('ticket_destinatarios'); }
};
