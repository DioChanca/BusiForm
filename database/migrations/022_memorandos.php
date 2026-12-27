<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('memorandos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autor_id')->constrained('utilizadores')->restrictOnDelete();
            $table->string('titulo');
            $table->longText('conteudo');
            $table->string('classificacao', 20)->default('privado')->index();
            $table->unsignedInteger('versao')->default(1);
            $table->timestamp('fixado_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('memorandos'); }
};
