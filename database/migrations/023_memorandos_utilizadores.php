<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('participantes_memorando', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memorando_id')->constrained('memorandos')->restrictOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->restrictOnDelete();
            $table->foreignId('convidado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('aceite_em')->nullable();
            $table->timestamps();
            $table->unique(['memorando_id', 'utilizador_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('participantes_memorando'); }
};
