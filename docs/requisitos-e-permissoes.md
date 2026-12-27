# Requisitos e permissões

> **Como ler:** a secção 3 guarda os requisitos do projeto, incluindo os que ainda não estão feitos. As secções 5, 6 e 8 descrevem **o que o site faz hoje**; o que falta aparece como *por fazer*. O ponto de situação de cada requisito está em [Estado dos requisitos](estado-dos-requisitos.md).

## 3. Requisitos

### Requisitos funcionais

| ID | Requisito | Quem |
|---|---|---|
| RF01 | Criar contas conforme o perfil (Gestor → Administradores; Administrador → Chefes, Departamento e Consultores) e gerir contas (editar, desativar, eliminar); primeiro acesso com senha temporária de 24 h, trocada no primeiro login | Gestor, Administrador |
| RF02 | Iniciar sessão por email ou nome de utilizador, com CAPTCHA e 2FA | Todos |
| RF03 | Recuperar a palavra-passe por ticket; o Administrador confirma a identidade e redefine (o Gestor, nas contas de administrador); a recuperação da própria conta do Gestor é por comando no servidor | Todos, exceto o Gestor |
| RF04 | Editar o perfil, com aprovação do Administrador | Todos |
| RF05 | Gerir departamentos e associar utilizadores | Administrador |
| RF06 | Gerir subsecções em vários níveis, cada um no seu departamento | Chefe de departamento, Administrador (na Administração) |
| RF07 | Publicar documentos públicos, privados ou restritos, com arquivo e substituição; a plataforma não disponibiliza ações de transferência ou impressão | Administrador, Chefe de departamento, Departamento |
| RF08 | Pesquisar documentos e subsecções autorizados e partilhar uma referência interna com um colaborador; o destinatário continua sujeito às permissões do recurso | Todos |
| RF09 | Criar tickets com um departamento, destinatários individuais ou ambos; assumir, transferir (opcional) e fechar; estados Aberto/Pendente/Fechado; ticket fechado não se reabre | Todos, conforme o destino |
| RF10 | Receber notificações no perfil | Todos |
| RF11 | Registar ações para auditoria | Sistema |
| RF12 | Personalizar o site e gerir cópias de segurança | Gestor |
| RF13 | Gerir o parque informático e ligar equipamentos a tickets | Gestor |
| RF14 | Aceitar apenas equipamentos registados | Sistema |
| RF15 | Publicar políticas da empresa e dos departamentos | Administrador, Chefe de departamento |
| RF16 | Criar e partilhar memorandos com ramos de sugestões | Todos |
| RF17 | Gerar relatórios de auditoria em dashboard | Administrador (departamentos), Gestor (administradores) |

### Requisitos não funcionais

| ID | Categoria | Requisito |
|---|---|---|
| RNF01 | Segurança | Palavras-passe em bcrypt, nunca em texto simples |
| RNF02 | Segurança | Bloqueio durante 15 minutos após 5 falhas, com aviso ao Gestor; sessão expira após 1 hora de inatividade |
| RNF03 | Segurança | Permissões validadas no servidor; HTTPS em produção |
| RNF04 | Privacidade | Página de privacidade; registos de ações mantidos durante 1 ano |
| RNF05 | Portabilidade | Windows ou Linux, PHP 8.3 ou superior e MySQL |
| RNF06 | Instalação | ZIP com dependências e assistente no navegador |
| RNF07 | Capacidade | Suportar pelo menos 200 contas registadas e 50 sessões simultâneas, conforme a validação de desempenho RNF14 |
| RNF08 | Compatibilidade | Do smartphone à TV, em navegadores recentes |
| RNF09 | Segurança | Autenticação em dois fatores (2FA) e CAPTCHA na criação autorizada de contas e no login; não existe auto-registo público |
| RNF10 | Segurança | Palavra-passe mínima de 8 caracteres, com maiúscula, minúscula, número e carácter especial |
| RNF11 | Segurança | Validação de ficheiros e anexos por tipo/MIME, tamanho e malware, com quarentena |
| RNF12 | Recuperação | Cópias diárias; RPO até 24 h e RTO até 8 h; teste trimestral de restauro |
| RNF13 | Usabilidade | Os contactos empresariais (email e telefone) ficam prontos para partilhar referências internas; não se envia o ficheiro |
| RNF14 | Desempenho | Páginas a carregar em menos de 5 segundos; até 50 utilizadores simultâneos sem aumento significativo do tempo de resposta (ex.: operações típicas < 2 s) |
| RNF15 | Desempenho/usabilidade | Depois de reunidos os dados necessários, Gestor/Administrador cria uma conta em até 1 minuto; pesquisa oferece filtros por departamento, perfil e tipo de ficheiro |
| RNF16 | Usabilidade/acessibilidade | Permitir agrupar ficheiros por arrastar e soltar e por uma ação equivalente utilizável por teclado |
| RNF17 | Usabilidade | Disponibilizar ajuda/tutoriais para tarefas principais e um contacto de assistência técnica acessível na plataforma |
| RNF18 | Compatibilidade | Disponível em português e inglês; testar antes de cada atualização em navegadores recentes e registar as versões testadas |
| RNF19 | Disponibilidade | Disponibilidade mensal de pelo menos 99,5% durante o horário laboral definido pela empresa |
| RNF20 | Acessibilidade | Conformidade dos ecrãs web com WCAG 2.2 nível AA |

