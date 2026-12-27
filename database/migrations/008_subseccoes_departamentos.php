<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('subsecoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained('departamentos')->restrictOnDelete();
            $table->foreignId('subsecao_pai_id')->nullable()->constrained('subsecoes')->nullOnDelete();
            $table->foreignId('criado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('nome', 160);
            $table->string('slug', 180);
            $table->longText('conteudo')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->unsignedInteger('ordem')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['departamento_id', 'subsecao_pai_id', 'ordem']);
        });
    }

    public function down(): void { Schema::dropIfExists('subsecoes'); }
};
