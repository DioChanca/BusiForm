<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipamento_utilizador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->restrictOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->restrictOnDelete();
            $table->foreignId('associado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('associado_em')->useCurrent();
            $table->timestamp('desassociado_em')->nullable();
            $table->timestamps();
            $table->index(['utilizador_id', 'desassociado_em']);
            $table->index(['equipamento_id', 'desassociado_em']);
        });
    }

    public function down(): void { Schema::dropIfExists('equipamento_utilizador'); }
};