### Requisitos de usabilidade

> Valores propostos, ainda por confirmar e testar.

| ID | Tarefa | Meta |
|---|---|---|
| RNF-US-01 | Um Consultor novo abre um ticket sem ajuda | 90% concluem |
| RNF-US-02 | Encontrar um documento autorizado | menos de 30 segundos |
| RNF-US-03 | Satisfação no uso | pelo menos 4 em 5 |

---

### Verificabilidade e critérios de aceitação

Os valores abaixo são requisitos propostos, não resultados medidos. Antes de os usar como critérios de aceitação, completar os parâmetros indicados.

| Requisito | Situação | Para poder verificar |
|---|---|---|
| RNF01–RNF03, RNF09–RNF10 | Maioritariamente verificáveis | Definir o evento exato que conta como falha de login e manter a implementação coerente com o fluxo de criação autorizada de contas |
| RNF04 | Parcialmente verificável | Página de privacidade verificável; definir política de eliminação/anonimização das contas inativas |
| RNF05–RNF06 | Verificáveis como restrições de instalação | Listar versões de SO/servidor e critérios de sucesso do assistente |
| RNF07, RNF14 | Parcialmente verificáveis | Definir ambiente, operações e janela de medição; confirmar capacidade para 200 contas e medir com 50 sessões, verificando tempos < 5 s/página e < 2 s/operação típica |
| RNF08, RNF18 | Parcialmente verificáveis | Registar navegadores/versões usados em cada validação; especificar alcance das traduções e quem valida cada atualização |
| RNF11–RNF12 | Parcialmente verificáveis | Manter os limites de tipo/tamanho coerentes; registar resultado dos testes trimestrais de restauro |
| RNF13 | Definido, falta critério de verificação | Verificar que os contactos estão disponíveis e que a referência não contorna a autorização |
| RNF15–RNF17 | Definidos, por verificar | Medir criação em até 1 min; confirmar filtros, ação equivalente por teclado e acesso a ajuda/assistência |
| RNF20 | Definido, não verificado | Avaliar os protótipos e depois a interface face aos critérios WCAG 2.2 AA |
| RNF19 | Definido | Medir disponibilidade mensal durante o horário laboral definido pela empresa; meta mínima 99,5% |

As decisões de âmbito confirmadas e os pontos de validação ainda sem evidência estão reunidos em [Método, rastreabilidade e avaliação](metodologia-e-avaliacao.md).

---
## 4. Modelo conceptual

**Metáfora proposta:** um arquivo de escritório (departamentos são armários, subsecções são pastas) com um balcão de pedidos (os tickets).

### Objetos, atributos e ações

| Objeto | Atributos | Ações |
|---|---|---|
| Utilizador | nome, email, perfil, departamento | criar, editar, desativar |
| Departamento | nome, utilizadores | criar, editar, arquivar |
| Subsecção | nome, conteúdo, classificação, ordem | criar, editar, arquivar |
| Documento | título, descrição, data, autor, classificação | publicar, consultar, substituir, arquivar |
| Ticket | número, assunto, destinatário, estado, data limite | enviar, assumir, transferir, fechar |
| Notificação | estado (lida ou não) | consultar |
| Equipamento | tipo, marca, modelo, nº de série, IP, estado, fatura, reparações | registar, associar, reparar |
| Política | texto, âmbito, classificação | publicar, atualizar, ler |
| Memorando | título, texto, autor, permissões | partilhar, sugerir, fixar versão final |

### Relações

