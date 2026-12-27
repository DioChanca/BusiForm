# Método, rastreabilidade e avaliação da interface

**Estado:** especificação teórica, anterior ao site. Os wireframes mostram o desenho inicial e podem diferir do que foi feito; o que já funciona está em [Estado dos requisitos](estado-dos-requisitos.md). Ainda não foram feitos testes com utilizadores.

## 1. Finalidade e método

Este documento reúne o raciocínio que liga o contexto de utilização aos requisitos, fluxos, modelos conceptuais e ecrãs planeados para o BusiForm. A abordagem proposta é centrada nas pessoas: compreender utilizadores, tarefas e ambiente; traduzir as necessidades em requisitos; desenhar alternativas; avaliá-las com os utilizadores; rever o desenho. Esta sequência é iterativa, pelo que a avaliação pode levar a alterar requisitos, fluxos e ecrãs.

A análise disponível é documental. Foram organizados os perfis, tarefas, contextos e requisitos descritos nos documentos do projeto. Ainda não foram recolhidos dados por entrevista, observação ou teste com utilizadores; por isso, as caracterizações abaixo são hipóteses de projeto, não resultados de investigação de campo.

## 2. Utilizadores, tarefas e contexto

| Grupo | Objetivos e tarefas | Contexto conhecido | Informação ainda por validar |
|---|---|---|---|
| Gestor | Instalar e manter a plataforma; criar contas de Administrador; gerir equipamentos, personalização e cópias | Perfil técnico externo; acede por intranet ou VPN conforme a configuração da empresa | Frequência de uso, dispositivos de trabalho e tarefas técnicas delegadas |
| Administrador | Organizar departamentos e utilizadores; publicar políticas; acompanhar auditoria | Utilização de gestão empresarial | Volume de contas e frequência de gestão; se há mais de um Administrador disponível para aprovações |
| Chefe de departamento | Gerir subsecções, documentos, políticas e tickets do seu departamento | Responsável do departamento | Experiência digital e volume de documentos |
| Departamento | Publicar documentos, atualizar textos e tratar tickets do seu departamento | Trabalho departamental | Divisão de tarefas com o chefe |
| Consultor | Encontrar informação autorizada; consultar políticas; enviar e acompanhar tickets | Trabalho diário, em computador ou dispositivo móvel | Literacia digital, tecnologias de apoio, idioma preferido e situações de rede fraca |

**Ambiente previsto:** aplicação web interna, acesso externo por VPN, navegadores recentes, ecrãs desde smartphone a TV, interface em português (inglês por fazer). O projeto prevê centenas de contas. Os tempos de página já foram medidos; falta medir o uso simultâneo.

**Implicação de desenho:** tarefas frequentes devem exigir poucos passos; estado, responsável e resultado devem ficar visíveis; resultados e ações devem respeitar a autorização do utilizador. Os requisitos de dispositivo, VPN e rede não substituem a autenticação da conta.

## 3. Modelo de usabilidade e princípios de desenho

A usabilidade é avaliada para utilizadores, objetivos e contextos definidos, observando **eficácia** (conseguir concluir corretamente), **eficiência** (recursos/tempo usados) e **satisfação** (perceção do utilizador). Por isso, “é intuitivo” não é critério suficiente: cada tarefa precisa de resultado esperado e forma de observação.

A abordagem centrada nas pessoas proposta pela ISO 9241-210 orienta o ciclo de desenho. As heurísticas de Nielsen servem como revisão qualitativa dos protótipos, não como substituto de avaliação com utilizadores.

