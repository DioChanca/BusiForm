# Modelo conceptual do BusiForm

> As entidades deste modelo já existem no site. Os pontos em aberto estão em [Estado dos requisitos](estado-dos-requisitos.md).

**Nível:** domínio conceptual; não especifica colunas, tabelas SQL nem a implementação Laravel.  
**Âmbito:** requisitos RF01–RF17 documentados. As relações assinaladas como decisão pendente não devem ser convertidas em restrições de base de dados antes de validação.

## Modelo geral

```mermaid
erDiagram
    DEPARTAMENTO ||--o{ UTILIZADOR : inclui
    DEPARTAMENTO ||--o{ SUBSECCAO : organiza
    SUBSECCAO o|--o{ SUBSECCAO : contem
    SUBSECCAO o|--o{ DOCUMENTO : apresenta
    UTILIZADOR ||--o{ DOCUMENTO : publica
    DOCUMENTO o|--o{ AUTORIZACAO : recebe
    SUBSECCAO o|--o{ AUTORIZACAO : recebe
    POLITICA o|--o{ AUTORIZACAO : recebe
    UTILIZADOR o|--o{ AUTORIZACAO : recebe
    DEPARTAMENTO o|--o{ AUTORIZACAO : recebe
    UTILIZADOR ||--o{ TICKET : cria
    DEPARTAMENTO o|--o{ TICKET : encaminhado_para
    UTILIZADOR }o--o{ TICKET : destinatario_individual
    UTILIZADOR o|--o{ TICKET : responsavel
    TICKET ||--o{ MENSAGEM : contem
    TICKET ||--o{ ANEXO : inclui
    EQUIPAMENTO }o--o{ TICKET : contextualiza
    TIPO_EQUIPAMENTO ||--o{ EQUIPAMENTO : classifica
    DEPARTAMENTO o|--o{ EQUIPAMENTO : recebe
    EQUIPAMENTO ||--o{ REPARACAO : regista
    EQUIPAMENTO ||--o| DISPOSITIVO : identifica
    UTILIZADOR }o--o{ EQUIPAMENTO : associa
    DEPARTAMENTO o|--o{ POLITICA : delimita
    UTILIZADOR ||--o{ POLITICA : publica
    UTILIZADOR ||--o{ MEMORANDO : cria
    MEMORANDO ||--o{ PARTICIPANTE : partilha
    PARTICIPANTE ||--o| RAMO : sugere
    UTILIZADOR ||--o{ NOTIFICACAO : recebe
    UTILIZADOR o|--o{ REGISTO_AUDITORIA : executa
    UTILIZADOR o|--o{ PEDIDO_PERFIL : submete
```

**Leitura:** um perfil é uma propriedade do utilizador, não um utilizador diferente. Uma autorização abre um recurso restrito a uma pessoa, a um departamento ou a uma função (chefe ou colaborador). Os documentos e mensagens referenciam ficheiros por metadados; o ficheiro em si fica fora da base de dados.

## Modelos por grupo de atividades

### 1. Identidade e permissões — RF01–RF04

```mermaid
flowchart LR
    Utilizador --> Perfil[Perfil atribuído]
    Utilizador --> Departamento
    Utilizador --> PedidoPerfil
    PedidoPerfil --> Aprovador[Administrador aprovador]
    Utilizador --> Autorizacao
    Autorizacao --> Recurso[Documento, secção ou política]
```

**Regra:** o perfil define responsabilidades gerais; departamento e autorização limitam o âmbito. Pedido de alteração não modifica o perfil ativo até decisão.

**Avaliação conceptual:** cobre criação, autenticação e alteração de perfil. O Gestor existe sem departamento; os Administradores pertencem sempre à Administração. O pedido de um Administrador é decidido por outro Administrador ou pelo Gestor, nunca pelo próprio.

### 2. Organização e conhecimento — RF05–RF08, RF15