- Um departamento tem vários utilizadores; cada utilizador pertence a um departamento. O gestor é externo e não pertence a nenhum departamento.
- Um departamento tem subsecções, que podem conter outras subsecções e documentos.
- Um ticket pode ter um departamento de destino, um ou mais destinatários individuais, ou ambos; tem de ter pelo menos um destino. Com departamento, os utilizadores desse departamento podem ver e assumir o pedido; os destinatários individuais também podem ver e tratar o ticket.
- Um equipamento pode estar ligado a tickets e ter várias reparações, mas só uma em curso. Conforme o tipo, é de uma pessoa, de várias ou de todo o departamento.
- Um memorando tem um autor e um ramo por participante.

### Modelo por grupos de atividades e avaliação inicial

O modelo geral organiza-se em cinco grupos: (1) identidade e permissões — Utilizador, Perfil e Autorização; (2) organização e conhecimento — Departamento, Secção, Documento e Política; (3) suporte e ativos — Ticket, Mensagem, Anexo e Equipamento; (4) colaboração — Memorando, Ramo e Participante; (5) acompanhamento — Notificação e Registo de Auditoria. O grupo define entidades e relações; as regras de acesso continuam a ser impostas por perfil e autorização.

| Grupo | Regra conceptual a preservar | Avaliação inicial |
|---|---|---|
| Identidade e permissões | Um utilizador pertence a um departamento; perfil e autorização limitam cada operação | Adequado à separação de responsabilidades; validar mudanças de departamento e acesso por equipamento |
| Organização e conhecimento | Secções formam hierarquia; documentos e políticas têm âmbito e classificação | Cobre navegação e publicação; clarificar herança de permissões e ciclo de vida das políticas |
| Suporte e ativos | Ticket pode referenciar equipamento; o tipo de equipamento determina se é individual ou partilhado | Ajuda a contextualizar o pedido; validar equipamentos sem utilizador e equipamento desativado |
| Colaboração | Memorando tem autor, participantes e ramos de sugestão; só o autor fixa o conteúdo final | Separa contributos da versão final; validar concorrência, histórico e exportação na saída do autor |
| Acompanhamento | Notificações e auditoria registam eventos sem conceder acesso ao conteúdo | Mantém rastreabilidade; definir quais eventos são auditáveis e respetiva retenção |

Esta avaliação é preliminar e verifica cobertura e coerência com os requisitos. Os pontos em aberto devem ser confirmados antes de consolidar o modelo de dados.

---

## 5. Perfis e permissões

Há cinco perfis. O antigo "Editor" passou a dois: **Chefe de departamento** e **Departamento**. Cada utilizador tem um só perfil e pertence a um só departamento. Um departamento pode ter vários utilizadores, mas só um chefe. Os administradores pertencem automaticamente ao departamento da Administração. O gestor é externo: não pertence a nenhum departamento e não vê conteúdo privado nem restrito.

| Ordem | Perfil | Responsabilidade |
|---|---|---|
| 1 | **Gestor** (externo) | Prepara a plataforma e o parque informático, cria as contas de administrador e audita essas contas. Dos documentos e subsecções, só vê os públicos; não vê políticas. |
| 2 | **Administrador** | Gere departamentos, contas (chefe, departamento e consultor), documentos e políticas da empresa, e audita os departamentos. |
| 3 | **Chefe de departamento** | Gere as subsecções, documentos e políticas do seu departamento e trata os pedidos dirigidos a ele. |
| 4 | **Departamento** | Publica documentos, altera o texto das subsecções e trata os pedidos do seu departamento. |
| 5 | **Consultor** (colaborador) | Consulta o que lhe é permitido, envia pedidos de suporte e trata os que lhe forem dirigidos. |

A "ordem" serve só para listar os perfis; não é uma hierarquia (o gestor não pode fazer tudo o que o administrador faz, nem o contrário).

Nas restrições de acesso, os perfis juntam-se em duas **funções**: *chefe* (Chefe de departamento) e *colaborador* (Departamento e Consultor).

### Matriz de permissões por recurso

Legenda: ✅ permitido · ❌ não permitido · 🏢 apenas no seu departamento · 👁️ conforme a classificação · 👤 apenas se for destinatário · ⬜ por fazer

**Contas e perfis**

