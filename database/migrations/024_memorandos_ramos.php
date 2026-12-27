<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ramos_memorando', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memorando_id')->constrained('memorandos')->restrictOnDelete();
            $table->foreignId('participante_id')->constrained('participantes_memorando')->restrictOnDelete();
            $table->longText('conteudo');
            $table->unsignedInteger('versao')->default(1);
            $table->timestamps();
            $table->unique(['memorando_id', 'participante_id']);
        });
    }

    public function down(): void { Schema::dropIfExists('ramos_memorando'); }
};