| Princípio | Aplicação prevista | Evidência no protótipo |
|---|---|---|
| Visibilidade do estado | Mostrar estado, destinatário e próximo passo do ticket; confirmar gravações e decisões | Estados e mensagens observáveis, sem depender de cor apenas |
| Correspondência com o mundo da empresa | Usar termos estáveis: departamento, subsecção, documento e ticket | Rótulos consistentes com o glossário e requisitos |
| Controlo e prevenção de erros | Pedir confirmação em ações destrutivas; permitir corrigir formulários antes de gravar | Erros junto ao campo e resumo legível do que será alterado |
| Consistência | Manter navegação, nomes de ações e estados equivalentes entre perfis | Componentes e vocabulário comuns nos ecrãs |
| Reconhecimento | Mostrar filtros, permissões e opções relevantes no contexto | Utilizador não precisa memorizar códigos ou regras ocultas |
| Recuperação de erros | Explicar o problema e a forma de continuar | Mensagens sem códigos técnicos e com ação possível |
| Ajuda | Fornecer orientação curta onde a tarefa é especializada | Ajuda contextual em instalação, documentos e tickets |

**Acessibilidade:** WCAG 2.2 nível AA é agora requisito do projeto (RNF20). A conformidade ainda não foi avaliada; os wireframes devem considerar teclado, foco visível, estrutura semântica, contraste, alternativas textuais e instruções de formulário.

A representação geral e os cinco modelos por grupo, com a respetiva avaliação, estão detalhados em [Modelo conceptual do BusiForm](modelo-conceptual.md).

## 4. Grupos de requisitos

| Grupo | Requisitos | Tarefas principais |
|---|---|---|
| Identidade e perfil | RF01–RF04 | Gerir conta, autenticar, recuperar acesso e pedir alteração de perfil |
| Organização | RF05–RF06 | Gerir departamentos, utilizadores e hierarquia de subsecções |
| Documentos e pesquisa | RF07–RF08 | Publicar, classificar, consultar, arquivar e encontrar conteúdo autorizado |
| Suporte e comunicação | RF09–RF10 | Abrir, tratar e acompanhar tickets; receber notificações |
| Operação | RF11–RF12 | Registar atividade, personalizar o site e gerir cópias |
| Equipamentos | RF13–RF14 | Gerir equipamento, associar utilizadores e verificar origem do acesso |
| Políticas | RF15 | Publicar e consultar políticas segundo o seu âmbito |
| Memorandos | RF16 | Partilhar memorando, propor alterações e fixar versão final |
| Relatórios | RF17 | Consultar e gerar relatórios de auditoria dentro do âmbito do perfil |

### Rastreabilidade requisito–fluxo–ecrã

| Requisitos | Fluxo/esquema | Ecrãs a desenhar |
|---|---|---|
| RF01–RF03 | 01–02 | Login; gestão de contas; recuperação de acesso |
| RF04 | 08 | Perfil; pedido pendente; revisão/aprovação |
| RF05–RF06 | 11 | Departamentos; estrutura de subsecções |
| RF07–RF08 | 03, 05 | Lista e pesquisa; filtros; pré-visualização e arquivo |
| RF09–RF10 | 04, 09 | Criar ticket; conversa/estado; notificações |
| RF11–RF12 | 09–10 | Registos/relatórios; configuração e cópias |
| RF13–RF14 | 12 | Inventário; associação; aviso de equipamento não autorizado |
| RF15 | 13 | Lista, publicação e consulta de políticas |
| RF16 | 14 | Memorando; participantes; ramo; versão final |
| RF17 | 15 | Dashboard e pedido de relatório |

## 5. Estrutura teórica dos ecrãs

Os ecrãs abaixo são especificações de conteúdo e hierarquia, ainda não mockups visuais. Devem ser desenhados depois de confirmadas as decisões abertas na secção 8.

### Estrutura comum

```text
┌─────────────────────────────────────────────────────────────┐
│ Logótipo | Pesquisa | Notificações | Perfil | Sair          │
├───────────────┬─────────────────────────────────────────────┤
│ Navegação     │ Título + contexto/breadcrumb                 │
│ permitida ao  │ Conteúdo principal e ações autorizadas        │
│ perfil        │ Estado, validação, ajuda e confirmação        │
└───────────────┴─────────────────────────────────────────────┘
```

