<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('anexos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->restrictOnDelete();
            $table->string('disco', 40)->default('private');
            $table->string('caminho');
            $table->string('nome_original');
            $table->string('mime_type', 160);
            $table->unsignedBigInteger('tamanho_bytes');
            $table->char('sha256', 64)->nullable();
            $table->string('estado_analise', 20)->default('pendente')->index();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('anexos'); }
};
