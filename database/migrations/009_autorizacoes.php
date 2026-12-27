<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('autorizacoes', function (Blueprint $table) {
            $table->id();
            $table->morphs('autorizavel');
            $table->foreignId('utilizador_id')->nullable()->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->cascadeOnDelete();
            // Vazio: todos. "chefe" ou "colaborador": só essa função, no departamento indicado ou em todos.
            $table->string('funcao', 20)->nullable();
            $table->foreignId('concedida_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            // A aplicação valida que cada autorização aponta para um utilizador, um departamento ou uma função.
            $table->timestamps();
            $table->index(['autorizavel_type', 'autorizavel_id', 'utilizador_id'], 'autorizacao_utilizador_idx');
            $table->index(['autorizavel_type', 'autorizavel_id', 'departamento_id'], 'autorizacao_departamento_idx');
        });
    }

    public function down(): void { Schema::dropIfExists('autorizacoes'); }
};