Em ecrãs estreitos, a navegação lateral passa a menu recolhível; formulários ficam numa coluna, ações principais permanecem visíveis e tabelas oferecem alternativa adequada a toque. Isto é uma regra de desenho a validar em protótipo.

| Ecrã | Conteúdo e ações | Perfis | Estados/erros que precisam de desenho |
|---|---|---|---|
| Acesso | Identificador, palavra-passe, CAPTCHA/2FA conforme o passo, recuperação | Todos | Campo inválido, conta bloqueada, passo 2FA, dispositivo recusado |
| Início | Atalhos permitidos, notificações recentes, tickets e conteúdo relevante | Todos | Sem dados, atividade recente, acesso recusado |
| Pesquisa/documentos | Consulta, filtros, resultados autorizados, classificação e pré-visualização | Todos, conforme a classificação | Sem resultados, sem acesso, carregamento, ficheiro em quarentena/arquivo |
| Gestão de contas | Lista, criar/editar/desativar conta e departamento/perfil | Gestor ou Administrador, conforme o alvo | Duplicado, validação, convite/senha temporária, confirmação de desativação |
| Perfil | Dados atuais, formulário de proposta e estado do pedido | Todos | Pendente, aprovado, rejeitado, motivo e correção |
| Departamentos/subsecções | Árvore hierárquica, criação/edição e associação de utilizadores | Administrador; Chefe no próprio departamento | Hierarquia inválida, nome repetido, sem permissão |
| Tickets | Destinatário, assunto, descrição; detalhe com conversa, responsável, estado e ações | Todos segundo o destinatário | Erro no envio, pendente, fechado, sem permissão, novo ticket após fecho |
| Parque informático | Inventário, tipo, estado, associação e detalhe | Gestor | Equipamento inativo, associação incompatível, dispositivo desconhecido |
| Políticas | Lista por âmbito, conteúdo e data de atualização | Administrador e Chefe; leitores autorizados | Sem políticas, fora do âmbito, atualização publicada |
| Memorandos | Conteúdo final, lista de participantes, ramo pessoal e ação do autor | Participantes autorizados | Sem permissão, ramo atualizado, decisão/fixação pelo autor |
| Auditoria | Filtros permitidos, indicadores, intervalo e geração de relatório | Gestor ou Administrador dentro do respetivo âmbito | Sem resultados, filtro inválido, relatório a gerar/concluído |
| Configuração/backup | Identidade visual; execução e estado de cópia | Gestor | Ficheiro inválido, sucesso, falha e recuperação do processo |

### Wireframes de baixa fidelidade

Os esquemas seguintes descrevem a hierarquia e a posição relativa dos elementos. Não definem cor, tipografia ou identidade visual final.

**Acesso**

```text
┌─────────────────────────────────────┐
│              BusiForm               │
│          Iniciar sessão             │
│ Email ou nome de utilizador         │
│ [_________________________________] │
│ Palavra-passe                       │
│ [_________________________________] │
│ [ CAPTCHA ]       [ Recuperação ]   │
│ [     Continuar / autenticar      ] │
│ Mensagem de erro / estado 2FA       │
└─────────────────────────────────────┘
```

**Pesquisa e consulta de documentos**

```text
┌──────────────────────────────────────────────────────────┐
│ Logótipo     Pesquisa global      Notificações   Perfil   │
├───────────────┬──────────────────────────────────────────┤
│ Navegação     │ Documentos / nome da secção               │
│ por áreas     │ [Pesquisar________________] [Pesquisar]    │
│ autorizadas   │ Filtros: departamento | tipo | data        │
│               ├──────────────────────────────────────────┤
│               │ Resultados autorizados | classificação    │
│               │ Título, secção, data e descrição           │
│               │ [Abrir pré-visualização] [Partilhar referência]│
└───────────────┴──────────────────────────────────────────┘
```

**Ticket e conversa**

