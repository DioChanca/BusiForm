# 02 — Autenticação e contas

**Requisitos:** RF01–RF03, RF14; RNF01–RNF03, RNF10.  
**Objetivo:** mostrar como se cria uma conta, se inicia sessão e se recupera o acesso.

## Iniciar sessão

```mermaid
flowchart TD
    A[Gestor ou administrador cria a conta] --> B[Palavra-passe temporária, válida 24 horas]
    B --> C[Indicar email ou nome de utilizador e palavra-passe]
    C --> D{Conta bloqueada?}
    D -- Sim --> E[Recusar com uma mensagem igual para todos os casos]
    D -- Não --> F{Palavra-passe correta?}
    F -- Não --> G{Quinta falha seguida?}
    G -- Não --> E
    G -- Sim --> H[Bloquear 15 minutos e avisar o gestor]
    H --> E
    F -- Sim --> I{Temporária e fora de prazo?}
    I -- Sim --> E
    I -- Não --> J{Equipamento aceite?}
    J -- Não --> K[Recusar o acesso]
    J -- Sim --> L{Palavra-passe temporária?}
    L -- Sim --> M[Obrigar a mudar a palavra-passe]
    M --> N[Sessão ativa]
    L -- Não --> N
```

A sessão termina após 1 hora de inatividade. O controlo por equipamento vem desligado; quando está desligado, todos os equipamentos são aceites (ver [12 — Parque informático e acesso](12_parque_acesso_equipamento.md)).

## Recuperar a palavra-passe

```mermaid
flowchart TD
    A[Utilizador pede a recuperação] --> B{De quem é a conta?}
    B -- Administrador --> C[Pedido de suporte para o gestor]
    B -- "Chefe, departamento ou consultor" --> D[Pedido de suporte para os administradores]
    B -- Gestor --> E[Repor no servidor, por comando]
    C --> F[Gerar nova palavra-passe temporária]
    D --> F
    F --> G[Conta desbloqueada; mudar a palavra-passe ao entrar]
```

O site responde sempre da mesma forma, exista ou não a conta. Só pode haver um pedido em aberto por conta.

**Por fazer:** CAPTCHA e autenticação em dois passos (2FA).
