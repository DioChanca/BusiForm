<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subsecao_id')->nullable()->constrained('subsecoes')->nullOnDelete();
            $table->foreignId('departamento_id')->constrained('departamentos')->restrictOnDelete();
            $table->foreignId('autor_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('substitui_documento_id')->nullable()->constrained('documentos')->nullOnDelete();
            $table->string('titulo', 200);
            $table->text('descricao')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->timestamp('arquivado_em')->nullable()->index();
            $table->string('disco', 40)->default('private');
            $table->string('caminho');
            $table->string('nome_original');
            $table->string('mime_type', 160);
            $table->unsignedBigInteger('tamanho_bytes');
            $table->char('sha256', 64)->nullable()->index();
            $table->string('estado_analise', 20)->default('pendente')->index();
            $table->timestamp('publicado_em')->nullable();
            $table->timestamps();
            $table->index(['departamento_id', 'classificacao', 'arquivado_em']);
        });
    }

    public function down(): void { Schema::dropIfExists('documentos'); }
};