```text
┌──────────────────────────────────────────────────────────┐
│ Pedidos > #número       Estado: Aberto     Responsável    │
├──────────────────────────────────────────────────────────┤
│ Assunto | destino | urgência | equipamento opcional       │
│ Descrição inicial                                         │
├──────────────────────────────────────────────────────────┤
│ Mensagens em ordem cronológica                            │
│ Autor · data · conteúdo                                   │
│ [Escrever resposta____________________________________]   │
│ [Anexar imagem]                       [Enviar resposta]   │
│ Ações disponíveis conforme perfil: assumir/transferir/fechar│
└──────────────────────────────────────────────────────────┘
```

**Pedido de perfil e revisão**

```text
┌──────────────────────────────────────────────────────────┐
│ Perfil                                                    │
├──────────────────────────┬───────────────────────────────┤
│ Dados atuais             │ Proposta de alteração          │
│ Nome, contacto, foto     │ Campos editáveis + motivo      │
│ Estado do último pedido  │ [Submeter para aprovação]      │
├──────────────────────────┴───────────────────────────────┤
│ Área do Administrador: valores propostos | motivo |       │
│ [Aprovar] [Rejeitar com motivo]                            │
└──────────────────────────────────────────────────────────┘
```

Estes wireframes são uma proposta de organização. A avaliação pode alterar componentes e ordem sem alterar as regras de permissão.
**Página inicial**

```text
┌──────────────────────────────────────────────────────────┐
│ BusiForm          Pesquisa       Notificações     Perfil  │
├───────────────┬──────────────────────────────────────────┤
│ Navegação por │ Olá, [nome]                                │
│ perfil        │ [Abrir ticket] [Pesquisar documento]        │
│               ├────────────────────┬─────────────────────┤
│               │ Tickets recentes   │ Notificações novas │
│               ├────────────────────┴─────────────────────┤
│               │ Conteúdo/políticas relevantes             │
└───────────────┴──────────────────────────────────────────┘
```

**Departamentos e subsecções**

```text
┌──────────────────────────────────────────────────────────┐
│ Administração > Estrutura               [Novo departamento]│
├──────────────────────┬───────────────────────────────────┤
│ Árvore de            │ Detalhe selecionado                │
│ departamentos        │ Nome | estado | utilizadores       │
│  └ Subsecções        │ [Editar] [Arquivar]                 │
│     └ Filhas         │ [Adicionar subsecção filha]         │
└──────────────────────┴───────────────────────────────────┘
```

**Parque informático**

```text
┌──────────────────────────────────────────────────────────┐
│ Parque informático                     [Registar equipamento]│
├──────────────────────────────────────────────────────────┤
│ Filtros: departamento | tipo | estado | utilizador        │
│ Nº série | tipo | marca/modelo | utilizador | estado       │
│ [Abrir equipamento] [Associar] [Registo de dispositivo]    │
└──────────────────────────────────────────────────────────┘
```

**Políticas**

```text
┌──────────────────────────────────────────────────────────┐
│ Políticas                          [Nova política]         │
├──────────────────────────┬───────────────────────────────┤
│ Lista / âmbito           │ Política selecionada           │
│ Públicas                 │ Título | âmbito | atualização  │
│ Do departamento          │ Conteúdo                       │
│ Restringidas             │ [Publicar/Atualizar]            │
└──────────────────────────┴───────────────────────────────┘
```

**Memorando**

```text
┌──────────────────────────────────────────────────────────┐
│ Memorando | título | acesso | autor                       │
├───────────────────────────────┬──────────────────────────┤
│ Versão final                  │ Participantes e ramos     │
│ Conteúdo do autor             │ Ramo de [utilizador]      │
│                               │ [Guardar sugestão]        │
│ [Só autor: fixar versão final]│                           │
└───────────────────────────────┴──────────────────────────┘
```

**Auditoria e relatórios**

