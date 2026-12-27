<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_equipamento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->restrictOnDelete();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['ticket_id', 'equipamento_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('ticket_equipamento'); }
};
