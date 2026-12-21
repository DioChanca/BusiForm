# BusiForm

**Plataforma web interna para organizar documentos, políticas, pedidos de suporte e equipamentos de uma empresa.**

Os departamentos publicam informação, os colaboradores consultam os conteúdos autorizados e pedem ajuda à equipa responsável. Os tickets podem ser associados aos equipamentos registados no parque informático.

> **Estado:** em desenvolvimento; este README descreve o produto planeado e não confirma que todas as funcionalidades já estejam implementadas. Projeto de portfólio, construído com Laravel (PHP) e MySQL.

### Em resumo

- **Utilizadores:** Gestor, Administrador, Editor e Consultor.
- **Módulos:** documentos e políticas, tickets, equipamentos, memorandos, notificações e auditoria.
- **Instalação prevista:** pacote ZIP com assistente de configuração; cada empresa tem a sua própria instalação.
- **Tecnologias:** Laravel, PHP 8.3 ou superior e MySQL.

---

## Índice

1. [O que é o BusiForm](#1-o-que-é-o-busiform)
2. [Utilizadores e tarefas](#2-utilizadores-e-tarefas)
3. [Requisitos](#3-requisitos)
4. [Modelo conceptual](#4-modelo-conceptual)
5. [Perfis e permissões](#5-perfis-e-permissões)
6. [Funcionalidades](#6-funcionalidades)
7. [Interface e usabilidade](#7-interface-e-usabilidade)
8. [Segurança e privacidade](#8-segurança-e-privacidade)
9. [Instalação](#9-instalação)
10. [Organização do código](#10-organização-do-código)
11. [Plano de desenvolvimento](#11-plano-de-desenvolvimento)

---

## 1. O que é o BusiForm

O BusiForm centraliza quatro coisas:

- **Documentos classificados** (públicos, privados ou restritos), organizados por departamento e subsecção, e as **políticas da empresa**.
- **Pedidos de suporte (tickets)**, através de um formulário em que o colaborador descreve o problema e recebe resposta da equipa responsável.
- **Parque informático**, um registo simples dos equipamentos da empresa (na linha do GLPI, mas mais reduzido), ligado aos tickets e ao acesso à plataforma.
- **Memorandos**, notas (reuniões, entrevistas, etc.), privadas ou restritas a quem tem permissão, que funcionam como uma conversa: quem tem permissão deixa sugestões e o autor decide o conteúdo final.

Cada pessoa entra com a sua conta e só vê o que o seu perfil e departamento permitem.

### Público e contexto

O produto destina-se a empresas que alojam a sua própria instalação. A instalação por ZIP e assistente é uma meta do projeto (ver [Instalação](#9-instalação)); não há várias empresas na mesma instalação. O uso previsto é pela intranet. O acesso externo é feito por VPN, com os dispositivos configurados e registados pela empresa.

A interface está planeada em português e inglês, com textos em ficheiros de tradução. A meta de capacidade é suportar centenas de contas; o desempenho ainda precisa de ser medido.

### Objetivos

- Aproximar os colaboradores, com uma comunicação mais eficiente e colaborativa.
- Garantir que todos têm acesso à informação de que precisam.
- Manter os documentos importantes atualizados, organizados e acessíveis, sem perda de informação.
- Dar à equipa de suporte uma visão clara dos pedidos e dos equipamentos a que dizem respeito.
- Ser transparente com os trabalhadores sobre os dados que guarda e sobre quem os pode ver (ver [Privacidade](#privacidade-e-proteção-de-dados-rgpd)).

### O que o BusiForm não faz

- **Controlo de versões de documentos:** o departamento coloca o documento certo e, se for preciso, substitui-o. O documento substituído ou apagado não se perde: vai para o arquivo do departamento, só para consulta.
- **Chat em tempo real:** não existe. A conversa faz-se por tickets e por memorandos partilhados.

### Glossário

| Termo | Significado |
|---|---|
| **Gestor** | Pessoa externa que prepara o site (a plataforma): instalação, contas de administrador, equipamentos e a parte técnica; não tem acesso a ficheiros ou pastas da empresa. |
| **Administrador** | Pessoa da administração da empresa: define a organização, publica as políticas da empresa e consulta a auditoria. |
| **Editor** | Utilizador de um departamento que gere as subsecções, documentos e tickets desse departamento. |
| **Consultor** | Colaborador que consulta, partilha e transfere ficheiros dentro dos limites do administrador e envia pedidos de suporte. |
| **Subsecção** | Página dentro de um departamento, com texto, imagens e documentos. |
| **Ticket** | Pedido de suporte. |
| **Equipamento** | Item do parque informático. O gestor define os tipos e se cada um é **de uma pessoa** (computador, smartphone, tablet: um só utilizador) ou **de um departamento** (impressora, telefone fixo, projetor, switch de rede, etc.: vários utilizadores). |
| **Memorando** | Nota (reunião, entrevista, etc.), privada ou restrita a quem tem permissão, que os participantes comentam com sugestões; só o autor altera o conteúdo final. |
| **Ramo** | Cópia de trabalho de um memorando onde cada participante deixa as suas sugestões, sem alterar o do autor. |
| **Arquivo** | Pasta de cada departamento onde ficam os documentos substituídos ou apagados, só para consulta. |

Os nomes Gestor, Administrador, Editor e Consultor são usados de forma consistente neste documento e no código.

### Gestor e administrador, em resumo

O gestor trata do site; o administrador trata da empresa. Cada um gere o que lhe é permitido:

- só o gestor (elemento externo) gere as contas de administrador, define os tipos de equipamento, associa utilizadores a equipamentos, trata as recuperações de palavra-passe, pode redefinir qualquer palavra-passe, personaliza o site, define as cópias de segurança e audita os administradores;
- só o administrador cria e gere departamentos e utilizadores (editores e consultores), publica as políticas da empresa e audita os departamentos; se o gestor precisar de mexer num departamento ou num utilizador, decide-o com o administrador (fora da plataforma, sem tickets), e é o administrador quem o faz;
- o administrador vê todo o conteúdo da empresa, incluindo os documentos privados e restritos;
- o gestor é externo: instala e prepara a plataforma, cria as contas de administrador a pedido da empresa e dá suporte técnico, mas não tem acesso a pastas, ficheiros ou documentos da empresa; não se pode autorizar a si próprio;
- **nenhum dos dois** vê os memorandos privados ou restritos de outras pessoas sem ter sido autorizado pelo autor; a única exceção é a exportação feita pelo administrador quando a conta do autor é desativada.

---

## 2. Utilizadores e tarefas

A análise de utilizadores e tarefas vem antes do desenho: quem usa, o que precisa de fazer e em que contexto.

### Utilizadores e tarefas

| Perfil | Tarefas principais | Caracterização |
|---|---|---|
| Gestor | Instalar e preparar a plataforma, gerir contas de administrador, equipamentos e cópias de segurança | Perfil técnico externo; um só; sem acesso a ficheiros ou pastas da empresa |
| Administrador | Definir departamentos e utilizadores, auditar os departamentos, publicar políticas | Administração da empresa |
| Editor | Gerir subsecções, documentos e tickets do departamento | Colaborador de um departamento |
| Consultor | Consultar e partilhar ficheiros dentro dos limites do administrador; pedir suporte | Qualquer colaborador |

### Contexto de utilização

- Intranet da empresa; acesso de fora por VPN, só a partir de equipamentos registados.
- Do smartphone à TV, em navegadores recentes.
- Centenas de utilizadores; interface em português e inglês.

### Contextos e necessidades

O levantamento considera três contextos complementares:

| Contexto | Situação de utilização | Necessidade principal | Implicação para a interface |
|---|---|---|---|
| Trabalho diário | Colaborador consulta documentos, políticas, memorandos ou pede ajuda durante o trabalho | Encontrar informação autorizada e perceber o estado do pedido | Pesquisa simples, estados visíveis e tarefas diretas |
| Gestão departamental | Administrador ou Editor organiza conteúdos, equipamentos e pedidos | Gerir informação sem expor dados a perfis indevidos | Navegação por departamento, classificação clara e permissões no servidor |
| Acesso técnico | Gestor instala e mantém a plataforma; o acesso externo usa VPN e equipamentos registados | Preparar o serviço e controlar o acesso | Assistente de instalação, autenticação forte e regras de equipamento explícitas |

O levantamento combina perfis e tarefas, cenário de uso, intranet/VPN, dependência de equipamentos registados e proteção de documentos, memorandos e conversas. Os requisitos da secção 3 orientam o desenho. As metas RNF-US-01 a RNF-US-03 são hipóteses a validar, não resultados já medidos.

### Um exemplo do dia a dia

A Ana, do departamento de Recursos Humanos (Editor), publica uma circular como documento restrito, autorizando só a chefia. O João, colaborador de outro departamento (Consultor), tem um problema com o computador e abre um ticket; como o computador está registado no parque informático, escolhe-o em "O meu equipamento" e o ticket fica associado a ele. A equipa de Informática responde, e o João recebe a notificação no seu perfil.

### Esquemas

Os esquemas estão na pasta [`esquemas`](esquemas) e ilustram os fluxos descritos neste documento.

#### Rastreabilidade dos fluxos

| Esquema | Requisitos relacionados | O que o fluxo verifica |
|---|---|---|
| 01 — Perfis e acessos | RF01, RF05–RF09, RF13–RF17 | Limites de perfil para conteúdo, equipamento, memorando e tickets |
| 02 — Autenticação e contas | RF01–RF03, RF14; RNF01–RNF03, RNF09–RNF10 | Criação, autenticação, bloqueio, recuperação e sessão |
| 03 — Documentos | RF07; RNF03, RNF11 | Validação, classificação, autorização e arquivo |
| 04 — Ciclo de tickets | RF09–RF10, RF13 | Destinatário, equipamento associado, tratamento, transferência e fecho |
| 05 — Pesquisa | RF08, RF15; RNF03, RNF15 | Filtros e aplicação das permissões antes de apresentar resultados |
| 06 — Consultar documento | RF07–RF08; RNF03 | Verificação de autorização no servidor antes da pré-visualização |
| 07 — Criar pedido de suporte | RF09–RF10, RF13; RNF03 | Validação, associação opcional ao equipamento e notificação |

Os esquemas existentes detalham sobretudo autenticação, documentos, pesquisa e tickets. Os fluxos de parque informático, políticas e memorandos ainda precisam de diagramas próprios para cobrir todos os requisitos específicos desta versão.

![Perfis Gestor, Administrador, Editor e Consultor e o seu nível de acesso](esquemas/01_perfis_acesso.png)

*01 — Perfis e nível de acesso: o que cada perfil faz e o que pode ver. O Administrador vê todos os documentos e apenas o estado dos tickets; o Consultor partilha, mas não transfere.*

![Criação de conta, senha temporária, login, CAPTCHA, 2FA, bloqueio e recuperação](esquemas/02_autenticacao_contas.png)

*02 — Autenticação e contas: criação, senha temporária de 24 horas, login com CAPTCHA e 2FA, 3 falhas, bloqueio e recuperação por ticket.*

![Classificação de documentos, malware, pré-visualização e arquivo](esquemas/03_documentos_classificacao.png)

*03 — Documentos: carregamento, validação com malware, classificação, armazenamento privado, pré-visualização controlada e arquivo.*

![Ciclo de tickets: destinatário, aberto, pendente, tratamento e fecho](esquemas/04_tickets_ciclo.png)

*04 — Pedidos de suporte: destinatário, criação, estados Aberto/Pendente/Fechado, tratamento e fecho sem reabertura; a transferência é opcional.*

![Pesquisa por nome, filtros de departamento/tipo/data e resultados autorizados](esquemas/05_pesquisa_resultados.png)

*05 — Pesquisa: nome de documento ou subsecção, filtros e resultados apenas do que o utilizador pode ver.*

![Consultar documento: sessão, acesso e pré-visualização](esquemas/06_Consultar_Documento_v2.png)

*06 — Consultar documento: utilizador com sessão, pedido de consulta, verificação de acesso no servidor e pré-visualização controlada. A interface não disponibiliza uma ação de transferência.*

![Criar pedido de suporte: destinatário, conteúdo, guardar, Aberto, notificar e confirmar](esquemas/07_Criar_Pedido_Suporte_v2.png)

*07 — Criar pedido de suporte: escolha do destinatário, preenchimento, validação, guardar, estado Aberto, notificação e confirmação ao utilizador; a correção volta ao formulário.*

Versões editáveis em `.drawio`: [Consultar Documento_v2](<esquemas/Consultar Documento_v2.drawio>), [Criação de Pedido de Suporte_v2](<esquemas/Criação de Pedido de Suporte_v2.drawio>) e [Autenticação_v2](<esquemas/Autenticação_v2.drawio>).

---

## 3. Requisitos

### Requisitos funcionais

| ID | Requisito | Quem |
|---|---|---|
| RF01 | Criar contas conforme o perfil (Gestor → Administradores; Administrador → Editores e Consultores) e gerir contas (editar, desativar, eliminar); primeiro acesso com senha temporária de 24 h, trocada no primeiro login | Gestor, Administrador |
| RF02 | Iniciar sessão por email ou nome de utilizador, com CAPTCHA e 2FA | Todos |
| RF03 | Recuperar a palavra-passe por ticket; o Gestor confirma a identidade e redefine; a recuperação da própria conta do Gestor é por comando no servidor | Administrador, Editor, Consultor |
| RF04 | Editar o perfil, com aprovação do Administrador | Todos |
| RF05 | Gerir departamentos e associar utilizadores | Administrador |
| RF06 | Gerir subsecções em vários níveis | Administrador, Editor |
| RF07 | Publicar documentos públicos, privados ou restritos, com arquivo e substituição; a plataforma não disponibiliza ações de transferência ou impressão | Administrador, Editor |
| RF08 | Pesquisar documentos e subsecções autorizados | Todos |
| RF09 | Criar, assumir, transferir (opcional) e fechar tickets; estados Aberto/Pendente/Fechado; ticket fechado não se reabre | Todos, conforme o destinatário |
| RF10 | Receber notificações no perfil | Todos |
| RF11 | Registar ações para auditoria | Sistema |
| RF12 | Personalizar o site e gerir cópias de segurança | Gestor |
| RF13 | Gerir o parque informático e ligar equipamentos a tickets | Gestor, Administrador (associações e tipos: só Gestor) |
| RF14 | Aceitar apenas equipamentos registados | Sistema |
| RF15 | Publicar políticas da empresa | Administrador |
| RF16 | Criar e partilhar memorandos com ramos de sugestões | Todos |
| RF17 | Gerar relatórios de auditoria em dashboard | Administrador (departamentos), Gestor (administradores) |

### Requisitos não funcionais

| ID | Categoria | Requisito |
|---|---|---|
| RNF01 | Segurança | Palavras-passe em bcrypt, nunca em texto simples |
| RNF02 | Segurança | Bloqueio após 3 falhas (padrão), com aviso ao Gestor; sessão expira após 1 hora de inatividade |
| RNF03 | Segurança | Permissões validadas no servidor; HTTPS em produção |
| RNF04 | Privacidade | Página de privacidade; registos de ações mantidos durante 1 ano |
| RNF05 | Portabilidade | Windows ou Linux, PHP 8.3 ou superior e MySQL |
| RNF06 | Instalação | ZIP com dependências e assistente no navegador |
| RNF07 | Capacidade | Centenas de utilizadores registados, com pelo menos 50 sessões simultâneas conforme RNF14 |
| RNF08 | Compatibilidade | Do smartphone à TV, em navegadores recentes |
| RNF09 | Segurança | Autenticação em dois fatores (2FA) e CAPTCHA no registo e no login |
| RNF10 | Segurança | Palavra-passe mínima de 16 caracteres, com letras, números e caracteres especiais |
| RNF11 | Segurança | Validação de ficheiros e anexos por tipo/MIME, tamanho e malware, com quarentena |
| RNF12 | Privacidade | Cópias de segurança diárias, com teste periódico de restauro |
| RNF13 | Privacidade | Partilha com colaboradores com contactos prontos (email e telefone) |
| RNF14 | Desempenho | Páginas a carregar em menos de 5 segundos; até 50 utilizadores simultâneos sem aumento significativo do tempo de resposta (ex.: operações típicas < 2 s) |
| RNF15 | Desempenho | Criação de contas pelo Gestor/Administrador simples e rápida; pesquisa com filtros (departamento/cargo e tipo de ficheiro) |
| RNF16 | Usabilidade | Arrastar e soltar para agrupar ficheiros; interface simples e intuitiva |
| RNF17 | Usabilidade | Tutoriais e linha de assistência para problemas técnicos |
| RNF18 | Compatibilidade | Disponível em português e inglês; testes antes de cada atualização |
| RNF19 | Disponibilidade | Funcional 24/7 (ou praticamente todo o tempo laboral definido) |

### Requisitos de usabilidade

> Valores propostos, ainda por confirmar e testar.

| ID | Tarefa | Meta |
|---|---|---|
| RNF-US-01 | Um Consultor novo abre um ticket sem ajuda | 90% concluem |
| RNF-US-02 | Encontrar um documento autorizado | menos de 30 segundos |
| RNF-US-03 | Satisfação no uso | pelo menos 4 em 5 |

---

## 4. Modelo conceptual

**Metáfora proposta:** um arquivo de escritório (departamentos são armários, subsecções são pastas) com um balcão de pedidos (os tickets).

### Objetos, atributos e ações

| Objeto | Atributos | Ações |
|---|---|---|
| Utilizador | nome, email, perfil, departamento | criar, editar, desativar |
| Departamento | nome, utilizadores | criar, editar, arquivar |
| Subsecção | nome, conteúdo, restrições | criar, editar, apagar |
| Documento | título, descrição, data, autor, classificação | publicar, consultar, substituir, arquivar |
| Ticket | número, assunto, destinatário, estado, data limite | enviar, assumir, transferir, fechar |
| Notificação | estado (lida ou não) | consultar |
| Equipamento | tipo, marca, modelo, nº de série, IP, estado | registar, associar |
| Política | texto ou documento, âmbito | publicar, ler |
| Memorando | título, texto, autor, permissões | partilhar, sugerir, fixar versão final |

### Relações

- Um departamento tem vários utilizadores; cada utilizador pertence a um departamento. O gestor é externo e não pertence a nenhum departamento.
- Um departamento tem subsecções, que podem conter outras subsecções e documentos.
- Um ticket dirige-se a um departamento ou a um ou mais utilizadores.
- Um equipamento pode estar ligado a tickets; conforme o tipo, tem um ou vários utilizadores.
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

Há quatro perfis. Cada utilizador tem um só perfil e pertence a um só departamento. Um departamento pode ter vários utilizadores. Os administradores pertencem ao departamento da Administração, criado pelo instalador; as contas de administrador criadas pelo gestor ficam nele. O gestor é externo: não pertence a nenhum departamento e não vê conteúdo da empresa; só gere a plataforma, os equipamentos, as contas de administrador e a auditoria dessas contas.

| Ordem | Perfil | Responsabilidade |
|---|---|---|
| 1 | **Gestor** (externo) | Prepara a plataforma e o parque informático, cria as contas de administrador e audita essas contas. Não tem acesso a documentos, pastas ou ficheiros da empresa. |
| 2 | **Administrador** | Gere departamentos e utilizadores (editores e consultores), o parque informático, os documentos e as políticas da empresa, e audita os departamentos. |
| 3 | **Editor** (departamento) | Gere as subsecções, documentos e tickets do seu departamento. |
| 4 | **Consultor** (colaborador) | Consulta e partilha ficheiros dentro dos limites do administrador e envia pedidos de suporte. |

A "ordem" serve só para listar os perfis; não é uma hierarquia (o gestor não pode fazer tudo o que o administrador faz, nem o contrário).

### Matriz de permissões por recurso

Legenda: ✅ permitido · ❌ não permitido · 🏢 apenas no seu departamento · 👁️ conforme a classificação do documento · 👤 apenas se for escolhido como destinatário

**Contas e perfis**

| Ação | Gestor | Administrador | Editor | Consultor |
|---|:---:|:---:|:---:|:---:|
| Iniciar sessão (a partir de um equipamento registado) | ✅ | ✅ | ✅ | ✅ |
| Criar, editar e apagar contas de administrador | ✅ | ❌ | ❌ | ❌ |
| Criar, editar e apagar contas de editor e consultor | ❌ | ✅ | ❌ | ❌ |
| Desativar e reativar contas de editor e consultor | ❌ | ✅ | ❌ | ❌ |
| Tratar o conteúdo de quem sai (arquivar/anonimizar, eliminar)\*\*\* | ❌ | ✅ | ❌ | ❌ |
| Pedir edição do próprio perfil\* | ✅ | ✅ | ✅ | ✅ |
| Aprovar edições de perfil | ✅ | ✅ | ❌ | ❌ |
| Pedir recuperação da palavra-passe (ticket) | ❌ | ✅ | ✅ | ✅ |
| Tratar recuperações de palavra-passe | ✅ | ❌ | ❌ | ❌ |
| Redefinir a palavra-passe de qualquer utilizador | ✅ | ❌ | ❌ | ❌ |
| Alterar a própria palavra-passe | ✅ | ✅ | ✅ | ✅ |
| Definir a validade das palavras-passe | ❌ | ✅ | ❌ | ❌ |

**Departamentos, subsecções, documentos e políticas**

| Ação | Gestor | Administrador | Editor | Consultor |
|---|:---:|:---:|:---:|:---:|
| Criar, editar e apagar departamentos | ❌ | ✅ | ❌ | ❌ |
| Atribuir utilizadores a departamentos | ❌ | ✅ | ❌ | ❌ |
| Criar, editar e apagar subsecções | ❌ | ✅ | 🏢 | ❌ |
| Criar, editar e apagar documentos | ❌ | ✅ | 🏢 | ❌ |
| Definir quem acede a um documento ou subsecção restritos | ❌ | ✅ | 🏢 | ❌ |
| Consultar documentos (o administrador vê todos; o editor, o seu departamento; o consultor, o que lhe foi autorizado) | ❌ | ✅ | 👁️ | 👁️ |
| Consultar o arquivo do departamento | ❌ | ✅ | 🏢 | ❌ |
| Publicar e atualizar as políticas públicas da empresa | ❌ | ✅ | ❌ | ❌ |
| Definir e atualizar as políticas de um departamento | ❌ | ✅ | ❌ | ❌ |
| Ler políticas (as restritas, só as do seu departamento) | ❌ | ✅ | 👁️ | 👁️ |
| Pesquisar documentos e subsecções que pode ver | ❌ | ✅ | ✅ | ✅ |
| Partilhar ficheiros (dentro dos limites do administrador) | ❌ | ❌ | ❌ | ✅ |

**Suporte, equipamento, memorandos e site**

| Ação | Gestor | Administrador | Editor | Consultor |
|---|:---:|:---:|:---:|:---:|
| Enviar tickets | ✅ | ✅ | ✅ | ✅ |
| Ver os seus próprios tickets | ✅ | ✅ | ✅ | ✅ |
| Acompanhar o estado de todos os tickets (sem interferir) | ✅ | ✅ | ❌ | ❌ |
| Tratar e fechar tickets dirigidos a si ou ao seu departamento | 👤 | 👤 | 🏢 | 🏢 |
| Transferir um ticket para outro utilizador ou departamento | 👤 | 👤 | 🏢 | 🏢 |
| Gerir o parque informático | ✅ | ✅ | ❌ | ❌ |
| Definir os tipos de equipamento | ✅ | ❌ | ❌ | ❌ |
| Associar utilizadores a equipamentos | ✅ | ❌ | ❌ | ❌ |
| Ver todos os equipamentos | ✅ | ✅ | ❌ | ❌ |
| Ver os equipamentos que lhe estão associados | ✅ | ✅ | ✅ | ✅ |
| Criar memorandos, partilhá-los e propor alterações (num ramo próprio) nos que lhes foram partilhados | ✅ | ✅ | ✅ | ✅ |
| Ler memorandos que não criou nem lhe foram partilhados | ❌ | ❌ | ❌ | ❌ |
| Exportar em texto os memorandos de uma conta desativada\*\*\* | ❌ | ✅ | ❌ | ❌ |
| Consultar os relatórios de auditoria\*\* | ✅ (só os administradores) | ✅ (só os departamentos) | ❌ | ❌ |
| Personalizar o nome, o logótipo, o ícone e as cores do site | ✅ | ❌ | ❌ | ❌ |
| Definir e executar as cópias de segurança | ✅ | ❌ | ❌ | ❌ |

\* *As alterações ao perfil só ficam ativas depois de aprovadas. O gestor e o administrador não aprovam as suas próprias alterações: o gestor é aprovado por um administrador, e um administrador por outro administrador ou pelo gestor.*

\*\* *O administrador audita os departamentos (com ou sem a participação de outros departamentos) e o gestor audita os administradores. Tudo é auditado, exceto as ações do gestor.*

\*\*\* *Os memorandos privados de quem sai têm regras próprias (ver [Saída de um colaborador](#saída-de-um-colaborador)).*

---

## 6. Funcionalidades

### Contas e acesso

- **Criar conta:** o gestor cria as contas de administrador; o administrador cria as de editor e consultor e os departamentos. A primeira conta, criada na instalação, é a do gestor. Se o gestor precisar de mexer num departamento ou utilizador, decide com o administrador (fora da plataforma, sem tickets).
- **Nome de utilizador:** único, sem espaços, entre 4 e 30 caracteres.
- **Primeiro acesso:** quem cria a conta gera uma palavra-passe temporária, mostrada uma só vez e válida durante 24 horas; o utilizador tem de a mudar no primeiro início de sessão.
- **Login:** por email ou nome de utilizador, com palavra-passe, CAPTCHA e 2FA, para todos os utilizadores, a partir de um equipamento registado (ver abaixo).
- **Sessão:** termina após 1 hora de inatividade.
- **Validade das palavras-passe:** a administração define se são **permanentes** ou **temporárias** (e, nestas, de quanto em quanto tempo expiram), sem exceções: vale para todos os utilizadores, incluindo o gestor e os administradores. Quando expira, o utilizador tem de a mudar no início de sessão seguinte.
- **Tentativas falhadas:** após 3 tentativas, a conta fica bloqueada e é criado automaticamente um ticket para o gestor; o gestor ou o administrador decidem o que fazer. Se for a conta do gestor, o aviso vai para o administrador e o desbloqueio faz-se no servidor.
- **Recuperar palavra-passe:** sem sessão, abre-se a página de ticket, indica-se o nome de utilizador ou o email, e o assunto "esqueci utilizador/palavra-passe" é escolhido automaticamente. O ticket vai para o gestor, que trata destas recuperações depois de confirmar a identidade de quem pede. A resposta do site é sempre a mesma, exista ou não a conta.
- **Palavra-passe do gestor:** não usa o ticket; a reposição é feita no servidor, por comando (ver [Instalação](#9-instalação)). O mesmo comando serve para um administrador que perca o acesso.
- **Sucessão do gestor:** só há um gestor. Quando ele sai, tem de passar as credenciais a outra pessoa, que altera o email e a palavra-passe e passa a ser o gestor. Antes de sair, o gestor regista o equipamento da nova pessoa no parque informático, para ela não ficar bloqueada.
- **Editar perfil:** qualquer utilizador pode pedir alterações, que ficam pendentes até serem aprovadas.
- **Apagar conta:** a conta é desativada e não removida (*soft delete*), para preservar o histórico de tickets e a auditoria. Uma conta desativada pode ser reativada, mas não transferida para outra pessoa.

### Acesso só a partir de equipamentos registados

Esta camada é adicional ao início de sessão: não o substitui.

- **Registado e associado a este utilizador:** entra normalmente.
- **Não registado, ou sem utilizador associado:** o site mostra uma mensagem de equipamento não autorizado e notifica o gestor, que o associa a um utilizador existente ou cria um novo utilizador (com o administrador, se for preciso). É o caso de telemóveis e portáteis pessoais, que ficam sem acesso.
- **Acesso pendente:** o utilizador vê que o seu equipamento está à espera de aprovação.
- **Reconhecimento:** faz-se pelo **IP fixo de cada dispositivo**, registado no parque informático (reservado no router ou no DHCP, ou atribuído sempre igual pela VPN no acesso remoto). Um dispositivo sem IP fixo não é reconhecido, e cada dispositivo tem um só IP. Atrás de VPN ou proxy, o servidor só confia no IP real indicado pelos proxies configurados; o IP fica registado na auditoria.
- **Equipamento do gestor:** o assistente de instalação não regista nenhum equipamento. O BusiForm fica instalado no servidor da empresa, ao qual todos acedem, e os pedidos feitos a partir do próprio servidor são sempre aceites, para o gestor nunca ficar sem acesso.

### Departamentos e subsecções

- **Departamentos:** o administrador cria, edita e apaga departamentos e define quais os utilizadores de cada um e as políticas do departamento (se o gestor precisar, decide com o administrador). O utilizador não escolhe o seu departamento. Um departamento com documentos ou tickets ligados não pode ser removido: fica **arquivado**, e os seus dados (documentos, tickets, etc.) mantêm-se e entram nas cópias de segurança. Os utilizadores desse departamento passam também para arquivo e são apagados quando já não forem precisos.
- **Subsecções:** cada departamento tem uma área para gerir as subsecções, que aparecem na barra de navegação, em menu *dropdown*, por ordem alfabética. As subsecções podem ter outras subsecções dentro (vários níveis); por exemplo, Recursos Humanos → Formações → 2026, ou Recursos Humanos → Documentos para imprimir → Folha de ausência. Cada subsecção pode conter texto (editor visual simples), imagens e documentos.
- **Restrições:** as subsecções também podem ter restrições de acesso, mesmo com documentos lá dentro.

### Documentos

Cada documento tem uma classificação que define quem o pode ver:

| Classificação | Quem tem acesso |
|---|---|
| **Público** | Todos os utilizadores com sessão iniciada. |
| **Privado** | Apenas o departamento que o publicou. |
| **Restrito** | Apenas os departamentos ou utilizadores expressamente autorizados pelo departamento que o publicou. |

- **Herança:** um documento herda as restrições da subsecção onde está (incluindo as das subsecções acima dela) e pode ter outras além dessas. As restrições somam-se: o documento nunca fica menos restrito do que a subsecção.
- **Ficha do documento:** título, descrição, data e autor.
- **Ordenação:** por data de publicação ou por ordem alfabética.
- **Gestor e administrador:** o administrador vê todos os documentos (privados e restritos). O gestor não tem acesso a documentos, pastas ou ficheiros da empresa, e isso é verificado no servidor, não apenas no ecrã. O gestor não pode autorizar-se a si próprio.
- **Autorizações:** não têm prazo; mantêm-se até o documento passar a público ou ser retirado.
- **Arquivo:** ao substituir um documento, o anterior vai para o arquivo do departamento, com `v_` no fim do nome. Apagar um documento também o envia para o arquivo. O arquivo serve apenas para consulta.

Regras para ficheiros carregados:

- Tipos permitidos: imagem (png, jpg), vídeo, áudio e PDF. Todos os outros (incluindo Office, texto e ZIP) são recusados.
- Tamanho máximo definido na configuração (por omissão, 1 GB por ficheiro). Os limites do PHP e do servidor web têm de ser ajustados em conformidade (ver [Instalação](#9-instalação)).
- A extensão e o tipo MIME são verificados no servidor.
- O nome gravado em disco é aleatório; o nome original fica na base de dados.
- **Vídeos:** podem ser carregados pela plataforma ou colocados pelo gestor numa pasta do servidor definida na configuração e indicados pelo nome; o servidor só aceita caminhos dentro dessa pasta.
- **Pré-visualização:** de imagens, vídeo, áudio e PDF, dentro da plataforma (o vídeo e o áudio são servidos por *streaming*).
- **Transferir e imprimir:** a plataforma não oferece essas opções. Isto reduz a cópia acidental, mas não impede capturas de ecrã nem fotografias.

### Políticas da empresa

- **Publicação:** o administrador publica e atualiza as políticas numa **secção própria**, com texto corrido (com ou sem imagens) ou documento (por exemplo, PDF).
- **Acesso:** **públicas**, lidas por todos os utilizadores com sessão; **restritas**, apenas aos utilizadores do próprio departamento; as políticas de cada departamento são definidas pela administração quando cria o departamento.
- **Página inicial:** mostra as políticas da empresa e uma apresentação do que ela faz.
- **Atualizações:** quando uma política é atualizada, todos os utilizadores são notificados; não há confirmação de leitura.

### Pedidos de suporte (tickets)

O utilizador preenche o formulário, escolhe a quem se destina o pedido, descreve o problema e acompanha o estado do pedido, em conversa com quem o trata.

- **Número:** gerado automaticamente no formato `nome_apelido_departamento_AAAAMMDD_HHMM`, com o departamento em minúsculas, sem acentos nem espaços (por exemplo, `joao_silva_informatica_20261129_1430`).
- **Destinatário:** o utilizador escolhe um departamento ou um ou mais utilizadores específicos. Se escolher um departamento, o ticket fica atribuído a todos os utilizadores desse departamento e qualquer um o pode tratar, e todos os do departamento veem todos os tickets desse departamento. Se escolher utilizadores específicos, só esses (e quem o criou) o veem e tratam. Qualquer departamento pode receber tickets. Quando o pedido é para um departamento, todos os seus utilizadores recebem a notificação e qualquer um pode **assumir o ticket** (botão "Assumir ticket"), passando a ser o responsável; se o pedido for dirigido a uma pessoa, só ela o recebe.
- **Assunto:** livre.
- **Data limite:** opcional. Se for definida na criação, o ticket é classificado como **urgente**. Serve para auditoria (saber se o pedido foi resolvido a tempo) e não impede que o ticket seja fechado depois do prazo; nesse caso fica registado como fechado fora do prazo.
- **Estados:**
  - **Aberto:** o ticket foi criado e aguarda tratamento.
  - **Pendente:** quem recebe o ticket indica o que falta para finalizar o pedido. O utilizador que o criou é notificado de que falta algo ou alguém para o pedido avançar. Volta a **Aberto** quando o que faltava é resolvido.
  - **Fechado:** o pedido foi concluído. Quem está a tratar o ticket é quem o fecha. Um ticket fechado não se reabre: cria-se um novo.
- **Transferência:** quem recebeu o ticket pode transferi-lo, com a opção **Transferir ticket**, para outro utilizador, dentro ou fora do departamento.
- **Acompanhamento:** o gestor e o administrador veem apenas o estado dos tickets, por questões de privacidade (nunca a conversa), e não interferem na resolução; quem trata o pedido são os destinatários. Os tickets dirigidos a eles, como as recuperações de palavra-passe, tratam-nos normalmente.
- **Anexos:** apenas imagens (png, jpg), até 5 MB, só para visualização.
- **Equipamento:** o formulário tem a opção **"O meu equipamento"**, que mostra só os equipamentos associados ao utilizador que faz o pedido (e não todos os da empresa). O utilizador assinala aquele ou aqueles a que o pedido diz respeito, e o ticket fica associado a eles.
- **Notificações:** sempre que um ticket é atualizado, o utilizador é avisado no seu perfil.

### Parque informático

- **O que é:** registo simples dos equipamentos, como num GLPI reduzido. Cada equipamento tem tipo, marca, modelo, nº de série, IP fixo, departamento, localização, data de colocação, fornecedor, garantia, estado e uma ligação (link) para a fatura de compra, e mostra os tickets associados.
- **Estados:** ativo, em reparação, em armazém e abatido.
- **Tipos de equipamento:** definidos pelo gestor; cada tipo é **de uma pessoa** (computador, smartphone, tablet: um só utilizador) ou **de um departamento** (impressora, telefone fixo, projetor, switch, etc.: vários utilizadores, escolhidos um a um pelo gestor).
- **Associações:** um utilizador pode ter vários equipamentos; só o gestor associa utilizadores a equipamentos.
- **Visão:** gestor e administrador veem todos; cada utilizador só os seus. O parque dá também acesso à plataforma: só os dispositivos registados entram.

### Memorandos

- **Funcionamento:** são notas (reunião, entrevista, etc.) que funcionam como uma conversa. Cada um é **privado** (só o autor) ou **restrito** (apenas quem tem permissão: uma ou mais pessoas, ou um ou mais departamentos, escolhidos pelo autor).
- **Privacidade:** nem o administrador nem o gestor veem os memorandos de outras pessoas sem permissão do autor. A única exceção é a saída de um colaborador (ver [Saída de um colaborador](#saída-de-um-colaborador)).
- **Ramos:** o autor é o **principal**; cada participante trabalha no seu próprio **ramo** e só deixa sugestões. Todos os participantes veem os ramos uns dos outros, mas só o autor altera o conteúdo definitivo: incorpora o que quiser e fixa a **versão final**. Os ramos ficam guardados, como os *branches* do Git. A página verifica de poucos em poucos segundos se há novos ramos ou alterações desde que foi aberta.
- **Posição:** ficam numa **secção própria** na barra de navegação, com pesquisa própria (título ou texto). Não há chat em tempo real.

### Pesquisa

- **Caixa de pesquisa:** procura pelo **nome da subsecção** ou pelo **nome do documento** e mostra só o que o utilizador pode ver. Não procura dentro do texto dos ficheiros (para não travar).
- **Filtros:** os resultados podem ser filtrados por data ou departamento.
- **Memorandos:** têm a própria pesquisa, na secção de memorandos (título ou texto).

### Perfil do utilizador

- O utilizador tem nome completo, email empresarial, departamento, telefone (de preferência empresarial) e foto de perfil (até 2 MB, redimensionada automaticamente).
- Pode alterar a palavra-passe (regras em [Segurança](#8-segurança-e-privacidade)).
- As restantes alterações ao perfil ficam **pendentes até serem aprovadas**.
- O gestor pode redefinir a palavra-passe de qualquer utilizador, se for necessário.

### Saída de um colaborador

- **Desativar:** o administrador desativa a conta (pode ser reativada mais tarde).
- **Documentos e tickets:** o administrador arquiva-os para consulta (ou transfere os documentos para outro utilizador ou departamento).
- **Memorandos privados:** depois de a conta ser desativada, o administrador vê um botão com a lista dos memorandos dessa conta, que permite exportar tudo em formato de texto, incluindo os ramos e as sugestões, com quem escreveu o quê e a data e hora; só depois decide se os apaga ou não. Esta exportação fica registada na auditoria e consta da página de privacidade.
- **Eliminar definitivamente:** quando estiver tudo tratado em segurança, o administrador apaga o conteúdo de forma segura e a conta é **anonimizada** (os dados pessoais são removidos); os tickets e registos que se mantenham ficam com a indicação "utilizador removido".

### Personalização

- O gestor pode alterar o **nome, o logótipo (PNG ou SVG, até 5 MB), o ícone (PNG ou ICO) e as cores** do site, para dar o aspeto interno da empresa.
- A configuração fica numa área própria.

### Notificações

- As notificações ficam no perfil do utilizador (centro de notificações), com estado de lida ou não lida.
- Avisam quando um ticket é atualizado, quando um perfil é aprovado, quando uma política é atualizada e quando alguém partilha um documento ou memorando.
- O envio por email (SMTP) é opcional, está desligado por omissão (para evitar ruído) e não é necessário para o site funcionar.

### Auditoria

- **O que regista:** inícios de sessão (com IP e dispositivo), consulta e descarga de documentos restritos, criação, alteração e eliminação de documentos, transferências de tickets, aprovações de perfil, registos de equipamentos e exportações de memorandos.
- **Cada registo** indica quem fez, quando e sobre o quê. Fica guardado na base de dados e mantém-se durante 1 ano.
- **Relatórios:** em formato **dashboard** (HTML), que também se pode exportar em PDF, criados apenas quando o administrador quiser. Incluem os tickets por estado e fora do prazo, o tempo médio de resolução, os documentos por departamento e os acessos e alterações por utilizador.
- **Quem consulta:** o administrador audita os departamentos (com ou sem a participação de outros departamentos) e o gestor audita os administradores. Tudo é registado e auditado, exceto as ações do gestor.

---

## 7. Interface e usabilidade

### Interface

- **Modo claro e modo escuro.**
- A meta é funcionar em ecrãs de diferentes dimensões, incluindo smartphones e televisores, usando navegadores recentes. O suporte a navegadores antigos, como o Internet Explorer, está excluído.
- Datas no formato dd/mm/aaaa e hora de Lisboa.

### Heurísticas de Nielsen

| Heurística | Aplicação no BusiForm |
|---|---|
| Visibilidade do estado | Estados do ticket e notificações |
| Correspondência com o mundo real | Departamentos, pastas e arquivo; interface em português e inglês |
| Controlo e liberdade | Documentos substituídos ou apagados vão para o arquivo. Por definir: desfazer e cancelar |
| Consistência e padrões | Os mesmos quatro nomes de perfil em todo o produto |
| Prevenção de erros | Validação do tipo e do tamanho dos ficheiros. Por definir: confirmação antes de apagar |
| Reconhecimento em vez de recordação | Menu dropdown de subsecções; lista "O meu equipamento" |
| Flexibilidade e eficiência | Pesquisa com filtros. Por definir: atalhos |
| Design minimalista | Por definir nos wireframes |
| Recuperação de erros | Por definir: texto das mensagens de erro |
| Ajuda e documentação | Por definir: ajuda dentro da plataforma |

### Prototipagem

O desenho de ecrãs ainda está por fazer. O percurso previsto é: (1) mapear tarefas e requisitos para ecrãs; (2) desenhar wireframes; (3) rever navegação, permissões e mensagens de erro; (4) criar mockups responsivos; (5) ligar os ecrãs num protótipo clicável; (6) testar com os perfis relevantes e rever o desenho.

| Ecrã prioritário | Tarefa e requisitos | Critério de avaliação previsto |
|---|---|---|
| Login e acesso por equipamento | Entrar e recuperar acesso; RF02–RF03, RF14 | Conclusão sem ajuda e compreensão das mensagens de autenticação/equipamento |
| Documentos e políticas | Encontrar e consultar conteúdo autorizado; RF07–RF08, RF15 | Tempo de pesquisa e ausência de resultados não autorizados |
| Formulário e conversa de ticket | Criar, associar equipamento, responder e acompanhar; RF09–RF10, RF13 | Conclusão sem ajuda, clareza do estado e do responsável |
| Parque informático | Consultar equipamento e gerir associações; RF13–RF14 | Identificação correta do equipamento e compreensão do seu estado |
| Memorandos | Criar, partilhar e propor alterações; RF16 | Compreensão da diferença entre ramo e versão final e dos limites de acesso |
| Auditoria | Consultar indicadores e relatórios; RF11, RF17 | Encontrar a informação pedida sem revelar conteúdo fora do âmbito do perfil |

A avaliação usará RNF-US-01 a RNF-US-03 como hipóteses de aceitação, complementadas por tarefas específicas dos novos módulos. Resultados só serão apresentados depois da realização dos testes.

---

## 8. Segurança e privacidade

### Segurança

- **Palavras-passe em hash** (bcrypt), nunca guardadas em texto simples. Mínimo de 16 caracteres, com pelo menos uma letra maiúscula, uma minúscula, um número e um carácter especial.
- **Limite de tentativas de login** (*rate limiting*, por conta e por IP) e bloqueio da conta após 3 falhas (configurável), com aviso ao gestor.
- **Recuperação de palavra-passe:** o formulário público tem limite de pedidos e dá sempre a mesma resposta, para não revelar que contas existem.
- **Acesso por equipamento registado:** só os dispositivos registados no parque informático entram na plataforma (ver [Funcionalidades](#6-funcionalidades)). É uma camada adicional, e um IP pode ser falsificado dentro da rede, por isso não substitui o início de sessão.
- **Documentos protegidos:** os ficheiros ficam em armazenamento privado (`storage/app/private`) e só são entregues por um controlador, depois de verificar a classificação e as permissões. A pré-visualização não impede que alguém copie o conteúdo por outros meios.
- **Anexos de tickets:** tratados da mesma forma que os documentos (armazenamento privado, validação do tipo no servidor).
- **Logótipo SVG:** é limpo de scripts ao ser carregado e servido apenas como imagem.
- **Conteúdo privado e restrito:** o gestor não vê este conteúdo, porque não tem acesso a ficheiros ou pastas da empresa; não se pode autorizar a si próprio. Quem gere o servidor tem acesso técnico à base de dados e aos ficheiros, por isso esta é uma regra da aplicação e não uma proteção total. A cifragem do conteúdo restrito fica para uma versão futura.
- **Permissões por perfil:** cada ação é validada no servidor (*Policies*), e não apenas escondida no ecrã.
- **Sessão:** expira após 1 hora de inatividade; cookies seguros; HTTPS obrigatório em produção; proteção CSRF do Laravel ativa.
- **Produção:** `APP_DEBUG=false` e `APP_ENV=production`.
- **Instalador:** só arranca com a chave de instalação gerada no servidor (`storage/install.key`) e, depois de concluído, fica bloqueado por um ficheiro de bloqueio (`storage/installed`), e o endereço passa a devolver 404.

### Privacidade e proteção de dados (RGPD)

A plataforma guarda dados pessoais, por isso a empresa deve ser clara com os trabalhadores sobre o que se guarda e quem o vê, mesmo funcionando apenas nos seus servidores. O BusiForm inclui uma página de privacidade, visível a todos, que explica:

- **Que dados guarda:** nome, email empresarial, telefone, foto, departamento, equipamentos associados, endereços IP e os registos de ações.
- **Para que servem:** gerir contas e acessos, tratar pedidos de suporte e garantir a segurança e a conformidade com as políticas da empresa.
- **Quem os vê:** o administrador vê todo o conteúdo da empresa e a auditoria dos departamentos; o gestor não vê conteúdo da empresa e só vê a auditoria dos administradores; nenhum dos dois vê a conversa dos tickets, só o estado; os memorandos privados só o autor os vê, salvo a exportação feita pelo administrador quando a conta é desativada.
- **Durante quanto tempo:** os registos de ações são mantidos durante 1 ano; as contas desativadas mantêm-se até serem eliminadas.
- **Direitos dos utilizadores:** acesso, retificação (através do pedido de edição de perfil) e eliminação (a conta é anonimizada, mantendo-se os tickets e os registos sem dados pessoais).

> Esta secção descreve o comportamento da plataforma e não substitui a avaliação jurídica de cada empresa.

---

## 9. Instalação

O BusiForm instala-se como o WordPress: descarrega-se o ZIP, descompacta-se, e o assistente trata do resto. O ZIP de distribuição já traz as dependências (`vendor`) e os ficheiros do site compilados, por isso quem instala **não precisa** de Composer, Node nem npm.

### Requisitos para instalar

- PHP 8.3 ou superior, com as extensões `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, `xml`, `tokenizer`, `curl` e `gd` (ou `imagick`, para redimensionar as fotos de perfil)
- Limites do PHP ajustados aos ficheiros grandes: `upload_max_filesize` e `post_max_size` (e os tempos limite do servidor web), de acordo com o tamanho máximo configurado
- MySQL (o utilizador usado no assistente precisa de permissão para criar bases de dados, se esta ainda não existir)
- Servidor web (Apache ou Nginx) a apontar para a pasta `public/`, em Windows ou Linux
- Um navegador web recente (computador, tablet ou smartphone)
- Para as cópias de segurança automáticas, uma tarefa agendada do sistema (cron no Linux, Agendador de Tarefas no Windows) que execute `php artisan schedule:run` todos os minutos
- IP fixo por dispositivo (reserva no DHCP, ou atribuído sempre igual pela VPN no acesso remoto) para os equipamentos registados

As pastas `storage` e `bootstrap/cache` têm de ter permissão de escrita.

### Passos

1. Descompactar o ZIP no diretório do servidor web.
2. Abrir o endereço do site no navegador. Na primeira vez abre o **assistente de instalação**, que pede a chave de instalação (ficheiro `storage/install.key`, lido no servidor).

### Assistente de instalação (primeiro arranque)

1. **Ligação à base de dados:** indicar o servidor, a porta, o utilizador, a palavra-passe e o nome da base de dados MySQL. O assistente grava estes valores no `.env` e gera a chave da aplicação, por isso o ficheiro tem de ter permissão de escrita durante a instalação.
2. **Base de dados já preenchida:** se já tiver as tabelas do BusiForm, o assistente liga-se a ela, não apaga nada e o site fica pronto a usar.
3. **Base de dados nova ou vazia:** o assistente cria a base de dados (se não existir) com a estrutura e os dados predefinidos (incluindo o departamento da Administração) e pede a **conta do gestor**, que fica como gestor da plataforma.
4. Concluído o assistente, o endereço de instalação deixa de estar disponível. Deve aparecer a página de login; entre com a conta do gestor.

> **Nota:** como o assistente corre antes de a base de dados existir, o `.env.example` deve trazer `SESSION_DRIVER=file` e `CACHE_STORE=file`. Só depois da instalação se pode mudar para `database`.

### Instalação para desenvolvimento

Para quem desenvolve o projeto (a partir do repositório) são necessários também Composer, Node.js e npm:

```bash
composer install
npm install
npm run build
cp .env.example .env      # no CMD do Windows: copy .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
```

Depois abrir `http://localhost:8000`, onde aparece o assistente de instalação. Para testar, o projeto inclui uma base de dados com dados de demonstração.

No Windows pode usar o **Laragon**, que traz Apache, MySQL e PHP (confirmar que a versão do PHP é 8.3 ou superior). O projeto fica na pasta `www` do Laragon.

### Produção

`php artisan serve` serve apenas para desenvolvimento. Em produção use Apache ou Nginx a apontar para a pasta `public/`, com HTTPS, e:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Repor uma palavra-passe (gestor ou administração)

No servidor, com acesso à pasta do projeto:

```bash
php artisan busiform:repor-palavra-passe
```

O comando pede o email da conta (do gestor ou de um administrador que tenha perdido o acesso) e a nova palavra-passe. *(Comando a implementar, ver [plano](#11-plano-de-desenvolvimento).)*

### Cópias de segurança

O gestor define as cópias de segurança na configuração do site: **automáticas** (por exemplo, 1 por semana, 1 por mês e 1 de 6 em 6 meses) ou **manuais**. Devem ser testadas de vez em quando e cobrir tudo (documentos, tickets, etc.), incluindo os departamentos arquivados:

- da base de dados MySQL (`mysqldump`), que guarda os tickets, os memorandos, os registos de ações e o resto dos dados;
- da pasta `storage/app/private` (documentos, anexos e arquivo) e do ficheiro `.env`.

### Atualizações

Cada nova versão é entregue como um ZIP. Para atualizar, faz-se uma cópia de segurança, copia-se o novo ZIP por cima da instalação, mantendo o ficheiro `.env` e a pasta `storage`, e o gestor abre a **página de atualização**, que aplica as alterações à base de dados (migrações) sem perder dados. Se a estrutura mudar por completo entre versões, a transferência dos dados é feita manualmente.

---

## 10. Organização do código

Esta secção descreve a estrutura atual e a direção prevista. Os modelos e relações abaixo formam a base do domínio; os controladores continuam a ser pontos de entrada em desenvolvimento e ainda precisam de validação, autorização e respostas de interface. A migração inicial cria o esquema de base de dados completo para os módulos planeados.

### Modelos e relações principais

Usar nomes de classe no singular e em português. Adotar `Subsecao` como nome único (em vez de misturar `Seccao` e `Subseccao`) e mapear explicitamente nomes de tabelas quando a convenção plural do Laravel não produzir o nome pretendido.

| Área | Modelos | Relações e responsabilidade |
|---|---|---|
| Identidade | `Utilizador`, `PedidoPerfil` | Utilizador pertence a `Departamento` (exceto Gestor); pedidos de alteração guardam valores propostos, autor, estado, aprovador e datas. |
| Organização | `Departamento`, `Subsecao` | Departamento tem utilizadores e secções; `Subsecao` pertence a departamento e pode ter uma secção-pai (`parent_id`). |
| Conteúdo | `Documento`, `Autorizacao`, `Politica` | Documento pertence a uma secção e tem autor, classificação, metadados e referência de armazenamento; autorizações associam utilizadores ou departamentos ao recurso; política tem âmbito e estado próprios. |
| Suporte | `Ticket`, `TicketMensagem`, `Anexo` | Ticket tem autor, destinatário, estado e, opcionalmente, equipamento; mensagens pertencem ao ticket e anexos pertencem à mensagem ou ao ticket. |
| Equipamentos | `TipoEquipamento`, `Equipamento`, `Dispositivo` | Tipo define equipamento individual ou partilhado; equipamento pode ter vários utilizadores e tickets; dispositivo representa uma origem/IP registado ou pendente de validação. |
| Colaboração | `Memorando`, `ParticipanteMemorando`, `RamoMemorando` | Memorando tem autor e participantes; cada participante pode ter um ramo de sugestões. A versão final continua sob controlo do autor. |
| Operação | `Notificacao`, `RegistoAuditoria`, `Configuracao`, `CopiaSeguranca` | Notificação pertence a utilizador; auditoria regista ator, ação, alvo e contexto; configuração guarda opções do site; cópia guarda metadados e resultado da operação. |

Relações muitos-para-muitos devem usar tabelas pivot explícitas quando guardarem atributos ou histórico: por exemplo, `equipamento_utilizador` para associação e datas, e `autorizacoes` para o âmbito e o alvo autorizado. Evitar guardar listas de IDs em texto/JSON quando forem necessárias consultas, integridade referencial ou revogação individual.

### Controladores e responsabilidades

| Controlador | Responsabilidade |
|---|---|
| `InstalacaoController`, `AtualizacaoController` | Assistente inicial e atualização; validar a chave, estado da instalação e pré-condições. |
| `AuthController` | Login, logout e fluxo de autenticação; recuperação e reposição devem ter fluxos separados e limitados. |
| `UtilizadorController`, `PedidoPerfilController` | Gestão de contas e pedidos de alteração/aprovação de perfil. |
| `DepartamentoController`, `SubsecaoController` | Organização, hierarquia e associação de utilizadores. |
| `DocumentoController`, `AutorizacaoController`, `PoliticaController` | Publicação, consulta protegida, classificação, permissões e arquivo. |
| `TicketController`, `TicketMensagemController`, `AnexoController` | Ciclo do ticket, conversa e anexos; verificar autorização em cada operação. |
| `TipoEquipamentoController`, `EquipamentoController`, `DispositivoController` | Tipos, inventário, associações e validação do dispositivo de origem. |
| `MemorandoController`, `RamoMemorandoController` | Partilha, participantes, sugestões e fixação da versão final pelo autor. |
| `NotificacaoController`, `PesquisaController` | Caixa de notificações e pesquisa limitada aos resultados autorizados. |
| `AuditoriaController`, `ConfiguracaoController`, `CopiaSegurancaController` | Relatórios, personalização e gestão de cópias. |

Os controladores devem coordenar pedidos HTTP, não concentrar regras de negócio extensas. Validar entradas com *Form Requests*, autorizar operações com *Policies* e extrair operações com vários passos para serviços de aplicação quando isso simplificar transações e tratamento de falhas. A pesquisa, os downloads/pré-visualizações e os relatórios também têm de aplicar autorização no servidor.

### Migrações e integridade dos dados

Criar migrações pequenas e reversíveis, ordenadas pelas dependências das chaves estrangeiras. A sequência sugerida é:

1. **Identidade e organização:** departamentos; utilizadores; pedidos de perfil.
2. **Estrutura e conteúdo:** subseções; documentos; autorizações; políticas.
3. **Equipamentos:** tipos de equipamento; equipamentos; tabela pivot de utilizadores/equipamentos; dispositivos.
4. **Suporte:** tickets; mensagens; anexos.
5. **Colaboração:** memorandos; participantes; ramos.
6. **Operação:** notificações; registos de auditoria; configurações; cópias de segurança.

As chaves estrangeiras devem declarar a ação de remoção adequada ao histórico: usar `restrict`/`nullOnDelete` quando a eliminação do alvo não deve apagar registos de auditoria ou tickets; usar cascata apenas para dados dependentes sem valor histórico. Criar índices para email e nome de utilizador, estados, datas de criação, departamento, relações de autorização e campos usados na pesquisa. Restrições únicas devem refletir o âmbito real, como IP/dispositivo ou identificadores de equipamento.

Não guardar ficheiros na base de dados: guardar caminho/chave privada, nome original, MIME validado, tamanho, hash, estado de análise e autor. Acesso ao ficheiro passa sempre por autorização antes da entrega. Para dados sensíveis, limitar o que entra em logs e auditoria.

### Convenções

- Perfis e estados devem ter valores estáveis e validados pela aplicação. Preferir *PHP backed enums*; se a compatibilidade ou evolução do esquema tornar enums SQL rígidos, usar `string` com validação e índices. Definir estados para tickets, documentos, equipamentos, pedidos de perfil e dispositivos.
- Aplicar `SoftDeletes` apenas a entidades que possam ser desativadas/restauradas; não usar soft delete como substituto de uma política de retenção ou anonimização.
- Guardar datas em UTC e apresentar no fuso configurado da empresa (Lisboa por omissão).
- Registos de auditoria são append-only e incluem ator, ação, alvo, data, IP/dispositivo quando aplicável e metadados mínimos; nunca incluir palavras-passe, tokens ou conteúdo integral de documentos/memorandos.
- Usar transações para operações compostas, como publicar/substituir documento, transferir ticket e desativar utilizador.
- Os ficheiros ficam em armazenamento privado; os textos da interface ficam nos ficheiros de tradução. Interface em Blade com Tailwind e Alpine; testes com Pest.

---

## 11. Plano de desenvolvimento

O desenvolvimento faz-se por fases e o produto é entregue num ZIP. O registo das ações (quem fez o quê) começa nas primeiras fases; os relatórios em dashboard chegam na fase de auditoria.

| Fase | Objetivo | Entregas |
|---|---|---|
| **1. Base** | Projeto a arrancar e a instalar | Projeto Laravel, ligação MySQL, migrações, assistente de instalação com chave de instalação (BD nova ou já preenchida), conta do gestor, bloqueio do instalador |
| **2. Contas e acesso** | Entrar e gerir pessoas | Login/logout, perfis, gestão de contas (gestor e administrador), palavra-passe temporária, edição de perfil com aprovação, limite de tentativas e bloqueio, comando de reposição da palavra-passe do gestor, registo de ações (início) |
| **3. Organização** | Estrutura da empresa | Departamentos, subsecções em vários níveis e menu *dropdown* na barra de navegação, associação de utilizadores a departamentos |
| **4. Documentos e pesquisa** | Núcleo do produto | Upload com validação, classificação, arquivo, entrega por controlador, autorizações para restritos, regras de acesso por perfil ao conteúdo privado e restrito, pesquisa por nome de subsecção e de documento, *Policies* |
| **5. Suporte e notificações** | Tratar pedidos | Formulário, conversa, destinatários, estados (aberto, pendente, fechado), data limite e urgência, anexos de imagem, assumir e transferir tickets, recuperação de palavra-passe por ticket, centro de notificações |
| **6. Personalização e entrega** | Fechar o núcleo | Nome, logótipo, ícone e cores, modo claro e escuro, página de privacidade, cópias de segurança (automáticas e manuais), dados de demonstração, testes das *Policies* e dos fluxos principais, página de atualização, criação do ZIP com dependências e ficheiros compilados, guia de produção e de cópias de segurança |
| **7. Parque informático** | Equipamentos | CRUD de equipamentos (marca, modelo, nº de série, IP fixo, estado), tipos definidos pelo gestor (de pessoa ou de departamento), associação de utilizadores, ligação dos tickets aos equipamentos ("O meu equipamento") |
| **8. Acesso por equipamento** | Controlo de dispositivos | Verificação do IP fixo no login (com proxies de confiança), pedidos do próprio servidor sempre aceites, aviso ao gestor e associação do equipamento a um utilizador |
| **9. Políticas da empresa** | Transparência | Secção própria, texto ou documento, públicas e restritas por departamento, página inicial, notificação de atualização |
| **10. Memorandos** | Colaboração | Memorandos privados e restritos (primeiro simples, depois com ramos e versão final), pesquisa própria, notificações de partilha |
| **11. Auditoria** | Rastreabilidade | Relatórios em dashboard (HTML e PDF) criados quando o administrador quiser, com base nos registos guardados na base de dados |
| **12. Testes e entrega** | Fechar o projeto | Testes dos novos fluxos, revisão de segurança e de privacidade, ZIP de distribuição |

Os testes das *Policies* devem começar logo na fase 4 e não ficar só para o fim. As notificações de perfil aprovado (fase 2) só passam a aparecer no centro de notificações quando este estiver pronto (fase 5).

---

### Para mais tarde

- Cifragem do conteúdo restrito (aumenta a proteção, mas complica as cópias de segurança e a recuperação).
- Tradução para outros idiomas.
- Licença do código.
