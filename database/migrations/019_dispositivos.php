<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dispositivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->nullable()->unique()->constrained('equipamentos')->nullOnDelete();
            $table->string('identificador')->nullable()->unique();
            $table->string('endereco_ip', 45)->unique();
            $table->string('nome_dispositivo')->nullable();
            $table->string('estado', 20)->default('pendente')->index();
            $table->timestamp('ultimo_acesso_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('dispositivos'); }
};
