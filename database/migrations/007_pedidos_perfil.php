<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pedidos_perfil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->restrictOnDelete();
            $table->foreignId('aprovador_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->json('valores_propostos');
            $table->string('estado', 20)->default('pendente')->index();
            $table->text('observacao')->nullable();
            $table->timestamp('decidido_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('pedidos_perfil'); }
};
