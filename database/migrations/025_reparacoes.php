<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reparacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->restrictOnDelete();
            $table->foreignId('registada_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('local', 24);
            $table->string('empresa')->nullable();
            $table->text('avaria');
            $table->date('enviado_em');
            $table->date('previsto_em')->nullable();
            $table->date('concluida_em')->nullable();
            $table->text('resultado')->nullable();
            $table->timestamps();
            $table->index(['equipamento_id', 'concluida_em']);
        });
    }

    public function down(): void { Schema::dropIfExists('reparacoes'); }
};
