<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 255)->unique();
            $table->foreignId('autor_id')->constrained('utilizadores')->restrictOnDelete();
            $table->foreignId('departamento_destino_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('responsavel_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('assunto', 200);
            $table->longText('descricao');
            $table->string('estado', 20)->default('aberto')->index();
            $table->timestamp('prazo_em')->nullable();
            $table->timestamp('fechado_em')->nullable();
            $table->timestamps();
            $table->index(['departamento_destino_id', 'estado', 'created_at']);
        });
    }

    public function down(): void { Schema::dropIfExists('tickets'); }
};
