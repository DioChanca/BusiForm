<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120)->unique();
            $table->text('descricao')->nullable();
            $table->boolean('ativo')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('utilizadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->string('nome', 160);
            $table->string('nome_utilizador', 60)->unique();
            $table->string('email', 190)->unique();
            $table->string('telefone', 40)->nullable();
            $table->string('foto_path')->nullable();
            $table->string('perfil', 24)->index();
            $table->string('password');
            $table->boolean('ativo')->default(true)->index();
            $table->boolean('alterar_password')->default(true);
            $table->timestamp('password_temporaria_expira_em')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pedidos_perfil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('aprovador_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->json('valores_propostos');
            $table->string('estado', 20)->default('pendente')->index();
            $table->text('observacao')->nullable();
            $table->timestamp('decidido_em')->nullable();
            $table->timestamps();
        });

        Schema::create('subsecoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->constrained('departamentos')->cascadeOnDelete();
            $table->foreignId('subsecao_pai_id')->nullable()->constrained('subsecoes')->nullOnDelete();
            $table->foreignId('criado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('nome', 160);
            $table->string('slug', 180);
            $table->longText('conteudo')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->unsignedInteger('ordem')->default(0);
            $table->boolean('ativo')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['departamento_id', 'subsecao_pai_id', 'slug']);
        });

        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subsecao_id')->nullable()->constrained('subsecoes')->nullOnDelete();
            $table->foreignId('departamento_id')->constrained('departamentos')->restrictOnDelete();
            $table->foreignId('autor_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('substitui_documento_id')->nullable()->constrained('documentos')->nullOnDelete();
            $table->string('titulo', 200);
            $table->text('descricao')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->string('estado', 20)->default('publicado')->index();
            $table->string('disco', 40)->default('private');
            $table->string('caminho');
            $table->string('nome_original');
            $table->string('mime_type', 160);
            $table->unsignedBigInteger('tamanho_bytes');
            $table->char('sha256', 64)->nullable()->index();
            $table->string('estado_analise', 20)->default('pendente')->index();
            $table->timestamp('publicado_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['departamento_id', 'classificacao', 'estado']);
        });

        Schema::create('autorizacoes', function (Blueprint $table) {
            $table->id();
            $table->morphs('autorizavel');
            $table->foreignId('utilizador_id')->nullable()->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->cascadeOnDelete();
            $table->foreignId('concedida_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('expira_em')->nullable();
            $table->timestamps();
            $table->unique(['autorizavel_type', 'autorizavel_id', 'utilizador_id'], 'autorizacao_utilizador_unica');
            $table->index(['autorizavel_type', 'autorizavel_id', 'departamento_id'], 'autorizacao_departamento_idx');
        });

        Schema::create('politicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('autor_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('titulo', 200);
            $table->longText('conteudo')->nullable();
            $table->string('caminho_documento')->nullable();
            $table->string('classificacao', 20)->default('publico')->index();
            $table->string('estado', 20)->default('rascunho')->index();
            $table->unsignedInteger('versao')->default(1);
            $table->timestamp('publicada_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tipos_equipamento', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100)->unique();
            $table->string('modo_associacao', 20); // individual | departamento
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_equipamento_id')->constrained('tipos_equipamento')->restrictOnDelete();
            $table->foreignId('departamento_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->string('marca', 100)->nullable();
            $table->string('modelo', 120)->nullable();
            $table->string('numero_serie', 160)->nullable()->unique();
            $table->string('endereco_ip', 45)->nullable()->index();
            $table->string('estado', 24)->default('ativo')->index();
            $table->string('localizacao', 180)->nullable();
            $table->date('data_aquisicao')->nullable();
            $table->string('fornecedor', 160)->nullable();
            $table->date('garantia_ate')->nullable();
            $table->string('fatura_caminho')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('equipamento_utilizador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->cascadeOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('associado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('associado_em');
            $table->timestamp('desassociado_em')->nullable();
            $table->timestamps();
            $table->index(['utilizador_id', 'desassociado_em']);
        });

        Schema::create('dispositivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->nullable()->constrained('equipamentos')->nullOnDelete();
            $table->string('identificador', 160)->nullable()->unique();
            $table->string('endereco_ip', 45)->index();
            $table->string('nome_dispositivo', 160)->nullable();
            $table->string('estado', 20)->default('pendente')->index();
            $table->timestamp('ultimo_acesso_em')->nullable();
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->foreignId('autor_id')->constrained('utilizadores')->restrictOnDelete();
            $table->foreignId('departamento_destino_id')->nullable()->constrained('departamentos')->nullOnDelete();
            $table->foreignId('destinatario_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('responsavel_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->foreignId('equipamento_id')->nullable()->constrained('equipamentos')->nullOnDelete();
            $table->string('assunto', 200);
            $table->longText('descricao');
            $table->string('estado', 20)->default('aberto')->index();
            $table->string('urgencia', 20)->default('normal')->index();
            $table->timestamp('prazo_em')->nullable();
            $table->timestamp('fechado_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['departamento_destino_id', 'estado', 'created_at']);
        });

        Schema::create('ticket_mensagens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->foreignId('autor_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->longText('conteudo');
            $table->timestamps();
        });

        Schema::create('anexos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_mensagem_id')->constrained('ticket_mensagens')->cascadeOnDelete();
            $table->string('disco', 40)->default('private');
            $table->string('caminho');
            $table->string('nome_original');
            $table->string('mime_type', 160);
            $table->unsignedBigInteger('tamanho_bytes');
            $table->char('sha256', 64)->nullable();
            $table->string('estado_analise', 20)->default('pendente')->index();
            $table->timestamps();
        });

        Schema::create('memorandos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autor_id')->constrained('utilizadores')->restrictOnDelete();
            $table->string('titulo', 200);
            $table->longText('conteudo');
            $table->string('classificacao', 20)->default('privado')->index();
            $table->unsignedInteger('versao')->default(1);
            $table->timestamp('fixado_em')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('participantes_memorando', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memorando_id')->constrained('memorandos')->cascadeOnDelete();
            $table->foreignId('utilizador_id')->constrained('utilizadores')->cascadeOnDelete();
            $table->foreignId('convidado_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->timestamp('aceite_em')->nullable();
            $table->timestamps();
            $table->unique(['memorando_id', 'utilizador_id']);
        });

        Schema::create('ramos_memorando', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memorando_id')->constrained('memorandos')->cascadeOnDelete();
            $table->foreignId('participante_id')->constrained('participantes_memorando')->cascadeOnDelete();
            $table->longText('conteudo');
            $table->unsignedInteger('versao')->default(1);
            $table->timestamps();
            $table->unique(['memorando_id', 'participante_id']);
        });

        Schema::create('notificacoes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });

        Schema::create('registos_auditoria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ator_id')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('acao', 100)->index();
            $table->nullableMorphs('alvo');
            $table->string('endereco_ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('contexto')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('configuracoes', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 120)->unique();
            $table->json('valor')->nullable();
            $table->timestamps();
        });

        Schema::create('copias_seguranca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('criada_por')->nullable()->constrained('utilizadores')->nullOnDelete();
            $table->string('tipo', 20)->default('manual');
            $table->string('estado', 20)->default('pendente')->index();
            $table->string('caminho')->nullable();
            $table->unsignedBigInteger('tamanho_bytes')->nullable();
            $table->text('mensagem')->nullable();
            $table->timestamp('iniciada_em')->nullable();
            $table->timestamp('concluida_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'copias_seguranca', 'configuracoes', 'registos_auditoria', 'notificacoes',
            'ramos_memorando', 'participantes_memorando', 'memorandos', 'anexos',
            'ticket_mensagens', 'tickets', 'dispositivos', 'equipamento_utilizador',
            'equipamentos', 'tipos_equipamento', 'politicas', 'autorizacoes',
            'documentos', 'subsecoes', 'pedidos_perfil', 'utilizadores', 'departamentos',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
