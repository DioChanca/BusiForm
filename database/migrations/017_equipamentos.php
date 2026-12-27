<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_equipamento_id')->constrained('tipos_equipamento')->restrictOnDelete();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->boolean('todo_departamento')->default(false);
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('numero_serie')->nullable()->index();
            $table->string('endereco_ip', 45)->nullable()->index();
            $table->string('estado', 24)->default('ativo')->index();
            $table->string('localizacao')->nullable();
            $table->date('data_aquisicao')->nullable();
            $table->string('fornecedor')->nullable();
            $table->date('garantia_ate')->nullable();
            $table->string('fatura_caminho')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('equipamentos'); }
};
