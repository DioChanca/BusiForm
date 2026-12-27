<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('utilizadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->restrictOnDelete();
            $table->string('nome');
            $table->string('nome_utilizador', 30)->unique();
            $table->string('email')->unique();
            $table->string('telefone', 40)->nullable();
            $table->string('foto_path')->nullable();
            $table->string('perfil', 24)->index();
            $table->string('password');
            $table->boolean('alterar_password')->default(true);
            $table->timestamp('password_temporaria_expira_em')->nullable();
            $table->unsignedSmallInteger('tentativas_login')->default(0);
            $table->timestamp('bloqueado_ate')->nullable();
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('utilizadores'); }
};
