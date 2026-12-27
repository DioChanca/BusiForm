<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('politicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->restrictOnDelete();
            $table->foreignId('autor_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('titulo');
            $table->longText('conteudo')->nullable();
            $table->string('caminho_documento')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->string('estado', 20)->default('rascunho')->index();
            $table->unsignedInteger('versao')->default(1);
            $table->timestamp('publicada_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('politicas'); }
};
