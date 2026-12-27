<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('copias_seguranca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criada_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('tipo', 20)->default('manual');
            $table->string('estado', 20)->default('pendente')->index();
            $table->string('caminho')->nullable();
            $table->unsignedBigInteger('tamanho_bytes')->nullable();
            $table->text('mensagem')->nullable();
            $table->timestamp('iniciada_em')->nullable();
            $table->timestamp('concluida_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('copias_seguranca'); }
};
