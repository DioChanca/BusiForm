# BusiForm

**Plataforma web interna para organizar documentos, políticas, pedidos de suporte e equipamentos de uma empresa.**

Os departamentos publicam informação, os colaboradores consultam os conteúdos autorizados e pedem ajuda à equipa responsável. Os tickets podem ser associados aos equipamentos registados no parque informático.

> **Estado:** em desenvolvimento, com os módulos principais a funcionar. O que está feito e o que falta está em [Estado dos requisitos](estado-dos-requisitos.md). Projeto de portfólio, construído com Laravel (PHP) e MySQL.

### Em resumo

- **Utilizadores:** Gestor, Administrador, Chefe de departamento, Departamento e Consultor.
- **Módulos:** documentos e políticas, tickets, equipamentos, memorandos, notificações e auditoria.
- **Instalação:** assistente no navegador; cada empresa tem a sua própria instalação. O pacote ZIP está por fazer.
- **Tecnologias:** Laravel, PHP 8.3 ou superior e MySQL.

## 1. O que é o BusiForm

O BusiForm centraliza quatro coisas:

- **Documentos classificados** (públicos, privados ou restritos), organizados por departamento e subsecção, e as **políticas da empresa**.
- **Pedidos de suporte (tickets)**, através de um formulário em que o colaborador descreve o problema e recebe resposta da equipa responsável.
- **Parque informático**, um registo simples dos equipamentos da empresa (na linha do GLPI, mas mais reduzido), ligado aos tickets e ao acesso à plataforma.
- **Memorandos**, notas (reuniões, entrevistas, etc.), privadas ou restritas a quem tem permissão, que funcionam como uma conversa: quem tem permissão deixa sugestões e o autor decide o conteúdo final.

Cada pessoa entra com a sua conta e só vê o que o seu perfil e departamento permitem.

### Público e contexto

O produto destina-se a empresas que alojam a sua própria instalação. O assistente de instalação já existe; o ZIP é uma meta do projeto (ver [Instalação](plano-tecnico.md)); não há várias empresas na mesma instalação. O uso previsto é pela intranet. O acesso externo é feito por VPN, com os dispositivos configurados e registados pela empresa.

A interface está em português; o inglês está previsto, mas por fazer. Os utilizadores têm níveis de familiaridade digital e necessidades de acessibilidade ainda por validar. A meta de capacidade é suportar centenas de contas; falta medir o uso simultâneo.

### Objetivos

- Aproximar os colaboradores, com uma comunicação mais eficiente e colaborativa.
- Garantir que todos têm acesso à informação de que precisam.
- Manter os documentos importantes atualizados, organizados e acessíveis, sem perda de informação.
- Dar à equipa de suporte uma visão clara dos pedidos e dos equipamentos a que dizem respeito.
- Ser transparente com os trabalhadores sobre os dados que guarda e sobre quem os pode ver (ver [Privacidade e segurança](requisitos-e-permissoes.md)).

### O que o BusiForm não faz

- **Controlo de versões de documentos:** o departamento coloca o documento certo e, se for preciso, substitui-o. O documento substituído ou apagado não se perde: vai para o arquivo do departamento, só para consulta.
- **Chat em tempo real:** não existe. A conversa faz-se por tickets e por memorandos partilhados.

### Glossário

| Termo | Significado |
|---|---|
| **Gestor** | Pessoa externa que prepara o site (a plataforma): instalação, contas de administrador, equipamentos e a parte técnica; não vê conteúdo privado nem restrito da empresa. |
| **Administrador** | Pessoa da administração da empresa: define a organização, publica as políticas da empresa e consulta a auditoria. |
| **Chefe de departamento** | Dirige um departamento: gere as subsecções, os documentos e as políticas desse departamento. Há um por departamento. |
| **Departamento** | Colaborador que publica documentos e altera o texto das subsecções do seu departamento. |
| **Consultor** | Colaborador que consulta conteúdos autorizados e envia pedidos de suporte. |
| **Subsecção** | Página dentro de um departamento, com texto, imagens e documentos. |
| **Ticket** | Pedido de suporte. |
| **Equipamento** | Item do parque informático. O gestor define os tipos e se cada um é **de uma pessoa** (computador, smartphone, tablet: um só utilizador) ou **de um departamento** (impressora, telefone fixo, projetor, switch de rede, etc.: várias pessoas ou todo o departamento). |
| **Reparação** | Registo de uma avaria, tratada na informática ou por uma empresa externa. |
| **Memorando** | Nota (reunião, entrevista, etc.), privada ou restrita a quem tem permissão, que os participantes comentam com sugestões; só o autor altera o conteúdo final. |
| **Ramo** | Cópia de trabalho de um memorando onde cada participante deixa as suas sugestões, sem alterar o do autor. |
| **Arquivo** | Pasta de cada departamento onde ficam os documentos substituídos ou apagados, só para consulta. |

