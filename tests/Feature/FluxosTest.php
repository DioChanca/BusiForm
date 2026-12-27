<?php

namespace Tests\Feature;

use App\Models\Configuracao;
use App\Models\Departamento;
use App\Models\Dispositivo;
use App\Models\Documento;
use App\Models\Equipamento;
use App\Models\Memorando;
use App\Models\PedidoPerfil;
use App\Models\Politica;
use App\Models\RegistoAuditoria;
use App\Models\Subsecao;
use App\Models\Ticket;
use App\Models\TipoEquipamento;
use App\Models\Utilizador;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FluxosTest extends TestCase
{
    use RefreshDatabase;

    private Departamento $rh;
    private Departamento $ti;
    private Utilizador $gestor;
    private Utilizador $admin;
    private Utilizador $chefe;
    private Utilizador $membro;
    private Utilizador $tecnico;
    private Utilizador $consultor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');

        $this->rh = Departamento::create(['nome' => 'Recursos Humanos']);
        $this->ti = Departamento::create(['nome' => 'Informática']);
        $this->gestor = $this->conta('gestor');
        $this->admin = $this->conta('administrador');
        $this->chefe = $this->conta('chefe_departamento', $this->rh);
        $this->membro = $this->conta('departamento', $this->rh);
        $this->tecnico = $this->conta('departamento', $this->ti);
        $this->consultor = $this->conta('consultor', $this->ti);
    }

    private function conta(string $perfil, ?Departamento $departamento = null): Utilizador
    {
        return Utilizador::factory()->create(['perfil' => $perfil, 'departamento_id' => $departamento?->id]);
    }

    private function png(string $nome = 'imagem.png'): UploadedFile
    {
        return UploadedFile::fake()->image($nome, 40, 30);
    }

    private function documento(array $dados = []): Documento
    {
        Storage::disk('local')->put('documentos/x.pdf', '%PDF-1.4 teste');

        return Documento::create($dados + [
            'departamento_id' => $this->rh->id, 'autor_id' => $this->chefe->id, 'titulo' => 'Doc', 'classificacao' => 'publico',
            'disco' => 'local', 'caminho' => 'documentos/x.pdf', 'nome_original' => 'x.pdf', 'mime_type' => 'application/pdf', 'tamanho_bytes' => 14, 'publicado_em' => now(),
        ]);
    }

    private function subsecao(array $dados = []): Subsecao
    {
        return Subsecao::create($dados + ['departamento_id' => $this->rh->id, 'criado_por' => $this->chefe->id, 'nome' => 'Sec', 'slug' => 'sec', 'classificacao' => 'publico']);
    }

    private function ticketParaTi(): Ticket
    {
        $this->actingAs($this->membro)->post('/tickets', ['assunto' => 'Rato', 'descricao' => 'Avariou', 'departamento_destino_id' => $this->ti->id])->assertSessionHasNoErrors();

        return Ticket::latest('id')->first();
    }

    public function test_todas_as_paginas_abrem_no_perfil_certo(): void
    {
        $doc = $this->documento();
        $sec = $this->subsecao();
        $politica = Politica::create(['departamento_id' => $this->rh->id, 'autor_id' => $this->chefe->id, 'titulo' => 'P', 'conteudo' => 'x', 'classificacao' => 'publico', 'estado' => 'publicada', 'publicada_em' => now()]);
        $tipo = TipoEquipamento::create(['nome' => 'Portátil', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $equipamento = Equipamento::create(['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo', 'data_aquisicao' => '2026-01-02', 'fatura_caminho' => 'faturas/f.pdf']);
        $dispositivo = Dispositivo::create(['endereco_ip' => '10.0.0.9', 'nome_dispositivo' => 'PC', 'estado' => 'aprovado', 'equipamento_id' => $equipamento->id]);
        $pedido = PedidoPerfil::create(['utilizador_id' => $this->membro->id, 'valores_propostos' => ['nome' => 'Novo', 'telefone' => null]]);
        $ticket = $this->ticketParaTi();
        RegistoAuditoria::registar($this->admin, 'departamento.criado', $this->rh, ['nome' => 'RH']);
        $registo = RegistoAuditoria::where('ator_id', $this->admin->id)->first();

        $comuns = ['/', '/pesquisa?q=e&departamento=&desde=2026-01-01', '/subsecoes', "/subsecoes/{$sec->id}", '/memorandos', '/memorandos/create', '/memorandos/pesquisa?q=a', '/tickets', '/tickets/create', '/notificacoes', '/perfil', '/pedidos-perfil', '/privacidade', '/palavra-passe'];
        $paginas = [
            [$this->gestor, ['/empresa', '/documentos', "/documentos/{$doc->id}", '/utilizadores', '/utilizadores/create', '/equipamentos', '/equipamentos/create', "/equipamentos/{$equipamento->id}", "/equipamentos/{$equipamento->id}/edit", '/tipos-equipamento', '/tipos-equipamento/create', "/tipos-equipamento/{$tipo->id}", "/tipos-equipamento/{$tipo->id}/edit", '/dispositivos', '/dispositivos/create', "/dispositivos/{$dispositivo->id}", "/dispositivos/{$dispositivo->id}/edit", '/auditoria', '/auditoria/registos', "/auditoria/registos/{$registo->id}", '/configuracao', '/copias-seguranca', "/tickets/{$ticket->id}"]],
            [$this->admin, ['/empresa', '/documentos?arquivo=1', '/documentos/create', "/documentos/{$doc->id}/edit", '/departamentos', '/departamentos/create', "/departamentos/{$this->rh->id}", '/politicas', "/politicas/{$politica->id}", '/utilizadores', "/utilizadores/{$this->membro->id}/edit", '/auditoria?de=2026-01-01', "/pedidos-perfil/{$pedido->id}"]],
            [$this->chefe, ['/empresa', '/subsecoes/create', "/subsecoes/{$sec->id}/edit", '/documentos', '/politicas/create', "/politicas/{$politica->id}/edit"]],
            [$this->membro, ["/subsecoes/{$sec->id}/edit", '/documentos/create', "/pedidos-perfil/{$pedido->id}", "/tickets/{$ticket->id}"]],
            [$this->tecnico, ["/tickets/{$ticket->id}"]],
            [$this->consultor, ['/empresa', '/politicas', "/departamentos/{$this->ti->id}"]],
        ];

        foreach ($paginas as [$conta, $urls]) {
            foreach (array_merge($comuns, $urls) as $url) {
                $resposta = $this->actingAs($conta)->get($url);
                $this->assertSame(200, $resposta->status(), "{$conta->perfil} {$url}: ".$resposta->exception?->getMessage());
            }
        }

        $this->actingAs($this->admin)->post('/auditoria/exportar-pdf')->assertOk()->assertSee('Relatório de auditoria');
    }

    public function test_areas_fechadas_por_perfil(): void
    {
        foreach ([$this->admin, $this->chefe, $this->consultor] as $conta) {
            foreach (['/configuracao', '/copias-seguranca', '/equipamentos', '/dispositivos'] as $url) {
                $this->actingAs($conta)->get($url)->assertForbidden();
            }
        }
        $this->actingAs($this->gestor)->get('/politicas')->assertForbidden();
    }

    public function test_ciclo_completo_do_ticket(): void
    {
        $this->actingAs($this->membro)->post('/tickets', ['assunto' => 'A', 'descricao' => 'B'])->assertSessionHasErrors('departamento_destino_id');
        $this->post('/tickets', ['assunto' => 'A', 'descricao' => 'B', 'departamento_destino_id' => $this->ti->id, 'anexos' => [UploadedFile::fake()->create('a.exe', 10, 'application/x-msdownload')]])->assertSessionHasErrors('anexos.0');

        $this->post('/tickets', ['assunto' => 'Rato', 'descricao' => 'Avariou', 'departamento_destino_id' => $this->ti->id, 'prazo_em' => now('Europe/Lisbon')->toDateString(), 'anexos' => [$this->png()]])->assertSessionHasNoErrors();
        $ticket = Ticket::sole();
        $this->assertStringContainsString('_recursos-humanos_', $ticket->numero);
        $this->assertSame('dentro_do_prazo', $ticket->situacaoPrazo());
        $this->assertSame(1, $this->tecnico->notifications()->count());

        $anexo = $ticket->anexos()->sole();
        $this->actingAs($this->tecnico)->get("/anexos/{$anexo->id}")->assertOk();
        $this->actingAs($this->chefe)->get("/anexos/{$anexo->id}")->assertForbidden();
        $this->actingAs($this->admin)->get("/anexos/{$anexo->id}")->assertForbidden();

        // O autor não trata o próprio pedido; quem não participa não o vê; a gestão só vê o estado.
        $this->actingAs($this->membro)->post("/tickets/{$ticket->id}/assumir")->assertForbidden();
        $this->actingAs($this->chefe)->get("/tickets/{$ticket->id}")->assertForbidden();
        $this->actingAs($this->admin)->get("/tickets/{$ticket->id}")->assertOk()->assertDontSee('Avariou')->assertDontSee('Rato');
        $this->actingAs($this->admin)->get('/tickets')->assertDontSee('Rato');
        $this->actingAs($this->admin)->post("/tickets/{$ticket->id}/fechar")->assertForbidden();
        $this->actingAs($this->admin)->post("/tickets/{$ticket->id}/mensagens", ['conteudo' => 'x'])->assertForbidden();

        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/assumir")->assertSessionHasNoErrors();
        $this->actingAs($this->consultor)->post("/tickets/{$ticket->id}/fechar")->assertForbidden();

        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/pendente", ['falta' => 'Qual é o modelo?'])->assertSessionHasNoErrors();
        $this->assertSame('pendente', $ticket->fresh()->estado);
        $this->actingAs($this->membro)->post("/tickets/{$ticket->id}/mensagens", ['conteudo' => 'É o M185'])->assertSessionHasNoErrors();
        $this->assertSame('aberto', $ticket->fresh()->estado);

        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/fechar")->assertSessionHasNoErrors();
        $this->assertSame('fechado', $ticket->fresh()->estado);
        $this->actingAs($this->membro)->post("/tickets/{$ticket->id}/mensagens", ['conteudo' => 'x'])->assertForbidden();
        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/assumir")->assertForbidden();
    }

    public function test_transferir_ticket_e_numeros_unicos_no_mesmo_minuto(): void
    {
        $ticket = $this->ticketParaTi();
        $this->assertNotSame($ticket->numero, $this->ticketParaTi()->numero);

        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/transferir", ['responsavel_id' => $this->chefe->id])->assertSessionHasNoErrors();
        $this->actingAs($this->chefe)->get("/tickets/{$ticket->id}")->assertOk()->assertSee('Avariou');
        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/fechar")->assertForbidden();

        $this->actingAs($this->chefe)->post("/tickets/{$ticket->id}/transferir", ['departamento_destino_id' => $this->ti->id])->assertSessionHasNoErrors();
        $this->actingAs($this->chefe)->get("/tickets/{$ticket->id}")->assertForbidden();

        // Se a conta do responsável for desativada, o pedido volta ao departamento.
        $this->actingAs($this->consultor)->post("/tickets/{$ticket->id}/assumir");
        $this->consultor->delete();
        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/fechar")->assertSessionHasNoErrors();
        $this->assertSame('fechado', $ticket->fresh()->estado);
    }

    public function test_documentos_respeitam_a_classificacao(): void
    {
        $privado = $this->documento(['classificacao' => 'privado']);
        $restrito = $this->documento(['classificacao' => 'restrito']);

        $abre = fn (Utilizador $u, Documento $d) => $this->actingAs($u)->get("/documentos/{$d->id}/ficheiro")->getStatusCode();
        $this->assertSame([200, 200, 200, 403, 403], array_map(fn ($u) => $abre($u, $privado), [$this->admin, $this->chefe, $this->membro, $this->tecnico, $this->gestor]));
        $this->assertSame([200, 200, 403, 403, 403], array_map(fn ($u) => $abre($u, $restrito), [$this->admin, $this->chefe, $this->membro, $this->tecnico, $this->gestor]));

        $this->actingAs($this->tecnico)->post("/documentos/{$restrito->id}/autorizacoes", ['utilizador_id' => $this->tecnico->id])->assertForbidden();
        $this->actingAs($this->chefe)->post("/documentos/{$restrito->id}/autorizacoes", ['utilizador_id' => $this->gestor->id])->assertSessionHasErrors('utilizador_id');
        $this->actingAs($this->chefe)->post("/documentos/{$restrito->id}/autorizacoes", ['departamento_id' => $this->ti->id])->assertSessionHasNoErrors();
        $this->assertSame(200, $abre($this->tecnico, $restrito));
        $this->assertSame(403, $abre($this->membro, $restrito));
        $this->assertTrue(RegistoAuditoria::where('acao', 'documento.consultado')->where('ator_id', $this->tecnico->id)->exists());

        $this->actingAs($this->chefe)->delete('/autorizacoes/'.$restrito->autorizacoes()->sole()->id);
        $this->assertSame(403, $abre($this->tecnico, $restrito));
    }

    public function test_documento_herda_as_restricoes_das_subseccoes_acima(): void
    {
        $topo = $this->subsecao(['classificacao' => 'privado']);
        $dentro = $this->subsecao(['subsecao_pai_id' => $topo->id]);
        $doc = $this->documento(['subsecao_id' => $dentro->id, 'titulo' => 'Escondido']);

        $this->actingAs($this->membro)->get("/documentos/{$doc->id}")->assertOk();
        $this->actingAs($this->tecnico)->get("/documentos/{$doc->id}")->assertForbidden();
        $this->actingAs($this->tecnico)->get("/subsecoes/{$dentro->id}")->assertForbidden();
        $this->actingAs($this->tecnico)->get('/documentos')->assertDontSee('Escondido');
        $this->actingAs($this->tecnico)->get('/pesquisa?q=Escondido')->assertSee('Não foi encontrado nada');
        $this->actingAs($this->membro)->get('/pesquisa?q=Escondido')->assertSee('Recursos Humanos');
    }

    public function test_publicar_substituir_e_arquivar_documento(): void
    {
        // Um ficheiro real: o fake() deduz o tipo pelo nome e não pelo conteúdo.
        $falso = tempnam(sys_get_temp_dir(), 'bf');
        file_put_contents($falso, '<?php echo 1;');
        $this->actingAs($this->membro)->post('/documentos', ['titulo' => 'Guia', 'classificacao' => 'publico', 'ficheiro' => new UploadedFile($falso, 'a.pdf', 'application/pdf', null, true)])->assertSessionHasErrors('ficheiro');
        $this->post('/documentos', ['titulo' => 'Guia', 'classificacao' => 'publico', 'departamento_id' => $this->ti->id, 'ficheiro' => $this->png()])->assertSessionHasNoErrors();
        $doc = Documento::sole();
        $this->assertSame($this->rh->id, $doc->departamento_id);

        $this->actingAs($this->tecnico)->put("/documentos/{$doc->id}", ['titulo' => 'X', 'classificacao' => 'publico'])->assertForbidden();
        $this->actingAs($this->gestor)->post('/documentos', ['titulo' => 'X'])->assertForbidden();

        $this->actingAs($this->membro)->put("/documentos/{$doc->id}", ['titulo' => 'Guia', 'classificacao' => 'publico', 'ficheiro' => $this->png()])->assertSessionHasNoErrors();
        $novo = Documento::latest('id')->first();
        $this->assertSame($doc->id, $novo->substitui_documento_id);
        $this->assertStringEndsWith('v_', $doc->fresh()->titulo);

        // O arquivo é só para consulta do próprio departamento.
        $this->get("/documentos/{$doc->id}")->assertOk();
        $this->get("/documentos/{$doc->id}/edit")->assertForbidden();
        $this->actingAs($this->tecnico)->get("/documentos/{$doc->id}")->assertForbidden();

        $this->actingAs($this->membro)->delete("/documentos/{$novo->id}");
        $this->assertNotNull($novo->fresh()->arquivado_em);

        // O administrador publica através de uma subsecção.
        $sec = $this->subsecao();
        $this->actingAs($this->admin)->post('/documentos', ['titulo' => 'Geral', 'classificacao' => 'publico', 'ficheiro' => $this->png()])->assertSessionHasErrors('subsecao_id');
        $this->post('/documentos', ['titulo' => 'Geral', 'classificacao' => 'publico', 'subsecao_id' => $sec->id, 'ficheiro' => $this->png()])->assertSessionHasNoErrors();
        $this->assertSame($this->rh->id, Documento::where('titulo', 'Geral')->sole()->departamento_id);
    }

    public function test_subseccoes_limites_de_edicao_e_hierarquia(): void
    {
        $this->actingAs($this->chefe)->post('/subsecoes', ['nome' => 'Formações', 'classificacao' => 'publico', 'departamento_id' => $this->ti->id])->assertSessionHasNoErrors();
        $pai = Subsecao::sole();
        $this->assertSame($this->rh->id, $pai->departamento_id);
        $this->post('/subsecoes', ['nome' => '2026', 'classificacao' => 'publico', 'subsecao_pai_id' => $pai->id])->assertSessionHasNoErrors();
        $filha = Subsecao::latest('id')->first();

        $this->put("/subsecoes/{$pai->id}", ['nome' => 'Formações', 'classificacao' => 'publico', 'subsecao_pai_id' => $filha->id])->assertSessionHasErrors('subsecao_pai_id');
        $this->delete("/subsecoes/{$pai->id}")->assertSessionHasErrors('subsecao');

        $this->actingAs($this->membro)->put("/subsecoes/{$pai->id}", ['nome' => 'Alterado', 'classificacao' => 'privado', 'conteudo' => 'Texto'])->assertSessionHasNoErrors();
        $this->assertSame(['Formações', 'publico', '<p>Texto</p>'], array_values($pai->fresh()->only('nome', 'classificacao', 'conteudo')));
        $this->actingAs($this->tecnico)->put("/subsecoes/{$pai->id}", ['conteudo' => 'x'])->assertForbidden();
        $this->actingAs($this->consultor)->get('/empresa')->assertSee('Formações');
    }

    public function test_politicas_do_departamento(): void
    {
        $chefeTi = $this->conta('chefe_departamento', $this->ti);
        $dados = ['titulo' => 'Horários do RH', 'conteudo' => 'Regras', 'classificacao' => 'privado'];
        // O departamento enviado no formulário é ignorado.
        $this->actingAs($this->chefe)->post('/politicas', $dados + ['departamento_id' => $this->ti->id])->assertSessionHasNoErrors();
        $politica = Politica::sole();
        $this->assertSame($this->rh->id, $politica->departamento_id);
        $this->assertSame(1, $this->membro->notifications()->count());
        $this->assertSame(0, $this->tecnico->notifications()->count());

        $this->actingAs($this->membro)->get("/politicas/{$politica->id}")->assertOk();
        $this->get("/departamentos/{$this->rh->id}")->assertOk()->assertSee('Horários do RH')->assertSee($this->chefe->nome)->assertDontSee('Arquivar');
        $this->get('/')->assertOk()->assertDontSee('Horários do RH');
        $this->put("/politicas/{$politica->id}", $dados)->assertForbidden();

        foreach ([$this->tecnico, $this->consultor, $chefeTi, $this->gestor] as $deFora) {
            $this->actingAs($deFora)->get("/politicas/{$politica->id}")->assertForbidden();
            $this->get("/departamentos/{$this->rh->id}")->assertForbidden();
        }
        $this->actingAs($chefeTi)->put("/politicas/{$politica->id}", $dados)->assertForbidden();
        $this->actingAs($this->admin)->get("/departamentos/{$this->rh->id}")->assertOk()->assertSee('Horários do RH');
        $this->delete("/politicas/{$politica->id}")->assertForbidden();

        // Restrita: nem o próprio departamento lê sem autorização.
        $this->actingAs($this->chefe)->put("/politicas/{$politica->id}", ['classificacao' => 'restrito'] + $dados)->assertSessionHasNoErrors();
        $this->get("/politicas/{$politica->id}")->assertOk()->assertSee('Quem tem acesso');
        $this->actingAs($this->membro)->get("/politicas/{$politica->id}")->assertForbidden();
        $this->post("/politicas/{$politica->id}/autorizacoes", ['utilizador_id' => $this->membro->id])->assertForbidden();
        $this->actingAs($this->chefe)->post("/politicas/{$politica->id}/autorizacoes", ['departamento_id' => $this->ti->id])->assertSessionHasNoErrors();
        foreach ([$this->tecnico, $this->consultor] as $conta) {
            $this->actingAs($conta)->get("/politicas/{$politica->id}")->assertOk();
            $this->get("/departamentos/{$this->ti->id}")->assertOk()->assertSee('Horários do RH');
        }
        $this->actingAs($this->membro)->get("/politicas/{$politica->id}")->assertForbidden();

        // Pública: todos leem na página principal e a lista de acessos desaparece.
        $this->actingAs($this->chefe)->put("/politicas/{$politica->id}", ['classificacao' => 'publico'] + $dados)->assertSessionHasNoErrors();
        $this->assertSame(0, $politica->autorizacoes()->count());
        $this->actingAs($this->tecnico)->get('/')->assertOk()->assertSee('Horários do RH');

        // Um rascunho antigo continua escondido.
        $politica->update(['estado' => 'rascunho']);
        $this->get("/politicas/{$politica->id}")->assertForbidden();
        $this->actingAs($this->chefe)->get("/politicas/{$politica->id}")->assertOk();
    }

    public function test_parque_informatico_numa_so_entrada(): void
    {
        foreach (['/equipamentos', '/tipos-equipamento', '/tipos-equipamento/create', '/dispositivos'] as $url) {
            $html = $this->actingAs($this->gestor)->get($url)->assertOk()->getContent();
            preg_match('/<aside.*?<\/aside>/s', $html, $menu);
            $this->assertMatchesRegularExpression('/equipamentos" +aria-current="page"/', $menu[0], $url);
            $this->assertStringContainsString('Parque informático', $menu[0]);
            $this->assertStringNotContainsString('dispositivos', $menu[0]);
            preg_match('/<nav[^>]*aria-label="Parque informático"[^>]*>.*?<\/nav>/s', $html, $separadores);
            foreach (['/equipamentos"', '/tipos-equipamento"', '/dispositivos"'] as $destino) {
                $this->assertStringContainsString($destino, $separadores[0]);
            }
            $this->assertSame(1, substr_count($separadores[0], 'aria-current="page"'), $url);
        }
        $this->get('/utilizadores')->assertOk()->assertDontSee('aria-label="Parque informático"', false);
        $this->actingAs($this->admin)->get('/')->assertDontSee('Parque informático');
    }

    public function test_utilizadores_e_pedidos_de_perfil_numa_so_entrada(): void
    {
        $pedido = PedidoPerfil::create(['utilizador_id' => $this->membro->id, 'valores_propostos' => ['nome' => 'Novo']]);
        foreach ([[$this->admin, ['/utilizadores', '/utilizadores/create', '/pedidos-perfil', "/pedidos-perfil/{$pedido->id}"]], [$this->gestor, ['/utilizadores', '/pedidos-perfil']]] as [$conta, $urls]) {
            foreach ($urls as $url) {
                $html = $this->actingAs($conta)->get($url)->assertOk()->getContent();
                preg_match('/<aside.*?<\/aside>/s', $html, $menu);
                $this->assertMatchesRegularExpression('~/utilizadores" +aria-current="page"~', $menu[0], $url);
                $this->assertStringNotContainsString('Pedidos de perfil', $menu[0]);
                preg_match('/<nav[^>]*data-separadores>.*?<\/nav>/s', $html, $separadores);
                $this->assertSame(1, substr_count($separadores[0], 'aria-current="page"'), $url);
                $this->assertStringContainsString('/pedidos-perfil"', $separadores[0]);
            }
        }
        // Quem não gere contas abre o seu pedido sem ver estes separadores.
        $this->actingAs($this->membro)->get("/pedidos-perfil/{$pedido->id}")->assertOk()->assertDontSee('data-separadores', false);
    }

    public function test_departamentos_numa_so_entrada(): void
    {
        $sec = $this->subsecao();
        $meu = fn ($conta) => "/departamentos/{$conta->departamento_id}";
        $casos = [
            [$this->gestor, ['/empresa', '/subsecoes']],
            [$this->admin, ['/empresa', '/subsecoes', '/departamentos']],
            [$this->chefe, [$meu($this->chefe), '/empresa', '/subsecoes']],
            [$this->membro, [$meu($this->membro), '/subsecoes']],
            [$this->consultor, [$meu($this->consultor), '/empresa', '/subsecoes']],
        ];
        foreach ($casos as [$conta, $paginas]) {
            foreach ([...$paginas, "/subsecoes/{$sec->id}"] as $url) {
                $html = $this->actingAs($conta)->get($url)->assertOk()->getContent();
                preg_match('/<aside.*?<\/aside>/s', $html, $menu);
                $this->assertSame(1, substr_count($menu[0], 'aria-current="page"'), "{$conta->perfil} $url");
                $this->assertMatchesRegularExpression('~'.preg_quote($paginas[0]).'" +aria-current="page"~', $menu[0], "{$conta->perfil} $url");
                foreach (['Subsecções', 'Diretório da empresa', 'O meu departamento'] as $antiga) {
                    $this->assertStringNotContainsString($antiga, $menu[0]);
                }
                preg_match('/<nav[^>]*data-separadores>.*?<\/nav>/s', $html, $separadores);
                preg_match_all('~href="https?://[^/"]+([^"]+)"~', $separadores[0], $m);
                $this->assertSame($paginas, $m[1], "{$conta->perfil} $url");
                $this->assertSame(1, substr_count($separadores[0], 'aria-current="page"'), "{$conta->perfil} $url");
            }
        }
        $this->actingAs($this->admin)->get("/departamentos/{$this->rh->id}")->assertOk()->assertSee('data-separadores', false);
        $this->get('/documentos')->assertOk()->assertDontSee('data-separadores', false);
    }

    public function test_equipamento_associa_pessoas_ao_criar(): void
    {
        $pc = TipoEquipamento::create(['nome' => 'PC', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $impressora = TipoEquipamento::create(['nome' => 'Impressora', 'modo_associacao' => 'departamento', 'ativo' => true]);
        $duas = [$this->membro->id, $this->chefe->id];
        $this->actingAs($this->gestor)->get('/equipamentos/create')->assertOk()->assertSee('name="pessoas[]"', false)->assertSee($this->membro->identificacao());

        $criar = fn ($tipo, $pessoas) => $this->post('/equipamentos', ['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo', 'pessoas' => $pessoas]);
        $criar($pc, $duas)->assertSessionHasErrors('pessoas');
        $criar($pc, [999999])->assertSessionHasErrors('pessoas.0');
        $this->assertSame(0, Equipamento::count());

        $criar($pc, [$this->membro->id])->assertSessionHasNoErrors();
        $eq = Equipamento::latest('id')->first();
        $this->assertSame([$this->membro->id], $eq->utilizadoresAtivos->modelKeys());
        $this->assertSame($this->gestor->id, $eq->utilizadoresAtivos->first()->pivot->associado_por);
        $criar($impressora, $duas)->assertSessionHasNoErrors();
        $this->assertSame(2, Equipamento::latest('id')->first()->utilizadoresAtivos()->count());
        $criar($pc, [])->assertSessionHasNoErrors();
    }

    public function test_administradores_pertencem_a_administracao(): void
    {
        $adm = Departamento::administracao();
        $this->assertSame($adm->id, $this->admin->fresh()->departamento_id);
        $this->assertSame(1, Departamento::where('administracao', true)->count());
        $this->assertNull($this->gestor->fresh()->departamento_id);

        // Um administrador novo entra sozinho, mesmo que o pedido traga outro departamento.
        $this->actingAs($this->gestor)->post('/utilizadores', ['nome' => 'Outro Admin', 'nome_utilizador' => 'outroadmin', 'email' => 'outro@exemplo.test', 'perfil' => 'administrador', 'departamento_id' => $this->rh->id])->assertSessionHasNoErrors();
        $outro = Utilizador::where('nome_utilizador', 'outroadmin')->sole();
        $this->assertSame($adm->id, $outro->departamento_id);
        $outro->update(['alterar_password' => false]);

        // O nome pode mudar, mas o departamento não se arquiva nem se duplica.
        $this->actingAs($this->admin)->put("/departamentos/{$adm->id}", ['nome' => 'Direção'])->assertSessionHasNoErrors();
        $this->delete("/departamentos/{$adm->id}")->assertSessionHasErrors('nome');
        $this->get("/departamentos/{$adm->id}")->assertOk()->assertSee('Outro Admin')->assertDontSee('Arquivar');
        $this->assertSame($adm->id, Departamento::administracao()->id);

        // O administrador gere as subsecções da Administração, e só essas.
        $this->post('/subsecoes', ['nome' => 'Atas', 'classificacao' => 'privado', 'conteudo' => '<p>Ata</p>'])->assertSessionHasNoErrors();
        $atas = Subsecao::where('nome', 'Atas')->sole();
        $this->assertSame($adm->id, $atas->departamento_id);
        $this->get("/subsecoes/{$atas->id}/edit")->assertOk();
        $this->actingAs($outro)->put("/subsecoes/{$atas->id}", ['nome' => 'Atas', 'classificacao' => 'privado', 'conteudo' => '<p>Nova</p>'])->assertSessionHasNoErrors();
        $this->assertStringContainsString('Nova', $atas->fresh()->conteudo);
        $doRh = $this->subsecao();
        $this->get("/subsecoes/{$doRh->id}")->assertOk()->assertDontSee('Nova subsecção aqui');
        $this->get("/subsecoes/{$doRh->id}/edit")->assertForbidden();
        $this->delete("/subsecoes/{$doRh->id}")->assertForbidden();
        foreach ([$this->chefe, $this->membro, $this->gestor] as $conta) {
            $this->actingAs($conta)->get("/subsecoes/{$atas->id}")->assertForbidden();
        }

        // Um pedido enviado à Administração chega a todos os administradores e só eles o tratam.
        $this->actingAs($this->membro)->post('/tickets', ['assunto' => 'A', 'descricao' => 'Conversa', 'departamento_destino_id' => $adm->id])->assertSessionHasNoErrors();
        $ticket = Ticket::latest('id')->first();
        $this->assertSame(1, $outro->notifications()->count());
        $this->actingAs($this->chefe)->post("/tickets/{$ticket->id}/assumir")->assertForbidden();
        $this->actingAs($this->admin)->post("/tickets/{$ticket->id}/assumir")->assertSessionHasNoErrors();

        // E pode receber equipamento como os outros departamentos.
        $tipo = TipoEquipamento::create(['nome' => 'PC', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $this->actingAs($this->gestor)->get('/equipamentos/create')->assertOk()->assertSee('data-departamento="'.$adm->id.'"', false);
        $this->post('/equipamentos', ['tipo_equipamento_id' => $tipo->id, 'departamento_id' => $adm->id, 'marca' => 'HP', 'estado' => 'ativo', 'pessoas' => [$this->admin->id]])->assertSessionHasNoErrors();
        $this->assertSame(1, $this->admin->equipamentosAtivos()->count());
    }

    public function test_equipamento_de_todo_o_departamento(): void
    {
        $pc = TipoEquipamento::create(['nome' => 'PC', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $impressora = TipoEquipamento::create(['nome' => 'Impressora', 'modo_associacao' => 'departamento', 'ativo' => true]);
        $dados = ['tipo_equipamento_id' => $impressora->id, 'departamento_id' => $this->rh->id, 'marca' => 'HP', 'estado' => 'ativo', 'todo_departamento' => '1'];

        $this->actingAs($this->gestor)->post('/equipamentos', ['tipo_equipamento_id' => $pc->id] + $dados)->assertSessionHasErrors('todo_departamento');
        $this->post('/equipamentos', ['departamento_id' => ''] + $dados)->assertSessionHasErrors('todo_departamento');
        $this->post('/equipamentos', $dados + ['pessoas' => [$this->tecnico->id]])->assertSessionHasNoErrors();
        $eq = Equipamento::sole();
        $url = "/equipamentos/{$eq->id}";
        $tem = fn (Utilizador $u) => $u->fresh()->equipamentosAtivos()->whereKey($eq->id)->exists();

        // Vale para quem está no departamento, incluindo quem entra depois; não para os outros.
        $this->assertSame(0, $eq->utilizadoresAtivos()->count());
        $this->assertTrue($tem($this->membro) && $tem($this->chefe));
        $this->assertFalse($tem($this->tecnico) || $tem($this->admin));
        $this->tecnico->update(['departamento_id' => $this->rh->id]);
        $this->assertTrue($tem($this->tecnico));
        $this->tecnico->update(['departamento_id' => $this->ti->id]);

        $texto = 'Todo o departamento (Recursos Humanos)';
        $this->get('/equipamentos')->assertOk()->assertSee($texto);
        $this->get($url)->assertOk()->assertSee($texto)->assertDontSee('name="utilizador_id"', false);
        $this->post("$url/utilizadores", ['utilizador_id' => $this->membro->id])->assertSessionHasErrors('utilizador_id');
        $this->patch("/tipos-equipamento/{$impressora->id}", ['nome' => 'Impressora', 'modo_associacao' => 'pessoa', 'ativo' => 1])->assertSessionHasErrors('modo_associacao');
        $this->put($url, ['tipo_equipamento_id' => $pc->id] + $dados)->assertSessionHasErrors('tipo_equipamento_id');
        $this->put($url, $dados)->assertSessionHasNoErrors();
        $this->assertTrue($eq->fresh()->todo_departamento);

        // O pedido e o login por dispositivo respeitam a associação.
        $pedido = ['assunto' => 'A', 'descricao' => 'B', 'departamento_destino_id' => $this->ti->id, 'equipamentos' => [$eq->id]];
        $this->actingAs($this->membro)->post('/tickets', $pedido)->assertSessionHasNoErrors();
        $this->actingAs($this->tecnico)->post('/tickets', $pedido)->assertSessionHasErrors('equipamentos.0');
        $dispositivo = Dispositivo::create(['endereco_ip' => '127.0.0.1', 'nome_dispositivo' => 'X', 'estado' => 'aprovado', 'equipamento_id' => $eq->id]);
        $this->actingAs($this->gestor)->get("/dispositivos/{$dispositivo->id}")->assertOk()->assertSee($texto);

        // Trocar entre pessoas e departamento na página do equipamento.
        $this->actingAs($this->membro)->delete("$url/todo-departamento")->assertForbidden();
        $this->actingAs($this->gestor)->delete("$url/todo-departamento")->assertSessionHasNoErrors();
        $this->assertFalse($tem($this->membro));
        $this->get($url)->assertOk()->assertSee('value="departamento"', false)->assertSee($this->membro->identificacao())->assertDontSee($this->tecnico->identificacao());
        $this->post("$url/utilizadores", ['utilizador_id' => $this->membro->id])->assertSessionHasNoErrors();
        $this->post("$url/utilizadores", ['utilizador_id' => 'departamento'])->assertSessionHasNoErrors();
        $this->assertSame(0, $eq->utilizadoresAtivos()->count());
        $this->assertTrue($tem($this->chefe));
        $this->put($url, ['departamento_id' => ''] + $dados)->assertSessionHasNoErrors();
        $this->assertFalse($eq->fresh()->todo_departamento);
        $this->post("$url/utilizadores", ['utilizador_id' => 'departamento'])->assertSessionHasErrors('utilizador_id');
    }

    public function test_reparacoes_internas_e_externas(): void
    {
        $tipo = TipoEquipamento::create(['nome' => 'PC', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $base = ['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP'];
        $hoje = now('Europe/Lisbon')->toDateString();
        $ontem = now('Europe/Lisbon')->subDay()->toDateString();
        $amanha = now('Europe/Lisbon')->addDay()->toDateString();
        $interna = ['local' => 'informatica', 'empresa' => 'Ignorada', 'avaria' => 'Não liga', 'enviado_em' => $ontem];
        $externa = ['local' => 'externo', 'empresa' => 'Repara Lda', 'avaria' => 'Ecrã partido', 'enviado_em' => $hoje, 'previsto_em' => $amanha];

        // Criado já em reparação: é preciso dizer onde está.
        $this->actingAs($this->gestor)->post('/equipamentos', $base + ['estado' => 'em_reparacao'])->assertSessionHasErrors(['local', 'avaria', 'enviado_em']);
        $this->post('/equipamentos', $base + ['estado' => 'em_reparacao'] + $interna)->assertSessionHasNoErrors();
        $eq = Equipamento::sole();
        $url = "/equipamentos/{$eq->id}";
        $this->assertSame('em_reparacao', $eq->estado);
        $this->assertNull($eq->reparacaoAberta->empresa);
        $this->get('/equipamentos')->assertOk()->assertSee('Departamento de Informática');
        $this->get($url)->assertOk()->assertSee('Não liga')->assertSee('Concluir reparação')->assertDontSee('Enviar para reparação');
        $this->get("$url/edit")->assertOk()->assertDontSee('name="estado"', false);

        // Com reparação em curso não se abre outra nem se muda o estado na edição.
        $this->post("$url/reparacoes", $externa)->assertSessionHasErrors('local');
        $this->put($url, $base + ['estado' => 'ativo'])->assertSessionHasNoErrors();
        $this->assertSame('em_reparacao', $eq->fresh()->estado);

        $fim = ['concluida_em' => $hoje, 'resultado' => 'Fonte trocada', 'estado_final' => 'ativo'];
        $this->patch("$url/reparacoes/concluir", ['concluida_em' => '2000-01-01'] + $fim)->assertSessionHasErrors('concluida_em');
        $this->patch("$url/reparacoes/concluir", ['estado_final' => 'em_reparacao'] + $fim)->assertSessionHasErrors('estado_final');
        $this->patch("$url/reparacoes/concluir", $fim)->assertSessionHasNoErrors();
        $this->assertSame('ativo', $eq->fresh()->estado);
        $this->patch("$url/reparacoes/concluir", $fim)->assertSessionHasErrors('concluida_em');
        $this->get($url)->assertOk()->assertSee('Fonte trocada')->assertSee('Enviar para reparação');

        // Externa: exige a empresa e datas coerentes.
        $this->post("$url/reparacoes", ['empresa' => ''] + $externa)->assertSessionHasErrors('empresa');
        $this->post("$url/reparacoes", ['enviado_em' => $amanha] + $externa)->assertSessionHasErrors('enviado_em');
        $this->post("$url/reparacoes", ['previsto_em' => $ontem] + $externa)->assertSessionHasErrors('previsto_em');
        $this->post("$url/reparacoes", $externa)->assertSessionHasNoErrors();
        $this->get('/equipamentos')->assertSee('Externo: Repara Lda');
        $this->assertSame(2, $eq->reparacoes()->count());

        $this->actingAs($this->admin)->post("$url/reparacoes", $externa)->assertForbidden();
        $this->patch("$url/reparacoes/concluir", $fim)->assertForbidden();
        $this->actingAs($this->gestor)->delete($url)->assertSessionHasNoErrors();
        $this->assertSame(0, $eq->reparacaoAberta()->count());
    }

    public function test_fatura_do_equipamento_em_ficheiro(): void
    {
        $pdf = fn () => UploadedFile::fake()->createWithContent('f.pdf', "%PDF-1.4\n%%EOF");
        $tipo = TipoEquipamento::create(['nome' => 'Portátil', 'modo_associacao' => 'pessoa', 'ativo' => true]);
        $dados = ['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo'];

        // É opcional.
        $this->actingAs($this->gestor)->post('/equipamentos', $dados)->assertSessionHasNoErrors();
        $item = Equipamento::sole();
        $this->assertNull($item->fatura_caminho);
        $this->get("/equipamentos/{$item->id}/fatura")->assertNotFound();
        $this->get("/equipamentos/{$item->id}/edit")->assertOk()->assertDontSee('Localização')->assertDontSee('Retirar a fatura');

        $this->put("/equipamentos/{$item->id}", $dados + ['fatura' => $pdf()])->assertSessionHasNoErrors();
        $primeira = $item->fresh()->fatura_caminho;
        $this->get("/equipamentos/{$item->id}")->assertOk()->assertSee('Abrir fatura')->assertDontSee('Localização');
        $this->get("/equipamentos/{$item->id}/fatura")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($this->admin)->get("/equipamentos/{$item->id}/fatura")->assertForbidden();

        // Guardar sem ficheiro mantém a fatura; substituir e retirar apagam a anterior.
        $this->actingAs($this->gestor)->put("/equipamentos/{$item->id}", $dados)->assertSessionHasNoErrors();
        $this->assertSame($primeira, $item->fresh()->fatura_caminho);
        $this->put("/equipamentos/{$item->id}", $dados + ['fatura' => $pdf()])->assertSessionHasNoErrors();
        $segunda = $item->fresh()->fatura_caminho;
        Storage::disk('local')->assertMissing($primeira)->assertExists($segunda);
        $this->put("/equipamentos/{$item->id}", $dados + ['retirar_fatura' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($item->fresh()->fatura_caminho);
        Storage::disk('local')->assertMissing($segunda);
    }

    public function test_pedido_aceita_pdf_e_so_mostra_a_quem_participa(): void
    {
        $pdf = fn () => UploadedFile::fake()->createWithContent('Fatura.pdf', "%PDF-1.4\n%%EOF");
        $this->actingAs($this->membro)->post('/tickets', ['assunto' => 'A', 'descricao' => 'B', 'departamento_destino_id' => $this->ti->id, 'anexos' => [$pdf()]])->assertSessionHasNoErrors();
        $ticket = Ticket::latest('id')->first();
        $this->actingAs($this->tecnico)->post("/tickets/{$ticket->id}/mensagens", ['conteudo' => 'Segue', 'anexos' => [$pdf()]])->assertSessionHasNoErrors();
        $this->assertSame(2, $ticket->anexos()->count());
        $this->get("/tickets/{$ticket->id}")->assertOk()->assertSee('Fatura.pdf');
        $anexo = $ticket->anexos()->first();
        $this->get("/anexos/{$anexo->id}")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        foreach ([$this->chefe, $this->admin, $this->gestor] as $deFora) {
            $this->actingAs($deFora)->get("/anexos/{$anexo->id}")->assertForbidden();
        }
    }

    public function test_editor_guarda_formatacao_e_imagens(): void
    {
        $ficheiro = $this->png();
        $png = 'data:image/png;base64,'.base64_encode(file_get_contents($ficheiro->getRealPath()));
        $html = '<div><h1>Férias</h1><p>Olá <b>equipa</b> &amp; <i>chefe</i><br>linha</p><ul><li>Um<ul><li>Dentro</li></ul></li></ul><blockquote>Nota</blockquote><p><a href="https://exemplo.pt/?a=1&amp;b=2">ver</a><img src="'.$png.'" alt="Mapa &quot;novo&quot;"></p></div>';
        $this->actingAs($this->chefe)->post('/subsecoes', ['nome' => 'Editor', 'classificacao' => 'privado', 'conteudo' => $html])->assertSessionHasNoErrors();
        $sec = Subsecao::where('nome', 'Editor')->sole();
        $imagem = \App\Support\TextoRico::imagensUsadas($sec->conteudo)[0];
        $this->assertSame('<h2>Férias</h2><p>Olá <strong>equipa</strong> &amp; <em>chefe</em><br>linha</p><ul><li>Um<ul><li>Dentro</li></ul></li></ul><blockquote><p>Nota</p></blockquote><p><a href="https://exemplo.pt/?a=1&amp;b=2" target="_blank" rel="noopener noreferrer">ver</a><img src="imagem:'.$imagem.'" alt="Mapa &quot;novo&quot;"></p>', $sec->conteudo);

        // A imagem segue o acesso da subsecção.
        $url = "/subsecoes/{$sec->id}/imagens/{$imagem}";
        $this->get("/subsecoes/{$sec->id}")->assertOk()->assertSee('src="'.$url.'"', false);
        $this->actingAs($this->membro)->get($url)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($this->tecnico)->get($url)->assertForbidden();
        $this->get("/subsecoes/{$sec->id}/imagens/..%2F..%2F.env")->assertNotFound();

        // Guardar de novo o que o editor mostra não altera nada; retirar a imagem apaga o ficheiro.
        $antes = $sec->conteudo;
        $this->actingAs($this->membro)->get("/subsecoes/{$sec->id}/edit")->assertOk()->assertSee('data-editor', false);
        $this->put("/subsecoes/{$sec->id}", ['conteudo' => '<div>'.$sec->conteudoHtml().'</div>'])->assertSessionHasNoErrors();
        $this->assertSame($antes, $sec->fresh()->conteudo);
        Storage::disk('local')->assertExists("subsecoes/{$sec->id}/{$imagem}");
        $this->put("/subsecoes/{$sec->id}", ['conteudo' => '<div><p>Só texto</p></div>'])->assertSessionHasNoErrors();
        Storage::disk('local')->assertMissing("subsecoes/{$sec->id}/{$imagem}");

        // Falsas imagens são recusadas e o texto não se perde.
        $falsa = '<div><p>Fica</p><img src="data:image/png;base64,'.base64_encode('<svg onload=alert(1)>').'"></div>';
        $this->from("/subsecoes/{$sec->id}/edit")->put("/subsecoes/{$sec->id}", ['conteudo' => $falsa])->assertSessionHasErrors('conteudo');
        $this->get("/subsecoes/{$sec->id}/edit")->assertOk()->assertSee('Fica');
        $this->assertSame('<p>Só texto</p>', $sec->fresh()->conteudo);
        $this->put("/subsecoes/{$sec->id}", ['conteudo' => '<div><p><br></p></div>'])->assertSessionHasNoErrors();
        $this->assertNull($sec->fresh()->conteudo);
    }

    public function test_editor_retira_codigo_perigoso(): void
    {
        $ataques = [
            '<p>ok<script>alert(1)</script></p>', '<p onclick="alert(1)">ok</p>', '<p><img src=x onerror=alert(1)>ok</p>',
            '<p><a href="javascript:alert(1)">ok</a></p>', "<p><a href=\"java\tscript:alert(1)\">ok</a></p>", '<p><a href="//mau.test">ok</a></p>',
            '<p><a href=\'https://x.pt/" onmouseover="alert(1)\'>ok</a></p>', '<p>ok</p><iframe src="https://mau.test"></iframe>',
            '<p><img src="https://mau.test/espia.png">ok</p>', '<p>ok<svg><style><img src=x onerror=alert(1)></style></svg></p>',
            '<p style="position:fixed">ok</p><form action="https://mau.test"><input name="p"></form>', '<div>ok<math><mtext></p><style><!--</style><img title="--&gt;&lt;img src=1 onerror=alert(1)&gt;"></math></div>',
        ];
        foreach ($ataques as $ataque) {
            $sec = $this->subsecao(['conteudo' => $ataque]); // gravado sem passar pela limpeza
            foreach ([(string) \App\Support\TextoRico::guardar($ataque, 1), (string) $sec->conteudoHtml()] as $limpo) {
                $this->assertStringContainsString('ok', $limpo);
                $dom = new \DOMDocument;
                @$dom->loadHTML('<body>'.$limpo.'</body>');
                foreach ($dom->getElementsByTagName('body')->item(0)->getElementsByTagName('*') as $no) {
                    $this->assertContains($no->nodeName, ['p', 'a', 'br', 'h2', 'h3', 'ul', 'ol', 'li', 'strong', 'em', 'u', 'blockquote'], $ataque);
                    foreach ($no->attributes as $atributo) {
                        $this->assertContains($atributo->nodeName, ['href', 'target', 'rel'], $ataque);
                    }
                    $this->assertMatchesRegularExpression('~^(|https://x\.pt/.*)$~', $no->getAttribute('href'), $ataque);
                }
            }
        }

        // Texto anterior ao editor mantém as linhas e não é lido como código.
        $antigo = $this->subsecao(['conteudo' => "Linha 1\nse a < b <b>x</b>"]);
        $this->assertSame('<p>Linha 1<br>se a &lt; b &lt;b&gt;x&lt;/b&gt;</p>', (string) $antigo->conteudoHtml());
        \App\Support\TextoRico::guardar(str_repeat('<div>', 20000).'fundo', 1);
    }

    public function test_consultor_so_consulta_os_documentos_permitidos(): void
    {
        $sec = $this->subsecao();
        $fechada = $this->subsecao(['nome' => 'Fechada', 'slug' => 'fechada', 'classificacao' => 'privado']);
        $publico = $this->documento(['titulo' => 'Doc aberto', 'subsecao_id' => $sec->id]);
        $doTi = $this->documento(['titulo' => 'Doc do TI', 'classificacao' => 'privado', 'departamento_id' => $this->ti->id]);
        $proibidos = [
            $this->documento(['titulo' => 'Doc privado RH', 'classificacao' => 'privado']),
            $restrito = $this->documento(['titulo' => 'Doc restrito RH', 'classificacao' => 'restrito']),
            $this->documento(['titulo' => 'Doc em fechada', 'subsecao_id' => $fechada->id]),
            $this->documento(['titulo' => 'Doc arquivado', 'arquivado_em' => now()]),
        ];
        foreach ([$publico, $doTi, ...$proibidos] as $d) {
            \Illuminate\Support\Facades\Storage::disk($d->disco ?? 'local')->put($d->caminho, 'x');
        }

        $this->actingAs($this->consultor);
        foreach ([$publico, $doTi] as $d) {
            $this->get("/documentos/{$d->id}")->assertOk()->assertDontSee('Arquivar');
            $this->get("/documentos/{$d->id}/ficheiro")->assertOk();
        }
        foreach ($proibidos as $d) {
            $this->get("/documentos/{$d->id}")->assertForbidden();
            $this->get("/documentos/{$d->id}/ficheiro")->assertForbidden();
        }
        foreach (['/documentos', '/documentos?arquivo=1', '/pesquisa?q=Doc'] as $url) {
            $pagina = $this->get($url)->assertOk()->assertSee('Doc aberto')->assertSee('Doc do TI')->assertDontSee('Publicar documento');
            foreach ($proibidos as $d) {
                $pagina->assertDontSee($d->titulo);
            }
        }
        $this->get("/subsecoes/{$sec->id}")->assertOk()->assertSee('Doc aberto')->assertDontSee('Publicar documento aqui');

        // Não publica, não altera, não arquiva, não dá acessos.
        $this->get('/documentos/create')->assertForbidden();
        $this->post('/documentos', ['titulo' => 'X'])->assertForbidden();
        $this->get("/documentos/{$doTi->id}/edit")->assertForbidden();
        $this->put("/documentos/{$doTi->id}", ['titulo' => 'X'])->assertForbidden();
        $this->delete("/documentos/{$doTi->id}")->assertForbidden();
        $this->post("/documentos/{$restrito->id}/autorizacoes", ['utilizador_id' => $this->consultor->id])->assertForbidden();

        // Com autorização passa a ver o restrito.
        $this->actingAs($this->chefe)->post("/documentos/{$restrito->id}/autorizacoes", ['utilizador_id' => $this->consultor->id])->assertSessionHasNoErrors();
        $this->actingAs($this->consultor)->get("/documentos/{$restrito->id}")->assertOk();
    }

    public function test_barra_de_departamentos_e_subsecoes(): void
    {
        $pai = $this->subsecao(['nome' => 'Formações', 'slug' => 'formacoes', 'conteudo' => 'Plano anual']);
        $filha = $this->subsecao(['nome' => 'Ano 2026', 'slug' => '2026', 'subsecao_pai_id' => $pai->id]);
        $this->subsecao(['nome' => 'Salários', 'slug' => 'salarios', 'classificacao' => 'privado']);
        $oculta = $this->subsecao(['nome' => 'Processos', 'slug' => 'processos', 'classificacao' => 'restrito']);
        $this->subsecao(['nome' => 'Dentro da oculta', 'slug' => 'dentro', 'subsecao_pai_id' => $oculta->id]);
        $this->documento(['titulo' => 'Calendário', 'subsecao_id' => $filha->id]);

        $barra = function ($conta) {
            preg_match('/<nav[^>]*aria-label="Departamentos".*?<\/nav>/s', $this->actingAs($conta)->get('/tickets')->assertOk()->getContent(), $m);

            return html_entity_decode($m[0] ?? '');
        };
        foreach ([$this->gestor, $this->admin, $this->chefe, $this->membro, $this->tecnico, $this->consultor] as $conta) {
            $html = $barra($conta);
            foreach (['Recursos Humanos', 'Informática', 'Formações', 'Ano 2026'] as $texto) {
                $this->assertStringContainsString($texto, $html, $conta->perfil);
            }
        }
        foreach ([$this->gestor, $this->tecnico, $this->consultor] as $conta) {
            foreach (['Salários', 'Processos', 'Dentro da oculta'] as $texto) {
                $this->assertStringNotContainsString($texto, $barra($conta), $conta->perfil);
            }
        }
        $this->assertStringContainsString('Salários', $barra($this->membro));
        $this->assertStringNotContainsString('Processos', $barra($this->membro));
        $this->assertStringContainsString('Dentro da oculta', $barra($this->chefe));

        // A página mostra o texto e os documentos.
        $this->actingAs($this->tecnico)->get("/subsecoes/{$pai->id}")->assertOk()->assertSee('Plano anual')->assertDontSee('Publicar documento aqui');
        $this->get("/subsecoes/{$filha->id}")->assertOk()->assertSee('Calendário');
        $this->actingAs($this->admin)->get("/subsecoes/{$filha->id}")->assertOk()->assertSee('Publicar documento aqui');
    }

    public function test_restricao_por_funcao(): void
    {
        $chefeTi = $this->conta('chefe_departamento', $this->ti);
        $doc = $this->documento(['classificacao' => 'restrito']);
        $sec = $this->subsecao(['classificacao' => 'restrito']);
        $politica = Politica::create(['departamento_id' => $this->rh->id, 'autor_id' => $this->chefe->id, 'titulo' => 'P', 'conteudo' => 'x', 'classificacao' => 'restrito', 'estado' => 'publicada']);

        foreach (["/documentos/{$doc->id}", "/subsecoes/{$sec->id}", "/politicas/{$politica->id}"] as $url) {
            $ve = fn ($conta) => $this->actingAs($conta)->get($url)->status() === 200;
            $dar = fn (array $dados) => $this->actingAs($this->chefe)->post("$url/autorizacoes", $dados);

            // Só o chefe de Informática.
            $dar(['departamento_id' => $this->ti->id, 'funcao' => 'chefe'])->assertSessionHasNoErrors();
            $this->assertSame([true, false, false, false], [$ve($chefeTi), $ve($this->tecnico), $ve($this->consultor), $ve($this->membro)], $url);
            $this->actingAs($this->chefe)->get($url)->assertSee('Informática: só chefes');
            \App\Models\Autorizacao::query()->delete();

            // Só os colaboradores de Informática.
            $dar(['departamento_id' => $this->ti->id, 'funcao' => 'colaborador'])->assertSessionHasNoErrors();
            $this->assertSame([false, true, false], [$ve($chefeTi), $ve($this->tecnico), $ve($this->membro)], $url);
            \App\Models\Autorizacao::query()->delete();

            // Os chefes de todos os departamentos, nunca o gestor.
            $dar(['funcao' => 'chefe'])->assertSessionHasNoErrors();
            $this->assertSame([true, false, false, false], [$ve($chefeTi), $ve($this->tecnico), $ve($this->membro), $ve($this->gestor)], $url);
            \App\Models\Autorizacao::query()->delete();

            $dar([])->assertSessionHasErrors('utilizador_id');
            $dar(['utilizador_id' => $this->tecnico->id, 'funcao' => 'chefe'])->assertSessionHasErrors('utilizador_id');
            $dar(['funcao' => 'administrador'])->assertSessionHasErrors('funcao');
            $this->assertSame(0, \App\Models\Autorizacao::count());
        }

        $this->assertSame(6, $chefeTi->notifications()->count());
        $this->assertSame(3, $this->tecnico->notifications()->count());
    }

    public function test_pessoas_aparecem_com_departamento_e_funcao(): void
    {
        $chefe = $this->chefe->nome.' (Recursos Humanos, Chefe)';
        $membro = $this->membro->nome.' (Recursos Humanos, Colaborador)';
        $consultor = $this->consultor->nome.' (Informática, Colaborador)';
        $this->assertSame($this->gestor->nome.' (Gestor)', $this->gestor->identificacao());

        $doc = $this->documento(['classificacao' => 'restrito']);
        $sec = $this->subsecao(['classificacao' => 'restrito']);
        $politica = Politica::create(['departamento_id' => $this->rh->id, 'autor_id' => $this->chefe->id, 'titulo' => 'P', 'conteudo' => 'x', 'classificacao' => 'restrito', 'estado' => 'publicada']);
        $memorando = Memorando::create(['autor_id' => $this->chefe->id, 'titulo' => 'M', 'conteudo' => 'x', 'classificacao' => 'restrito']);

        $this->actingAs($this->chefe);
        foreach (["/documentos/{$doc->id}", "/subsecoes/{$sec->id}", "/politicas/{$politica->id}", "/memorandos/{$memorando->id}", '/tickets/create'] as $url) {
            $this->get($url)->assertOk()->assertSee($membro);
        }
        $this->post("/politicas/{$politica->id}/autorizacoes", ['utilizador_id' => $this->consultor->id])->assertSessionHasNoErrors();
        $this->get("/politicas/{$politica->id}")->assertSee('<span>'.e($consultor).'</span>', false);

        $ticket = $this->ticketParaTi();
        $this->actingAs($this->tecnico)->get("/tickets/{$ticket->id}")->assertOk()->assertSee($ticket->autor->identificacao())->assertSee($chefe);
    }

    public function test_politicas_da_empresa_na_pagina_principal(): void
    {
        $dados = ['titulo' => 'Código de conduta', 'conteudo' => 'Regras', 'classificacao' => 'privado'];
        $this->actingAs($this->admin)->post('/politicas', $dados)->assertSessionHasNoErrors();
        $politica = Politica::sole();
        $this->assertNull($politica->departamento_id);
        $this->actingAs($this->membro)->get('/')->assertOk()->assertDontSee('Código de conduta');
        $this->get("/politicas/{$politica->id}")->assertForbidden();

        $this->actingAs($this->admin)->put("/politicas/{$politica->id}", ['classificacao' => 'publico'] + $dados)->assertSessionHasNoErrors();

        foreach ([$this->chefe, $this->membro, $this->tecnico, $this->consultor] as $conta) {
            $this->actingAs($conta)->get('/')->assertOk()->assertSee('Código de conduta');
            $this->get("/politicas/{$politica->id}")->assertOk();
            $this->put("/politicas/{$politica->id}", $dados)->assertForbidden();
            $this->assertSame(1, $conta->notifications()->count());
        }
        $this->actingAs($this->gestor)->get('/')->assertOk()->assertDontSee('Código de conduta');
        $this->get("/politicas/{$politica->id}")->assertForbidden();
        $this->actingAs($this->membro)->get('/politicas/create')->assertForbidden();
        $this->actingAs($this->chefe)->get('/politicas/create')->assertOk()->assertSee('Restrito:')->assertDontSee('ascunho');
        $this->assertSame('Código de conduta', $politica->fresh()->titulo);
    }

    public function test_memorandos_sao_privados_ate_para_a_administracao(): void
    {
        $this->actingAs($this->membro)->post('/memorandos', ['titulo' => 'Reunião', 'conteudo' => 'Segredo', 'classificacao' => 'privado'])->assertSessionHasNoErrors();
        $memo = Memorando::sole();
        foreach ([$this->admin, $this->gestor, $this->chefe] as $conta) {
            $this->actingAs($conta)->get("/memorandos/{$memo->id}")->assertForbidden();
            $this->actingAs($conta)->get('/memorandos/pesquisa?q=Segredo')->assertDontSee('Reunião');
        }

        $this->actingAs($this->membro)->post("/memorandos/{$memo->id}/participantes", ['utilizador_id' => $this->chefe->id])->assertSessionHasErrors('memorando');
        $this->put("/memorandos/{$memo->id}", ['titulo' => 'Reunião', 'conteudo' => 'Segredo', 'classificacao' => 'restrito']);
        $this->post("/memorandos/{$memo->id}/participantes", ['utilizador_id' => $this->chefe->id])->assertSessionHasNoErrors();

        $antes = $memo->fresh()->assinatura();
        $this->actingAs($this->chefe)->get("/memorandos/{$memo->id}")->assertOk();
        $this->post("/memorandos/{$memo->id}/ramos", ['conteudo' => 'Sugestão'])->assertSessionHasNoErrors();
        $this->put("/memorandos/{$memo->id}", ['titulo' => 'X', 'conteudo' => 'X', 'classificacao' => 'restrito'])->assertForbidden();
        $this->assertNotSame($antes, $this->getJson("/memorandos/{$memo->id}/versao")->json('assinatura'));
        $this->actingAs($this->membro)->get("/memorandos/{$memo->id}")->assertSee('Sugestão');

        $this->post("/memorandos/{$memo->id}/fixar")->assertSessionHasNoErrors();
        $this->put("/memorandos/{$memo->id}", ['titulo' => 'X', 'conteudo' => 'X', 'classificacao' => 'restrito'])->assertForbidden();
        $this->actingAs($this->chefe)->post("/memorandos/{$memo->id}/ramos", ['conteudo' => 'Tarde'])->assertForbidden();
    }

    public function test_pedido_de_perfil_so_vale_depois_de_aprovado(): void
    {
        $this->actingAs($this->membro)->put('/perfil', ['nome' => 'Nome Novo', 'email' => $this->membro->email, 'foto' => $this->png()])->assertSessionHasNoErrors();
        $pedido = PedidoPerfil::sole();
        $this->assertNotSame('Nome Novo', $this->membro->fresh()->nome);
        $this->assertSame(1, $this->admin->notifications()->count());
        $this->get("/pedidos-perfil/{$pedido->id}/foto")->assertOk();
        $this->put('/perfil', ['nome' => 'Outro', 'email' => $this->membro->email])->assertSessionHasErrors('perfil');

        $this->patch("/pedidos-perfil/{$pedido->id}/decisao", ['estado' => 'aprovado'])->assertForbidden();
        $this->actingAs($this->tecnico)->get("/pedidos-perfil/{$pedido->id}")->assertForbidden();
        $this->actingAs($this->gestor)->patch("/pedidos-perfil/{$pedido->id}/decisao", ['estado' => 'aprovado'])->assertForbidden();
        $this->actingAs($this->admin)->patch("/pedidos-perfil/{$pedido->id}/decisao", ['estado' => 'recusado'])->assertSessionHasErrors('observacao');
        $this->patch("/pedidos-perfil/{$pedido->id}/decisao", ['estado' => 'aprovado'])->assertSessionHasNoErrors();
        $this->assertSame('Nome Novo', $this->membro->fresh()->nome);
        $this->actingAs($this->membro->fresh())->get('/perfil/foto')->assertOk();

        // Um administrador não aprova o próprio pedido; o gestor pode fazê-lo.
        $this->actingAs($this->admin)->put('/perfil', ['nome' => 'Admin Novo', 'email' => $this->admin->email]);
        $proprio = PedidoPerfil::latest('id')->first();
        $this->patch("/pedidos-perfil/{$proprio->id}/decisao", ['estado' => 'aprovado'])->assertForbidden();
        $this->actingAs($this->gestor)->patch("/pedidos-perfil/{$proprio->id}/decisao", ['estado' => 'aprovado'])->assertSessionHasNoErrors();
        $this->assertSame('Admin Novo', $this->admin->fresh()->nome);
    }

    public function test_equipamentos_associacoes_e_uso_no_ticket(): void
    {
        $this->actingAs($this->gestor)->post('/tipos-equipamento', ['nome' => 'Portátil', 'modo_associacao' => 'pessoa', 'ativo' => 1])->assertSessionHasNoErrors();
        $tipo = TipoEquipamento::sole();
        $this->post('/equipamentos', ['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo', 'fatura' => UploadedFile::fake()->create('f.html', 5, 'text/html')])->assertSessionHasErrors('fatura');
        $this->post('/equipamentos', ['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo'])->assertSessionHasNoErrors();
        $eq = Equipamento::sole();

        $this->post("/equipamentos/{$eq->id}/utilizadores", ['utilizador_id' => $this->membro->id])->assertSessionHasNoErrors();
        $this->post("/equipamentos/{$eq->id}/utilizadores", ['utilizador_id' => $this->chefe->id])->assertSessionHasErrors('utilizador_id');

        $pedido = ['assunto' => 'A', 'descricao' => 'B', 'departamento_destino_id' => $this->ti->id, 'equipamentos' => [$eq->id]];
        $this->actingAs($this->chefe)->post('/tickets', $pedido)->assertSessionHasErrors('equipamentos.0');
        $this->actingAs($this->membro)->post('/tickets', $pedido)->assertSessionHasNoErrors();
        $this->assertSame(1, $eq->tickets()->count());

        $this->actingAs($this->gestor)->delete("/equipamentos/{$eq->id}/utilizadores/{$this->membro->id}");
        $this->assertSame(0, $eq->utilizadoresAtivos()->count());
        $this->assertSame(1, $eq->utilizadores()->count());
        $this->delete("/tipos-equipamento/{$tipo->id}");
        $this->assertFalse($tipo->fresh()->ativo);
    }

    public function test_login_por_dispositivo_registado(): void
    {
        Configuracao::create(['chave' => 'site', 'valor' => ['exigir_dispositivo' => true]]);
        $entrar = fn (string $ip) => $this->withServerVariables(['REMOTE_ADDR' => $ip, 'SERVER_ADDR' => '10.0.0.1'])->post('/login', ['identificador' => $this->membro->email, 'password' => 'password']);

        $entrar('10.0.0.5')->assertSessionHasErrors('identificador');
        $entrar('10.0.0.5');
        $this->assertGuest();
        $this->assertSame(1, $this->gestor->notifications()->count());

        $dispositivo = Dispositivo::sole();
        $tipo = TipoEquipamento::create(['nome' => 'PC', 'modo_associacao' => 'pessoa']);
        $eq = Equipamento::create(['tipo_equipamento_id' => $tipo->id, 'marca' => 'HP', 'estado' => 'ativo']);
        $dispositivo->update(['estado' => 'aprovado', 'equipamento_id' => $eq->id]);
        $entrar('10.0.0.5');
        $this->assertGuest();

        $eq->utilizadores()->attach($this->membro->id);
        $entrar('10.0.0.5')->assertRedirect('/');
        $this->assertAuthenticatedAs($this->membro);
        $this->post('/logout');

        $entrar('127.0.0.1')->assertRedirect('/');
        $this->assertAuthenticatedAs($this->membro);
        $this->assertTrue(RegistoAuditoria::where('acao', 'sessao.iniciada')->where('ator_id', $this->membro->id)->exists());
    }

    public function test_configuracao_notificacoes_e_auditoria(): void
    {
        $this->actingAs($this->gestor)->put('/configuracao', ['nome' => 'Empresa X', 'cor' => '#aa0000', 'logotipo' => $this->png()])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Empresa X')->assertSee('#aa0000');
        $this->get('/marca/logotipo')->assertOk();
        $this->get('/marca/icone')->assertNotFound();

        $ticket = $this->ticketParaTi();
        $aviso = $this->tecnico->notifications()->first();
        $this->actingAs($this->membro)->patch("/notificacoes/{$aviso->id}/lida")->assertForbidden();
        $this->actingAs($this->tecnico)->patch("/notificacoes/{$aviso->id}/lida")->assertRedirect("/tickets/{$ticket->id}");
        $this->assertSame(0, $this->tecnico->unreadNotifications()->count());

        RegistoAuditoria::registar($this->gestor, 'sessao.iniciada');
        RegistoAuditoria::registar($this->admin, 'departamento.criado');
        RegistoAuditoria::registar($this->membro, 'documento.publicado');
        $this->assertSame(0, RegistoAuditoria::where('ator_id', $this->gestor->id)->count());
        $doAdmin = RegistoAuditoria::where('ator_id', $this->admin->id)->sole();
        $doMembro = RegistoAuditoria::where('ator_id', $this->membro->id)->sole();
        $this->actingAs($this->gestor)->get("/auditoria/registos/{$doAdmin->id}")->assertOk();
        $this->actingAs($this->gestor)->get("/auditoria/registos/{$doMembro->id}")->assertForbidden();
        $this->actingAs($this->admin)->get("/auditoria/registos/{$doAdmin->id}")->assertForbidden();
    }

    public function test_conta_bloqueada_e_recuperacao_criam_pedidos_separados(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['identificador' => $this->membro->email, 'password' => 'errada']);
        }
        $this->post('/recuperar-acesso', ['identificador' => $this->membro->email]);
        $this->post('/recuperar-acesso', ['identificador' => $this->membro->email]);

        $this->assertSame(2, Ticket::count());
        $this->assertSame(1, $this->gestor->notifications()->count());
        $this->assertSame(1, $this->admin->notifications()->count());
    }

    public function test_reposicao_da_palavra_passe_no_servidor(): void
    {
        $this->gestor->update(['bloqueado_ate' => now()->addHour()]);
        $this->artisan('busiform:repor-palavra-passe')
            ->expectsQuestion('Email da conta', $this->gestor->email)
            ->expectsQuestion('Nova palavra-passe', 'NovaPass#1')
            ->expectsQuestion('Confirma a nova palavra-passe', 'NovaPass#1')
            ->assertSuccessful();
        $this->post('/login', ['identificador' => $this->gestor->email, 'password' => 'NovaPass#1']);
        $this->assertAuthenticatedAs($this->gestor);
    }
}