```text
┌──────────────────────────────────────────────────────────┐
│ Auditoria                           [Gerar relatório]      │
├──────────────────────────────────────────────────────────┤
│ Período | departamento/administrador | ação | estado       │
│ Indicadores permitidos ao perfil                         │
│ Data | ator | ação | alvo | resultado                     │
│ [Ver detalhe autorizado] [Exportar HTML/PDF]              │
└──────────────────────────────────────────────────────────┘
```

**Personalização e cópias**

```text
┌──────────────────────────────────────────────────────────┐
│ Configuração do site                                      │
├──────────────────────────┬───────────────────────────────┤
│ Nome | logótipo | ícone  │ Pré-visualização da identidade │
│ Cores                    │                               │
│ [Guardar]                │                               │
├──────────────────────────┴───────────────────────────────┤
│ Cópias: frequência | última execução | estado | [Executar]│
└──────────────────────────────────────────────────────────┘
```


### Inspeção heurística preliminar dos wireframes

Esta é uma revisão teórica dos wireframes, não uma avaliação com participantes.

| Ecrã | Princípios verificados | Risco a observar | Decisão de desenho proposta |
|---|---|---|---|
| Acesso | Visibilidade do estado; prevenção de erros; recuperação de erro | Utilizador não perceber em que passo está ou por que falhou | Indicar estado do CAPTCHA/2FA, erros junto aos campos e próximo passo |
| Documentos | Reconhecimento; consistência; prevenção de erros | Utilizador confundir resultado visível com autorização de abrir/transferir | Mostrar classificação e ação permitida; manter autorização no servidor |
| Ticket | Visibilidade do estado; correspondência com tarefas | Utilizador não saber quem responde nem o que fazer a seguir | Mostrar estado, destinatário, responsável e ação disponível |
| Perfil | Controlo e liberdade; visibilidade do estado | Utilizador pensar que a proposta já foi aplicada | Separar dados atuais de proposta e mostrar pendente/aprovada/rejeitada |
| Administração | Consistência; prevenção de erros | Operação fora do departamento ou eliminação acidental | Mostrar âmbito, validar hierarquia e confirmar ações destrutivas |

A revisão não confirma acessibilidade nem eficácia real. Esses pontos exigem inspeção detalhada dos mockups e, depois, tarefas com utilizadores.
## 6. Plano de avaliação

A avaliação é formativa: primeiro rever wireframes, depois testar um protótipo clicável com tarefas representativas e corrigir problemas. Não se devem apresentar resultados antes de realizar essas sessões.

### Tarefas propostas

1. Consultor encontra um documento autorizado e explica por que o pode consultar.
2. Consultor abre um ticket dirigido ao destino adequado e acompanha a resposta.
3. Utilizador pede uma alteração de perfil e identifica o seu estado.
4. Administrador aprova/rejeita uma alteração e organiza uma subsecção.
5. Chefe ou Departamento publica/consulta conteúdo do seu departamento sem aceder a outro.
6. Gestor personaliza a instalação, confirma estado de backup e identifica falha.
7. Administrador e Gestor encontram, cada um, o relatório que o respetivo âmbito permite.

### Medidas e critérios

| Medida | Como registar | Critério já proposto |
|---|---|---|
| Eficácia | tarefa concluída corretamente, sem ajuda; erros que impedem conclusão | 90% dos Consultores novos concluem a abertura de ticket |
| Eficiência | tempo por tarefa e número de passos/ajudas | documento autorizado encontrado em menos de 30 segundos |
| Satisfação | pergunta pós-tarefa/uso numa escala de 1 a 5 | média mínima proposta de 4/5 |
| Segurança percebida | verificar se a pessoa entende por que vê/não vê conteúdo e ações | registar respostas e confusões; sem limiar aprovado ainda |
| Responsividade | repetir tarefas em computador e smartphone | observar conteúdo cortado, ações difíceis e navegação; limiar por definir |

Antes das sessões, definir número de participantes e critérios de seleção. Incluir os cinco perfis sempre que houver participantes representativos; se não for possível, identificar os perfis não avaliados como limitação. Guardar tarefa, resultado, tempo, erro, ajuda pedida e comentário. Depois, classificar problemas por gravidade, corrigir os mais relevantes e repetir tarefas afetadas.

