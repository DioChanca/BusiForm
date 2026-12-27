# Plano técnico

## 9. Instalação

> **Situação atual:** o assistente de instalação funciona a partir do código do projeto. O ZIP de distribuição, a chave de instalação, a página de atualização e os dados de demonstração estão **por fazer**.

O objetivo é instalar como o WordPress: descarrega-se o ZIP, descompacta-se, e o assistente trata do resto, sem Composer, Node nem npm. Até haver ZIP, segue a [instalação para desenvolvimento](#instalação-para-desenvolvimento).

### Requisitos para instalar

- PHP 8.3 ou superior, com as extensões `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `xml`, `tokenizer`, `curl` e `gd` (para redimensionar as fotos de perfil)
- Limites do PHP ajustados aos ficheiros grandes: `upload_max_filesize` e `post_max_size` (e os tempos limite do servidor web), de acordo com o tamanho máximo configurado
- MySQL (o utilizador usado no assistente precisa de permissão para criar bases de dados, se esta ainda não existir)
- Servidor web (Apache ou Nginx) a apontar para a pasta `public/`, em Windows ou Linux
- Um navegador web recente (computador, tablet ou smartphone)
- Para as cópias de segurança automáticas e a limpeza da auditoria, uma tarefa agendada do sistema (cron no Linux, Agendador de Tarefas no Windows) que execute `php artisan schedule:run` todos os minutos, e o programa `mysqldump`
- IP fixo por dispositivo (reserva no DHCP, ou atribuído sempre igual pela VPN no acesso remoto) para os equipamentos registados

As pastas `storage` e `bootstrap/cache` têm de ter permissão de escrita.

### Passos com o ZIP (por fazer)

1. Descompactar o ZIP no diretório do servidor web.
2. Abrir o endereço do site no navegador. Na primeira vez abre o **assistente de instalação**.

### Assistente de instalação (primeiro arranque)

1. **Ligação à base de dados:** indicar o servidor, a porta, o utilizador, a palavra-passe e o nome da base de dados MySQL. O assistente grava estes valores no `.env`, que tem de existir, ter já a chave da aplicação (`php artisan key:generate`) e permitir escrita.
2. **Base de dados já preenchida:** se já tiver as tabelas do BusiForm, o assistente aplica só as alterações em falta e não apaga nada.
3. **Base de dados nova ou vazia:** o assistente cria a base de dados, se não existir, com a estrutura necessária, e pede a **conta do gestor**. O departamento da Administração é criado com o primeiro administrador.
4. Depois de criada a conta do gestor, o endereço de instalação passa a abrir a página de login.

> **Nota:** o assistente usa sessões em ficheiro enquanto a base de dados não existe, por isso o `.env.example` pode trazer `SESSION_DRIVER=database`.

> O site também encaminha para a instalação quando não consegue ligar à base de dados ou quando há migrações por aplicar. Antes de preencher o assistente, confirma se o MySQL está ligado.

### Instalação para desenvolvimento

Para quem desenvolve o projeto (a partir do repositório) são necessários também Composer, Node.js e npm:

```bash
composer install
npm install
npm run build             # ou npm run dev, noutro terminal, enquanto se desenvolve
cp .env.example .env      # no CMD do Windows: copy .env.example .env
php artisan key:generate
php artisan serve --no-reload
```

Depois abrir `http://localhost:8000`, onde aparece o assistente de instalação. Os testes (`php artisan test`) usam uma base de dados temporária e não tocam na real.

No Windows pode usar o **Laragon**, que traz Apache, MySQL e PHP (confirmar que a versão do PHP é 8.3 ou superior). O projeto fica na pasta `www` do Laragon.

### Produção

`php artisan serve` serve apenas para desenvolvimento. Em produção use Apache ou Nginx a apontar para a pasta `public/`, com HTTPS, e:

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Antes de publicar:

- No `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` com o endereço real e `SESSION_SECURE_COOKIE=true`.
- Se o HTTPS for tratado por um proxy (por exemplo, no Railway), acrescentar `TRUSTED_PROXIES=REMOTE_ADDR`. Não usar `*`, que deixaria falsificar o IP.
- Ligar o **OPcache** no PHP: numa medição local, o login passou de cerca de 240 ms para 25 ms.
- Ativar a compressão (gzip) no servidor web.
- Criar a tarefa agendada e fazer uma cópia de segurança manual para confirmar que funciona.
- Testar com 50 pessoas em simultâneo (RNF14).

### Repor uma palavra-passe (gestor ou administração)

No servidor, com acesso à pasta do projeto:

```bash
php artisan busiform:repor-palavra-passe
```

O comando pede o email da conta (do gestor ou de um administrador que tenha perdido o acesso) e a nova palavra-passe.

### Cópias de segurança

A cópia **automática** é feita todos os dias às 02:00 e o gestor pode fazer cópias **manuais**. Ficam em `storage/app/copias`, uma pasta por cópia. O objetivo é RPO até 24 horas e RTO até 8 horas. As cópias cobrem todos os dados e ficheiros, incluindo departamentos arquivados:

- da base de dados MySQL (`mysqldump`), que guarda os tickets, os memorandos, os registos de ações e o resto dos dados;
- da pasta `storage/app/private` (documentos, anexos, faturas e imagens) e do ficheiro `.env`.

**A ter em conta:** as cópias ficam no mesmo servidor e incluem o `.env`; convém copiá-las para outro local seguro. As cópias antigas não são apagadas automaticamente. O restauro é manual (importar `base-dados.sql` e repor a pasta `ficheiros`) e ainda não foi testado.

### Atualizações

Por agora: fazer uma cópia de segurança, atualizar o código e correr `php artisan migrate --force`. Até as migrações serem aplicadas, a página inicial e o login encaminham para a instalação.

*Por fazer:* entregar cada versão num ZIP, com uma página de atualização para o gestor.

---

## 10. Organização do código

Esta secção descreve a estrutura atual do código.

### Modelos e relações principais

Os nomes de classe estão no singular e em português. As tabelas têm o nome indicado no modelo quando o plural do Laravel não serve.

| Área | Modelos | Relações e responsabilidade |
|---|---|---|
| Identidade | `Utilizador`, `PedidoPerfil` | Utilizador pertence a `Departamento` (exceto Gestor); pedidos de alteração guardam valores propostos, autor, estado, aprovador e datas. |
| Organização | `Departamento`, `Subsecao` | Departamento tem utilizadores e secções; `Subsecao` pertence a departamento e pode ter uma secção-pai (`subsecao_pai_id`). |
| Conteúdo | `Documento`, `Autorizacao`, `Politica` | Documento pertence a uma secção e tem autor, classificação, metadados e referência de armazenamento; autorizações associam utilizadores, departamentos ou funções ao recurso; política tem âmbito e estado próprios. |
| Suporte | `Ticket`, `TicketMensagem`, `Anexo` | Ticket tem autor, destinos (departamento e/ou utilizadores), estado e, opcionalmente, equipamentos; mensagens pertencem ao ticket e anexos pertencem diretamente ao ticket. Anexos aceites: imagem ou PDF, guardados em `storage/app/private/tickets/{numero_do_ticket}/`. |
| Equipamentos | `TipoEquipamento`, `Equipamento`, `Reparacao`, `Dispositivo` | Tipo define equipamento individual ou partilhado; equipamento pode ter várias pessoas ou todo o departamento, tickets e reparações; dispositivo representa um IP pendente, aprovado ou bloqueado. |
| Colaboração | `Memorando`, `ParticipanteMemorando`, `RamoMemorando` | Memorando tem autor e participantes; cada participante pode ter um ramo de sugestões. A versão final continua sob controlo do autor. |
| Operação | `Notificacao`, `RegistoAuditoria`, `Configuracao`, `CopiaSeguranca` | Notificação pertence a utilizador; auditoria regista ator, ação, alvo e contexto; configuração guarda opções do site; cópia guarda metadados e resultado da operação. |

Relações muitos-para-muitos devem usar tabelas pivot explícitas quando guardarem atributos ou histórico: por exemplo, `equipamento_utilizador` para associação e datas, e `autorizacoes` para o âmbito e o alvo autorizado. Evitar guardar listas de IDs em texto/JSON quando forem necessárias consultas, integridade referencial ou revogação individual.

### Controladores e responsabilidades

| Controlador | Responsabilidade |
|---|---|
| `InstalacaoController` | Assistente inicial e conta do gestor. |
| `AuthController`, `PasswordController` | Login, logout, pedido de recuperação e mudança da palavra-passe. |
| `InicioController`, `EmpresaController`, `PrivacidadeController` | Página inicial, diretório da empresa e privacidade. |
| `UtilizadorController`, `PedidoPerfilController` | Gestão de contas e pedidos de alteração/aprovação de perfil. |
| `DepartamentoController`, `SubsecaoController` | Organização, hierarquia e associação de utilizadores. |
| `DocumentoController`, `AutorizacaoController`, `PoliticaController` | Publicação, consulta protegida, classificação, permissões e arquivo. |
| `TicketController`, `TicketMensagemController`, `AnexoController` | Ciclo do ticket, conversa e anexos; verificar autorização em cada operação. |
| `TipoEquipamentoController`, `EquipamentoController`, `ReparacaoController`, `DispositivoController` | Tipos, inventário, associações, reparações e dispositivos. |
| `MemorandoController`, `RamoMemorandoController` | Partilha, participantes, sugestões e fixação da versão final pelo autor. |
| `NotificacaoController`, `PesquisaController` | Caixa de notificações e pesquisa limitada aos resultados autorizados. |
| `AuditoriaController`, `RegistoAuditoriaController`, `ConfiguracaoController`, `CopiaSegurancaController` | Relatórios, registos, personalização e cópias. |

Os controladores validam os pedidos e autorizam as operações com o middleware `perfil` e as *Policies*. As operações com mais passos estão em `app/Support` (cópias, texto formatado, foto, ciclo do ticket, menu) e nos modelos. A pesquisa, as pré-visualizações e os relatórios também aplicam as permissões no servidor.

### Migrações e integridade dos dados

As migrações são pequenas e ordenadas pelas dependências das chaves estrangeiras. O nome tem um número de três algarismos, que define a ordem, e o tema: `004_departamentos.php`. Uma migração já aplicada não se altera nem muda de nome: cria-se outra, com o número seguinte (`026_...`). Os grupos são:

1. **Identidade e organização:** departamentos; utilizadores; pedidos de perfil.
2. **Estrutura e conteúdo:** subseções; documentos; autorizações; políticas.
3. **Equipamentos:** tipos de equipamento; equipamentos; associação de utilizadores; reparações; dispositivos.
4. **Suporte:** tickets; destinatários; mensagens; anexos; equipamentos do ticket.
5. **Colaboração:** memorandos; participantes; ramos.
6. **Operação:** notificações; sessões; registos de auditoria; configurações; cópias de segurança.

As chaves estrangeiras devem declarar a ação de remoção adequada ao histórico: usar `restrict`/`nullOnDelete` quando a eliminação do alvo não deve apagar registos de auditoria ou tickets; usar cascata apenas para dados dependentes sem valor histórico. Criar índices para email e nome de utilizador, estados, datas de criação, departamento, relações de autorização e campos usados na pesquisa. Restrições únicas devem refletir o âmbito real, como IP/dispositivo ou identificadores de equipamento.

Não guardar ficheiros na base de dados: guardar caminho/chave privada, nome original, MIME validado, tamanho, hash, estado de análise e autor. Acesso ao ficheiro passa sempre por autorização antes da entrega. Para dados sensíveis, limitar o que entra em logs e auditoria.

### Convenções

- Perfis e estados devem ter valores estáveis e validados pela aplicação. Preferir *PHP backed enums*; se a compatibilidade ou evolução do esquema tornar enums SQL rígidos, usar `string` com validação e índices. Definir estados para tickets, documentos, equipamentos, pedidos de perfil e dispositivos.
- Aplicar `SoftDeletes` apenas a entidades que possam ser desativadas/restauradas; não usar soft delete como substituto de uma política de retenção ou anonimização.
- Guardar datas em UTC e apresentar no fuso configurado da empresa (Lisboa por omissão).
- Registos de auditoria são append-only e incluem ator, ação, alvo, data, IP/dispositivo quando aplicável e metadados mínimos; nunca incluir palavras-passe, tokens ou conteúdo integral de documentos/memorandos.
- Usar transações para operações compostas, como publicar/substituir documento, transferir ticket e desativar utilizador.
- Os ficheiros ficam em armazenamento privado. Interface em Blade com Tailwind e JavaScript simples, só em português; testes com PHPUnit.

---

## 11. Plano de desenvolvimento

O desenvolvimento faz-se por fases e o produto é entregue num ZIP. O registo das ações (quem fez o quê) começa nas primeiras fases; os relatórios em dashboard chegam na fase de auditoria.

Legenda: ✅ feita · 🟡 feita em parte · o detalhe está em [Estado dos requisitos](estado-dos-requisitos.md).

| Fase | Estado e o que falta | Entregas previstas |
|---|---|---|
| **1. Base** | 🟡 Falta a chave de instalação | Projeto Laravel, ligação MySQL, migrações, assistente de instalação com chave de instalação (BD nova ou já preenchida), conta do gestor, bloqueio do instalador |
| **2. Contas e acesso** | 🟡 Faltam o CAPTCHA, o 2FA e a eliminação definitiva | Login/logout, perfis, gestão de contas (gestor e administrador), palavra-passe temporária, edição de perfil com aprovação, limite de tentativas e bloqueio, comando de reposição da palavra-passe do gestor, registo de ações (início) |
| **3. Organização** | ✅ | Departamentos, subsecções em vários níveis e menu *dropdown* na barra de navegação, associação de utilizadores a departamentos |
| **4. Documentos e pesquisa** | 🟡 Faltam a análise de malware, a partilha de referências e alguns filtros | Upload com validação, classificação, arquivo, entrega por controlador, autorizações para restritos, regras de acesso por perfil ao conteúdo privado e restrito, pesquisa por nome de subsecção e de documento, *Policies* |
| **5. Suporte e notificações** | ✅ | Formulário, conversa, destinatários, estados (aberto, pendente, fechado), data limite e urgência, anexos de imagem, assumir e transferir tickets, recuperação de palavra-passe por ticket, centro de notificações |
| **6. Personalização e entrega** | 🟡 Faltam o modo escuro, os dados de demonstração, a página de atualização e o ZIP | Nome, logótipo, ícone e cores, modo claro e escuro, página de privacidade, cópias de segurança (automáticas e manuais), dados de demonstração, testes das *Policies* e dos fluxos principais, página de atualização, criação do ZIP com dependências e ficheiros compilados, guia de produção e de cópias de segurança |
| **7. Parque informático** | ✅ Com reparações e faturas | CRUD de equipamentos (marca, modelo, nº de série, IP fixo, estado), tipos definidos pelo gestor (de pessoa ou de departamento), associação de utilizadores, ligação dos tickets aos equipamentos ("O meu equipamento") |
| **8. Acesso por equipamento** | 🟡 Falta testar atrás de um proxy real | Verificação do IP fixo no login (com proxies de confiança), pedidos do próprio servidor sempre aceites, aviso ao gestor e associação do equipamento a um utilizador |
| **9. Políticas da empresa** | 🟡 Só em texto, sem ficheiro | Secção própria, texto ou documento, públicas e restritas por departamento, página inicial, notificação de atualização |
| **10. Memorandos** | 🟡 Falta exportar os de quem sai | Memorandos privados e restritos (primeiro simples, depois com ramos e versão final), pesquisa própria, notificações de partilha |
| **11. Auditoria** | ✅ | Relatórios em dashboard (HTML e PDF) criados quando o administrador quiser, com base nos registos guardados na base de dados |
| **12. Testes e entrega** | 🟡 Há testes automáticos; faltam os testes com pessoas, a revisão final e o ZIP | Testes dos novos fluxos, revisão de segurança e de privacidade, ZIP de distribuição |


---

### Para mais tarde

- Cifragem do conteúdo restrito (aumenta a proteção, mas complica as cópias de segurança e a recuperação).
- Tradução para outros idiomas.
- Licença do código.