| Ação | Gestor | Administrador | Chefe | Departamento | Consultor |
|---|:---:|:---:|:---:|:---:|:---:|
| Iniciar sessão | ✅ | ✅ | ✅ | ✅ | ✅ |
| Criar, editar, desativar e reativar contas de administrador | ✅ | ❌ | ❌ | ❌ | ❌ |
| Criar, editar, desativar e reativar as restantes contas | ❌ | ✅ | ❌ | ❌ | ❌ |
| Eliminar definitivamente uma conta e tratar o conteúdo de quem sai\*\*\* | ❌ | ⬜ | ❌ | ❌ | ❌ |
| Pedir edição do próprio perfil\* | ✅ | ✅ | ✅ | ✅ | ✅ |
| Decidir pedidos de perfil | Só dos administradores | ✅ | ❌ | ❌ | ❌ |
| Pedir recuperação da palavra-passe | ❌ | ✅ | ✅ | ✅ | ✅ |
| Redefinir a palavra-passe de outra conta | ✅ (todas) | ✅ (as que gere) | ❌ | ❌ | ❌ |
| Alterar a própria palavra-passe | ✅ | ✅ | ✅ | ✅ | ✅ |
| Definir a validade das palavras-passe | ❌ | ⬜ | ❌ | ❌ | ❌ |

**Departamentos, subsecções, documentos e políticas**

| Ação | Gestor | Administrador | Chefe | Departamento | Consultor |
|---|:---:|:---:|:---:|:---:|:---:|
| Criar, editar e arquivar departamentos | ❌ | ✅ | ❌ | ❌ | ❌ |
| Consultar o diretório da empresa | ✅ | ✅ | ✅ | ❌ | ✅ |
| Criar, editar e arquivar subsecções | ❌ | 🏢 (Administração) | 🏢 | ❌ | ❌ |
| Alterar o texto das subsecções | ❌ | 🏢 (Administração) | 🏢 | 🏢 | ❌ |
| Dar acesso a uma subsecção restrita | ❌ | 🏢 (Administração) | 🏢 | ❌ | ❌ |
| Consultar subsecções | 👁️ (públicas) | ✅ | 👁️ | 👁️ | 👁️ |
| Publicar, editar e arquivar documentos | ❌ | ✅ | 🏢 | 🏢 | ❌ |
| Dar acesso a um documento restrito | ❌ | ✅ | 🏢 | 🏢 | ❌ |
| Consultar documentos | 👁️ (públicos) | ✅ | 👁️ | 👁️ | 👁️ |
| Consultar o arquivo | ❌ | ✅ | 🏢 | 🏢 | ❌ |
| Publicar e atualizar as políticas da empresa | ❌ | ✅ | ❌ | ❌ | ❌ |
| Publicar e atualizar as políticas do departamento | ❌ | ❌ | 🏢 | ❌ | ❌ |
| Ler políticas | ❌ | ✅ | 👁️ | 👁️ | 👁️ |
| Pesquisar o que pode ver | ✅ | ✅ | ✅ | ✅ | ✅ |
| Partilhar a referência de um documento com um colega | ❌ | ⬜ | ⬜ | ⬜ | ⬜ |

**Suporte, equipamento, memorandos e site**

| Ação | Gestor | Administrador | Chefe | Departamento | Consultor |
|---|:---:|:---:|:---:|:---:|:---:|
| Enviar tickets e ver os seus | ✅ | ✅ | ✅ | ✅ | ✅ |
| Acompanhar o estado de todos os tickets, sem ver a conversa | ✅ | ✅ | ❌ | ❌ | ❌ |
| Tratar, transferir e fechar tickets dirigidos a si ou ao seu departamento | 👤 | 👤 🏢 | 👤 🏢 | 👤 🏢 | 👤 🏢 |
| Gerir equipamentos, tipos, reparações e dispositivos | ✅ | ❌ | ❌ | ❌ | ❌ |
| Escolher os seus equipamentos ao criar um ticket | ✅ | ✅ | ✅ | ✅ | ✅ |
| Criar e partilhar memorandos e deixar sugestões nos que lhe foram partilhados | ✅ | ✅ | ✅ | ✅ | ✅ |
| Ler memorandos que não criou nem lhe foram partilhados | ❌ | ❌ | ❌ | ❌ | ❌ |
| Exportar os memorandos de uma conta desativada\*\*\* | ❌ | ⬜ | ❌ | ❌ | ❌ |
| Consultar a auditoria\*\* | ✅ (só os administradores) | ✅ (só os departamentos) | ❌ | ❌ | ❌ |
| Personalizar o site | ✅ | ❌ | ❌ | ❌ | ❌ |
| Fazer e consultar cópias de segurança | ✅ | ❌ | ❌ | ❌ | ❌ |

\* *As alterações ao perfil só ficam ativas depois de aprovadas. O administrador decide todos os pedidos, menos os seus; o gestor decide os dos administradores.*

\*\* *O administrador audita os departamentos (com ou sem a participação de outros departamentos) e o gestor audita os administradores. Tudo é auditado, exceto as ações do gestor.*