## 7. Critérios para dar a teoria por fechada

- Cada RF tem ator, ação e resultado verificável.
- Cada RNF tem cenário de medição, unidade e limiar, ou está explicitamente marcado como decisão pendente.
- Cada tarefa principal liga-se a um fluxo e a pelo menos um ecrã.
- Os modelos conceptuais e a matriz de permissões não se contradizem.
- As decisões pendentes da secção 8 foram resolvidas ou aceites como limitações explícitas do âmbito.
- Os protótipos cobrem estados normais, erros e falta de autorização.
- O plano de avaliação existe; resultados empíricos são acrescentados apenas depois dos testes.
- As fontes bibliográficas estão identificadas.

## 8. Decisões resolvidas e pontos ainda necessários

As decisões abaixo foram confirmadas como requisitos. Nem todas estão já no site: ver [Estado dos requisitos](estado-dos-requisitos.md).

| Decisão | Regra acordada |
|---|---|
| Âmbito académico | RF01–RF17 |
| Partilha de documentos | Partilhar referência/acesso interno autorizado; não enviar o ficheiro nem oferecer download ou impressão |
| Destino do ticket | Departamento, destinatários individuais ou ambos; pelo menos um destino é obrigatório |
| Acesso por equipamento | Dispositivo registado e IP esperado; acesso externo pela VPN; confiar apenas em proxies configurados |
| Criação de contas | Sem auto-registo público; Gestor/Administrador criam contas; CAPTCHA no fluxo de criação autorizado e no login |
| Alteração de perfil de Administrador | Aprovação por outro Administrador, sem autoaprovação |
| Disponibilidade | Pelo menos 99,5% ao mês durante o horário laboral definido pela empresa |
| Cópias e recuperação | Cópias diárias, RPO até 24 h, RTO até 8 h e teste trimestral de restauro |
| Acessibilidade | WCAG 2.2 nível AA (RNF20) |
| Browsers | Manter navegadores recentes e registar versões usadas em cada validação/atualização |

Pontos que ainda precisam de detalhe operacional ou evidência, não de uma decisão de âmbito:

| Ponto | Próximo passo teórico | Estado |
|---|---|---|
| Desempenho (RNF07/RNF14) | Medir tarefas representativas com 200 contas e 50 sessões simultâneas; carregamento inicial < 5 s e operações típicas < 2 s | Ambiente e resultados por documentar no teste |
| Teste de restauro | Registar resultado do teste trimestral e falhas encontradas | Frequência definida; operação ainda não testada |
| Arquivo e saída de utilizador | Aplicar desativação, arquivo dos documentos/tickets, tratamento/exportação autorizada dos memorandos e anonimização na eliminação definitiva | Regras base descritas; validação operacional pela empresa |
| Avaliação com pessoas | Definir participantes por perfil e realizar as tarefas do plano; não inventar resultados | Sessões ainda não realizadas |
| Conformidade WCAG | Rever protótipos com critérios AA e registar falhas | Requisito definido; conformidade ainda não verificada |

## 9. Referências

- ISO. **ISO 9241-11:2018 — Ergonomics of human-system interaction — Part 11: Usability: Definitions and concepts.** [Página do padrão ISO](https://www.iso.org/standard/63500.html).
- ISO. **ISO 9241-210:2019 — Human-centred design for interactive systems.** [Página do padrão ISO](https://www.iso.org/standard/9241-210).
- Nielsen, Jakob. **10 Usability Heuristics for User Interface Design.** Nielsen Norman Group, revisto em 2024. [Artigo](https://www.nngroup.com/articles/ten-usability-heuristics/).
- W3C. **Web Content Accessibility Guidelines (WCAG) 2.2.** [Recomendação W3C](https://www.w3.org/TR/WCAG22/).