O perfil "Editor", usado em versões anteriores e no desenho inicial, corresponde hoje a Chefe de departamento e Departamento.

### Gestor e administrador, em resumo

O gestor trata do site; o administrador trata da empresa. Cada um gere o que lhe é permitido:

- só o gestor (elemento externo) gere as contas de administrador e o parque informático, pode redefinir qualquer palavra-passe, personaliza o site, trata das cópias de segurança e audita os administradores;
- só o administrador cria e gere departamentos e as restantes contas, publica as políticas da empresa e audita os departamentos; também trata as recuperações de palavra-passe das contas que gere;
- o administrador vê todo o conteúdo da empresa, incluindo os documentos privados e restritos;
- o gestor é externo: instala e prepara a plataforma e dá suporte técnico, mas só vê documentos e subsecções públicos e não se pode autorizar a si próprio;
- **nenhum dos dois** vê os memorandos de outras pessoas sem ter sido convidado pelo autor.

---

## 2. Utilizadores e tarefas

A análise de utilizadores e tarefas vem antes do desenho: quem usa, o que precisa de fazer e em que contexto.

### Utilizadores e tarefas

| Perfil | Tarefas principais | Caracterização |
|---|---|---|
| Gestor | Instalar e preparar a plataforma, gerir contas de administrador, equipamentos e cópias de segurança | Perfil técnico externo; um só; sem acesso a ficheiros ou pastas da empresa |
| Administrador | Definir departamentos e utilizadores, auditar os departamentos, publicar as políticas da empresa | Administração da empresa |
| Chefe de departamento | Gerir subsecções, documentos, políticas e tickets do departamento | Responsável do departamento; um por departamento |
| Departamento | Publicar documentos, atualizar textos e tratar tickets | Colaborador de um departamento |
| Consultor | Consultar documentos autorizados; pedir suporte | Qualquer colaborador |

### Contexto de utilização

- Intranet da empresa; acesso de fora por VPN. O gestor pode limitar o acesso a equipamentos registados.
- Do smartphone à TV, em navegadores recentes.
- Pelo menos 200 contas registadas e 50 sessões simultâneas como meta de capacidade.

### Contextos e necessidades

O levantamento considera três contextos complementares:

| Contexto | Situação de utilização | Necessidade principal | Implicação para a interface |
|---|---|---|---|
| Trabalho diário | Colaborador consulta documentos, políticas, memorandos ou pede ajuda durante o trabalho | Encontrar informação autorizada e perceber o estado do pedido | Pesquisa simples, estados visíveis e tarefas diretas |
| Gestão departamental | Administrador, chefe ou departamento organiza conteúdos e pedidos | Gerir informação sem expor dados a perfis indevidos | Navegação por departamento, classificação clara e permissões no servidor |
| Acesso técnico | Gestor instala e mantém a plataforma; o acesso externo usa VPN e equipamentos registados | Preparar o serviço e controlar o acesso | Assistente de instalação, autenticação forte e regras de equipamento explícitas |

O levantamento combina perfis e tarefas, cenário de uso, intranet/VPN, dependência de equipamentos registados e proteção de documentos, memorandos e conversas. Os requisitos da secção 3 orientam o desenho. As metas RNF-US-01 a RNF-US-03 são hipóteses a validar, não resultados já medidos.

### Um exemplo do dia a dia

A Ana, do departamento de Recursos Humanos (perfil Departamento), publica uma circular como documento restrito, autorizando só os chefes. O João, colaborador de outro departamento (Consultor), tem um problema com o computador e abre um ticket; como o computador está registado no parque informático, escolhe-o em "O meu equipamento" e o ticket fica associado a ele. A equipa de Informática responde, e o João recebe a notificação no seu perfil.

### Esquemas

Os esquemas estão na pasta [`esquemas`](esquemas) e ilustram os fluxos descritos neste documento.

> As imagens do desenho inicial, de 16/12/2026, estão guardadas em [`esquemas/desenho-inicial`](esquemas/desenho-inicial/readme.md). Mostram a evolução do projeto e não correspondem ao site atual.

#### Rastreabilidade dos fluxos

