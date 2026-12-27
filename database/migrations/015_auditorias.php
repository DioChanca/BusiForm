<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registos_auditoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ator_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('acao', 100)->index();
            $table->nullableMorphs('alvo');
            $table->string('endereco_ip', 45)->nullable();
            $table->json('contexto')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void { Schema::dropIfExists('registos_auditoria'); }
};