\*\*\* *Por fazer: ver [Saída de um colaborador](#saída-de-um-colaborador).*

---

## 6. Funcionalidades

### Contas e acesso

- **Criar conta:** o gestor cria as contas de administrador; o administrador cria as de chefe, departamento e consultor. A primeira conta, criada na instalação, é a do gestor.
- **Nome de utilizador:** único, sem espaços, entre 4 e 30 caracteres.
- **Primeiro acesso:** quem cria a conta gera uma palavra-passe temporária, mostrada uma só vez e válida durante 24 horas; o utilizador tem de a mudar no primeiro início de sessão.
- **Login:** por email ou nome de utilizador, com palavra-passe. *Por fazer: CAPTCHA e 2FA.*
- **Sessão:** termina após 1 hora de inatividade.
- **Validade das palavras-passe:** as palavras-passe definidas pelo utilizador não expiram. *Por fazer: a administração definir de quanto em quanto tempo têm de ser mudadas.*
- **Tentativas falhadas:** após 5 tentativas, a conta fica bloqueada durante 15 minutos e é criado automaticamente um ticket para o gestor. Redefinir a palavra-passe também desbloqueia a conta. A conta do gestor não gera ticket.
- **Recuperar palavra-passe:** sem sessão, indica-se o nome de utilizador ou o email e é criado um ticket. Segue para os administradores; se a conta for de um administrador, segue para o gestor. Só pode haver um pedido em aberto por conta. A resposta do site é sempre a mesma, exista ou não a conta.
- **Palavra-passe do gestor:** não usa o ticket; a reposição é feita no servidor, por comando (ver [Instalação](plano-tecnico.md)). O mesmo comando serve para um administrador que perca o acesso.
- **Sucessão do gestor:** só há um gestor. Quando ele sai, tem de passar as credenciais a outra pessoa, que altera o email e a palavra-passe e passa a ser o gestor. Antes de sair, o gestor regista o equipamento da nova pessoa no parque informático, para ela não ficar bloqueada.
- **Editar perfil:** qualquer utilizador pode pedir alterações, que ficam pendentes até serem aprovadas.
- **Desativar conta:** a conta não é removida (*soft delete*), para preservar o histórico, e pode ser reativada. *Por fazer: eliminação definitiva com anonimização.*

### Acesso só a partir de equipamentos registados

Esta camada é adicional ao início de sessão e vem **desligada**: o gestor ativa-a na configuração. Quando está ativa, só entra quem usar um IP aprovado e ligado a um equipamento que lhe esteja associado.

- **Aprovado e associado à pessoa, ou a todo o seu departamento:** entra normalmente.
- **Não registado:** o acesso é recusado, o dispositivo fica registado como pendente e o gestor é avisado uma vez. Para o aprovar, o gestor escolhe o equipamento a que pertence.
- **Acesso pendente:** o utilizador vê que o seu equipamento está à espera de aprovação.
- **Reconhecimento:** faz-se pelo **IP fixo de cada dispositivo**, registado no parque informático (reservado no router ou no DHCP, ou atribuído sempre igual pela VPN no acesso remoto). O IP fica registado na auditoria. Atrás de um proxy, é preciso definir `TRUSTED_PROXIES`; sem isso, o site vê o IP do proxy. *Por fazer: testar com um proxy real.*
- **Equipamento do gestor:** o assistente de instalação não regista nenhum equipamento. O BusiForm fica instalado no servidor da empresa, ao qual todos acedem, e os pedidos feitos a partir do próprio servidor são sempre aceites, para o gestor nunca ficar sem acesso.

### Departamentos e subsecções

- **Departamentos:** o administrador cria, edita e arquiva departamentos e define quais os utilizadores de cada um. Um departamento só pode ser arquivado depois de mudar ou desativar os seus utilizadores; os documentos e tickets mantêm-se. O departamento da Administração não pode ser arquivado.
- **Subsecções:** aparecem no menu dos departamentos, pela ordem definida e depois por nome, e podem ter outras dentro (por exemplo, Recursos Humanos → Formações → 2026). Cada uma pode ter texto com formatação, imagens e documentos. Uma subsecção com outras ou com documentos dentro não pode ser arquivada.
- **Restrições:** as subsecções têm a mesma classificação dos documentos. Quem não pode abrir uma subsecção também não abre o que está dentro dela.

### Documentos

Cada documento tem uma classificação que define quem o pode ver:

| Classificação | Quem tem acesso |
|---|---|
| **Público** | Todos os utilizadores com sessão iniciada. |
| **Privado** | Apenas o departamento que o publicou, e os administradores. |
| **Restrito** | O chefe do departamento, quem o criou, os administradores e quem for autorizado: uma pessoa, um departamento, uma função (chefes ou colaboradores) ou uma função num departamento. |

- **Herança:** um documento herda as restrições da subsecção onde está (incluindo as das subsecções acima dela) e pode ter outras além dessas. As restrições somam-se: o documento nunca fica menos restrito do que a subsecção.
- **Ficha do documento:** título, descrição, data, autor, departamento e classificação.
- **Ordenação:** por data de publicação ou por ordem alfabética.
- **Gestor e administrador:** o administrador vê todos os documentos. O gestor só vê os públicos, e isso é verificado no servidor, não apenas no ecrã. O gestor não pode autorizar-se a si próprio.
- **Autorizações:** não têm prazo; mantêm-se até o documento passar a público ou ser retirado.
- **Arquivo:** ao substituir um documento, o anterior vai para o arquivo do departamento, com `v_` no fim do nome. Apagar um documento também o envia para o arquivo. O arquivo serve apenas para consulta.

Regras para ficheiros carregados:

- Tipos permitidos: imagem (PNG, JPG), PDF, vídeo (MP4, WebM) e áudio (MP3, WAV, OGG, M4A). Todos os outros são recusados.
- Tamanho máximo de 1 GB por ficheiro. Os limites do PHP e do servidor web têm de ser ajustados em conformidade (ver [Instalação](plano-tecnico.md)).
- A extensão e o tipo MIME são verificados no servidor. *Por fazer: análise de malware e quarentena.*
- O nome gravado em disco é aleatório; o nome original fica na base de dados.
- **Vídeos:** são carregados pela plataforma. *Por fazer: usar vídeos colocados numa pasta do servidor.*
- **Pré-visualização:** de imagens, vídeo, áudio e PDF, dentro da plataforma (o vídeo e o áudio são servidos por *streaming*).
- **Transferir e imprimir:** a plataforma não oferece essas opções. O leitor de PDF do navegador pode ter os seus próprios botões, e nada impede capturas de ecrã.

### Políticas da empresa

- **Publicação:** o administrador escreve as políticas da empresa e o chefe as do seu departamento, em texto. *Por fazer: políticas em ficheiro.*
- **Acesso:** **públicas**, lidas por todos menos o gestor; **privadas**, só pelo departamento (as da empresa, só pelos administradores); **restritas**, por quem for autorizado, como nos documentos.
- **Onde aparecem:** as públicas ficam na página inicial; as do departamento, na página desse departamento.
- **Atualizações:** quem pode ler a política é avisado sempre que ela é criada ou alterada; não há confirmação de leitura.

### Pedidos de suporte (tickets)

O utilizador preenche o formulário, escolhe a quem se destina o pedido, descreve o problema e acompanha o estado do pedido, em conversa com quem o trata.

- **Número:** gerado automaticamente no formato `nome_apelido_departamento_AAAAMMDD_HHMM`, com o departamento em minúsculas, sem acentos nem espaços (por exemplo, `joao_silva_informatica_20261129_1430`).
- **Destinatário:** o utilizador pode selecionar um departamento, um ou mais utilizadores específicos, ou ambos. Se selecionar um departamento, os utilizadores desse departamento veem e podem assumir o pedido; os destinatários individuais também o veem e podem tratá-lo, mesmo que pertençam a outro departamento. Quem assume fica como responsável. Só o autor e os destinos selecionados veem o ticket.
- **Assunto:** livre.
- **Data limite:** opcional. Se for definida na criação, o ticket é classificado como **urgente**. Serve para auditoria (saber se o pedido foi resolvido a tempo) e não impede que o ticket seja fechado depois do prazo; nesse caso fica registado como fechado fora do prazo.
- **Estados:**
  - **Aberto:** o ticket foi criado e aguarda tratamento.
  - **Pendente:** quem recebe o ticket indica o que falta para finalizar o pedido. O utilizador que o criou é notificado de que falta algo ou alguém para o pedido avançar. Volta a **Aberto** quando o que faltava é resolvido.
  - **Fechado:** o pedido foi concluído. Quem está a tratar o ticket é quem o fecha. Um ticket fechado não se reabre: cria-se um novo.
- **Transferência:** quem trata o ticket pode transferi-lo para outra pessoa ou para um departamento.
- **Acompanhamento:** o gestor e o administrador veem o estado de todos os tickets, mas não o assunto nem a conversa. Os que lhes são dirigidos tratam-nos normalmente.
- **Anexos:** apenas imagens (png, jpg) ou PDF, até 5 ficheiros de 5 MB cada, só para visualização. Cada anexo pertence ao ticket e fica na pasta privada `storage/app/private/tickets/{numero_do_ticket}/`.
- **Equipamento:** o formulário tem a opção **"O meu equipamento"**, que mostra só os equipamentos associados ao utilizador que faz o pedido (e não todos os da empresa). O utilizador assinala aquele ou aqueles a que o pedido diz respeito, e o ticket fica associado a eles.
- **Notificações:** quem participa é avisado das novidades do ticket. Depois de alguém assumir o pedido, só essa pessoa o trata.

### Parque informático

- **O que é:** registo simples dos equipamentos, como num GLPI reduzido. Cada equipamento tem tipo, marca, modelo, nº de série, IP fixo, departamento, data de aquisição, fornecedor, garantia, estado e, se se quiser, a fatura em PDF ou imagem (até 10 MB). Mostra também os tickets associados.
- **Estados:** ativo, em reparação, em armazém e abatido.
- **Tipos de equipamento:** definidos pelo gestor; cada tipo é **de uma pessoa** (computador, smartphone) ou **de um departamento** (impressora, projetor), que pode ter várias pessoas ou "Todo o departamento".
- **Associações:** as pessoas escolhem-se logo ao registar o equipamento. Ao escolher um departamento, só aparecem as pessoas desse departamento.
- **Reparações:** no departamento de Informática ou numa empresa externa, com avaria, datas e resultado. Enquanto a reparação decorre, o equipamento fica "Em reparação"; o histórico mantém-se.
- **Visão:** só o gestor gere e consulta o parque. As restantes pessoas veem os seus equipamentos ao criar um ticket.

### Memorandos

- **Funcionamento:** são notas (reunião, entrevista, etc.) que funcionam como uma conversa. Cada um é **privado** (só o autor) ou **restrito** (apenas quem tem permissão: uma ou mais pessoas, ou um ou mais departamentos, escolhidos pelo autor).
- **Privacidade:** nem o administrador nem o gestor veem os memorandos de outras pessoas sem permissão do autor.
- **Ramos:** o autor é o **principal**; cada participante trabalha no seu próprio **ramo** e só deixa sugestões. Todos os participantes veem os ramos uns dos outros, mas só o autor altera o conteúdo definitivo: incorpora o que quiser e fixa a **versão final**. Os ramos ficam guardados, como os *branches* do Git. A página verifica de poucos em poucos segundos se há novos ramos ou alterações desde que foi aberta.
- **Posição:** ficam numa **secção própria** na barra de navegação, com pesquisa própria (título ou texto). Não há chat em tempo real.

### Pesquisa

- **Caixa de pesquisa:** procura pelo **nome da subsecção** ou pelo **nome do documento** e mostra só o que o utilizador pode ver. Não procura dentro do texto dos ficheiros (para não travar).
- **Filtros:** por departamento e por data. *Por fazer: tipo de ficheiro e perfil.*
- **Memorandos:** têm a própria pesquisa, na secção de memorandos (título ou texto).

### Perfil do utilizador

- O utilizador tem nome completo, email empresarial, departamento, telefone (de preferência empresarial) e foto de perfil (até 2 MB, redimensionada automaticamente).
- Pode alterar a palavra-passe (regras em [Segurança](#segurança)).
- As restantes alterações ao perfil ficam **pendentes até serem aprovadas**.
- O gestor pode redefinir a palavra-passe de qualquer utilizador, e o administrador a das contas que gere.

### Saída de um colaborador

- **Desativar:** o administrador desativa a conta (pode ser reativada mais tarde). Os documentos e tickets mantêm-se.

*Os pontos seguintes estão por fazer:*

- **Documentos e tickets:** o administrador arquiva-os para consulta.
- **Memorandos privados:** depois de a conta ser desativada, o administrador vê um botão com a lista dos memorandos dessa conta, que permite exportar tudo em formato de texto, incluindo os ramos e as sugestões, com quem escreveu o quê e a data e hora; só depois decide se os apaga ou não. Esta exportação fica registada na auditoria e consta da página de privacidade.
- **Eliminar definitivamente:** quando estiver tudo tratado em segurança, o administrador apaga o conteúdo de forma segura e a conta é **anonimizada** (os dados pessoais são removidos); os tickets e registos que se mantenham ficam com a indicação "utilizador removido".

### Personalização

- O gestor pode alterar o **nome, o logótipo (PNG, JPG ou SVG, até 5 MB), o ícone (PNG ou ICO, até 1 MB) e a cor principal** do site.
- A configuração fica numa área própria.

### Notificações

- As notificações ficam no perfil do utilizador (centro de notificações), com estado de lida ou não lida.
- Avisam, por exemplo, quando há novidades num ticket, um pedido de perfil é decidido, uma política muda, alguém recebe acesso a conteúdo restrito ou um memorando é partilhado.
- *Por fazer: envio por email, opcional.*

### Auditoria

- **O que regista:** inícios de sessão (com IP e navegador), consulta de documentos restritos e alterações a documentos, autorizações, subsecções, políticas, contas, departamentos e perfis, além de transferências e fechos de tickets e exportações de relatórios.
- **Cada registo** indica quem fez, quando e sobre o quê. Fica guardado na base de dados durante 1 ano; a limpeza é feita pela tarefa agendada.
- **Relatórios:** num painel por período, que também abre numa página preparada para imprimir ou guardar em PDF. Incluem os tickets por estado e fora do prazo, o tempo médio de resolução, os documentos por departamento e as ações por utilizador.
- **Quem consulta:** o administrador audita os departamentos (com ou sem a participação de outros departamentos) e o gestor audita os administradores. Tudo é registado e auditado, exceto as ações do gestor.

---

## 8. Segurança e privacidade

### Segurança

- **Palavras-passe em hash** (bcrypt), nunca guardadas em texto simples. Mínimo de 8 caracteres, com pelo menos uma letra maiúscula, uma minúscula, um número e um carácter especial.
- **Limite de tentativas de login:** por conta, com bloqueio de 15 minutos após 5 falhas e aviso ao gestor. *Por fazer: limite por IP.*
- **Recuperação de palavra-passe:** o formulário público dá sempre a mesma resposta, para não revelar que contas existem, e só permite um pedido em aberto por conta. *Por fazer: limite de pedidos por IP.*
- **Acesso por equipamento registado:** quando ativo, só entram os dispositivos aprovados (ver [Funcionalidades](#6-funcionalidades)). É uma camada adicional, e um IP pode ser falsificado dentro da rede, por isso não substitui o início de sessão.
- **Documentos protegidos:** os ficheiros ficam em armazenamento privado (`storage/app/private`) e só são entregues por um controlador, depois de verificar a classificação e as permissões. A pré-visualização não impede que alguém copie o conteúdo por outros meios.
- **Anexos de tickets:** tratados da mesma forma que os documentos (armazenamento privado, validação do tipo no servidor). Cada ticket tem uma pasta própria, identificada pelo número do ticket, dentro de `storage/app/private/tickets/`.
- **Logótipo SVG:** é servido com regras que impedem a execução de scripts.
- **Conteúdo privado e restrito:** o gestor não o vê nem se pode autorizar a si próprio. Quem gere o servidor tem acesso técnico à base de dados e aos ficheiros, por isso esta é uma regra da aplicação e não uma proteção total.
- **Permissões por perfil:** cada ação é validada no servidor (*Policies*), e não apenas escondida no ecrã.
- **Sessão:** expira após 1 hora de inatividade; proteção CSRF ativa. Em produção, usar HTTPS e `SESSION_SECURE_COOKIE=true`.
- **Produção:** `APP_DEBUG=false` e `APP_ENV=production`.
- **Instalador:** fica fechado assim que existe a conta do gestor, e o endereço passa a abrir o login. *Por fazer: chave de instalação. Até lá, faz a instalação antes de o site ficar acessível a outras pessoas.*

### Privacidade e proteção de dados (RGPD)

A plataforma guarda dados pessoais, por isso a empresa deve ser clara com os trabalhadores sobre o que se guarda e quem o vê, mesmo funcionando apenas nos seus servidores. O BusiForm inclui uma página de privacidade, visível a todos, que explica:

- **Que dados guarda:** nome, email empresarial, telefone, foto, departamento, equipamentos associados, endereços IP e os registos de ações.
- **Para que servem:** gerir contas e acessos, tratar pedidos de suporte e garantir a segurança e a conformidade com as políticas da empresa.
- **Quem os vê:** o administrador vê todo o conteúdo da empresa e a auditoria dos departamentos; o gestor não vê conteúdo privado nem restrito e só vê a auditoria dos administradores; a conversa de um ticket só é visível para quem participa nele; os memorandos só são visíveis para o autor e para quem ele convidou.
- **Durante quanto tempo:** os registos de ações são mantidos durante 1 ano; as contas desativadas mantêm-se, para preservar o histórico.
- **Direitos dos utilizadores:** consultar os seus dados no perfil e pedir a correção. *Por fazer: eliminação com anonimização.*

> Esta secção descreve o comportamento da plataforma e não substitui a avaliação jurídica de cada empresa.

---