| Esquema | Requisitos relacionados | O que o fluxo verifica |
|---|---|---|
| [01 — Perfis e acessos](esquemas/01_perfis_acesso.md) | RF01, RF05–RF09, RF13–RF17 | Limites de perfil para conteúdo, equipamento, memorando e tickets |
| [02 — Autenticação e contas](esquemas/02_autenticacao_contas.md) | RF01–RF03, RF14; RNF01–RNF03, RNF10 | Criação, autenticação, bloqueio, recuperação e sessão |
| [03 — Documentos](esquemas/03_documentos.md) | RF07–RF08; RNF03, RNF11 | Validação, classificação, autorização antes da pré-visualização e arquivo |
| [04 — Ciclo de tickets](esquemas/04_tickets_ciclo.md) | RF09–RF10, RF13; RNF03 | Criação e validação, destino combinado, equipamento opcional, tratamento, transferência e fecho |
| [05 — Pesquisa](esquemas/05_pesquisa.md) | RF08; RNF03, RNF15 | Filtros e aplicação das permissões antes de apresentar resultados |
| [08 — Edição e aprovação do perfil](esquemas/08_edicao_aprovacao_perfil.md) | RF04; RNF03 | Pedido, decisão do Administrador, aplicação ou rejeição e auditoria |
| [09 — Notificações e auditoria](esquemas/09_notificacoes_auditoria.md) | RF10–RF11; RNF03–RNF04 | Separação entre ação, registo de auditoria e notificação ao destinatário |
| [10 — Personalização e cópias de segurança](esquemas/10_personalizacao_copias_seguranca.md) | RF12; RNF03–RNF04, RNF12 | Alterações do site e execução manual/agendada de cópias |
| [11 — Departamentos e subsecções](esquemas/11_departamentos_subsecoes.md) | RF05–RF06; RNF03 | Gestão da estrutura conforme o perfil e âmbito departamental |
| [12 — Parque informático e acesso](esquemas/12_parque_acesso_equipamento.md) | RF13–RF14; RNF03 | Registo/associação de equipamentos e verificação de acesso |
| [13 — Políticas](esquemas/13_politicas.md) | RF15, RF10; RNF03 | Publicação, consulta por âmbito e notificação |
| [14 — Memorandos](esquemas/14_memorandos.md) | RF16; RNF03 | Partilha autorizada, ramo de sugestão e versão final do autor |
| [15 — Auditoria e relatórios](esquemas/15_auditoria_relatorios.md) | RF11, RF17; RNF03–RNF04 | Registo, consulta por âmbito e geração do relatório |

O 01 é uma tabela; os restantes são diagramas Mermaid, que se editam como texto e que o GitHub mostra como desenho. Os números 06 e 07 deixaram de existir: o conteúdo passou para o 03 e o 04. A especificação teórica dos ecrãs e a avaliação proposta estão em [Método, rastreabilidade e avaliação](metodologia-e-avaliacao.md).

---

## 7. Interface e usabilidade

### Interface

- **Modo claro.** O modo escuro está por fazer.
- A meta é funcionar em ecrãs de diferentes dimensões, incluindo smartphones e televisores, usando navegadores recentes. O suporte a navegadores antigos, como o Internet Explorer, está excluído.
- Datas no formato dd/mm/aaaa e hora de Lisboa.

### Heurísticas de Nielsen

| Heurística | Aplicação no BusiForm |
|---|---|
| Visibilidade do estado | Estados do ticket e notificações |
| Correspondência com o mundo real | Departamentos, subsecções e arquivo |
| Controlo e liberdade | Documentos substituídos ou apagados vão para o arquivo. Por definir: desfazer e cancelar |
| Consistência e padrões | Os mesmos nomes de perfil, estados e botões em todo o site |
| Prevenção de erros | Validação do tipo e do tamanho dos ficheiros; confirmação antes de arquivar, remover ou fechar |
| Reconhecimento em vez de recordação | Menu de departamentos e subsecções; lista "O meu equipamento" |
| Flexibilidade e eficiência | Pesquisa com filtros. Por definir: atalhos |
| Design minimalista | Menu com poucas entradas; as páginas relacionadas ficam em separadores |
| Recuperação de erros | Mensagens em português que dizem o que corrigir |
| Ajuda e documentação | Textos de apoio em alguns formulários. Por fazer: ajuda dentro da plataforma |

### Prototipagem

Os wireframes iniciais estão em [Método, rastreabilidade e avaliação](metodologia-e-avaliacao.md). O site já existe e pode ser usado na avaliação; falta fazê-la com utilizadores, por isso ainda não há resultados.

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