```mermaid
flowchart LR
    Departamento --> Subsecao
    Subsecao --> SubsecaoFilha[Subsecção filha opcional]
    Subsecao --> Documento
    Departamento --> Politica
    Utilizador --> DocumentoAutor[Documento publicado por utilizador]
    Documento --> Autorizacao
    Utilizador --> Pesquisa
    Pesquisa --> Resultado[Resultados autorizados]
```

**Regra:** pesquisar não concede acesso; a autorização é verificada antes de apresentar metadados protegidos ou conteúdo.

**Avaliação conceptual:** representa hierarquia e publicação. A herança das restrições é aditiva conforme a secção de documentos. O ciclo de vida das políticas (arquivo, substituição e eliminação) deve seguir as regras de retenção e auditoria definidas.

### 3. Suporte e ativos — RF09–RF10, RF13–RF14

```mermaid
flowchart LR
    Utilizador --> Ticket
    Ticket --> Destino[Departamento e/ou destinatários individuais]
    Ticket --> Mensagem
      Ticket --> Anexo
    Ticket --> Equipamento
    Equipamento --> Tipo[Tipo individual ou partilhado]
    Equipamento --> Dispositivo[Identificação de acesso]
    Equipamento --> Reparacao[Reparação interna ou externa]
```

**Regra:** ticket conserva autor, destino, responsável, estado e conversa. Equipamento é opcional no ticket. Dispositivo registado é uma condição adicional de acesso, que o gestor pode ativar. Um equipamento só tem uma reparação em curso de cada vez.

**Avaliação conceptual:** liga suporte a ativos. Departamento e destinatários individuais podem coexistir, sendo obrigatório pelo menos um destino. Escalamento, histórico de transferências e tratamento de destinatários desativados continuam como regras operacionais a detalhar.

### 4. Colaboração — RF16

```mermaid
flowchart LR
    Autor --> Memorando
    Memorando --> Participante
    Participante --> Ramo[Um ramo de sugestões]
    Autor --> VersaoFinal[Conteúdo final sob controlo do autor]
```

**Regra:** participantes contribuem no próprio ramo; só o autor altera/fixa o conteúdo final. A autorização é verificada em cada consulta e alteração.

**Avaliação conceptual:** separa proposta de versão final. Concorrência, histórico de versões finais e processo na desativação do autor precisam de decisão.

### 5. Acompanhamento e operação — RF10–RF12, RF17

```mermaid
flowchart LR
    Acao --> RegistoAuditoria
    Acao -->|se aplicável| Notificacao
    Gestor --> Configuracao
    Gestor --> CopiaSeguranca
    Administrador --> RelatorioDepartamentos
    Gestor --> RelatorioAdministradores
```

**Regra:** notificação informa; auditoria regista. O relatório aplica o âmbito do perfil e a política de retenção.

**Avaliação conceptual:** cobre rastreabilidade e operação. A retenção da auditoria é de um ano e as cópias são diárias, com RPO até 24 h, RTO até 8 h e teste trimestral de restauro. Os eventos exatos e as métricas dos relatórios ainda devem ser enumerados.

## Síntese da avaliação

| Grupo | Cobertura conceptual | Questões antes do esquema físico |
|---|---|---|
| Identidade e permissões | Adequada à separação por perfil | Regra definida; validar a representação de aprovador e histórico no esquema físico |
| Organização e conhecimento | Adequada à navegação por departamentos | Confirmar arquivo e ciclo de vida de políticas no detalhe operacional |
| Suporte e ativos | Adequada ao fluxo de tickets com equipamento opcional | Destino combinado definido; detalhar histórico de transferências e ciclo de vida do equipamento |
| Colaboração | Adequada à separação entre ramo e versão final | Concorrência, histórico e saída do autor |
| Acompanhamento e operação | Adequada à distinção entre notificação e auditoria | Eventos, métricas, retenção e recuperação de backups |

A avaliação é documental e preliminar. As decisões de âmbito confirmadas estão incorporadas; a avaliação com utilizadores e a validação operacional continuam por realizar.
