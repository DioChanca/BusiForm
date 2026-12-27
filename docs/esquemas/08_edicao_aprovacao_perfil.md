# 08 — Edição e aprovação do perfil

**Requisitos:** RF04; RNF03.  
**Objetivo:** mostrar o pedido de alteração e a decisão de aprovação antes de alterar os dados ativos.

```mermaid
flowchart TD
    A[Utilizador abre o perfil] --> B[Submete os campos que pretende alterar]
    B --> C{Pedido válido?}
    C -- Não --> D[Mostrar erros e manter o perfil atual]
    D --> B
    C -- Sim --> E[Guardar pedido como pendente]
    E --> F[Registar ação de auditoria]
    E --> G[Notificar os administradores e, se o pedido for de um administrador, o gestor]
    G --> H[Quem pode decidir revê a proposta]
    H --> I{Aprova?}
    I -- Sim --> J[Aplicar alterações ao perfil]
    J --> K[Marcar pedido como aprovado]
    I -- Não --> L[Manter perfil atual e guardar motivo]
    L --> M[Marcar pedido como rejeitado]
    K --> N[Notificar requerente]
    M --> N
    N --> O[Registar decisão na auditoria]
```

Ninguém aprova a própria alteração. O pedido de um Administrador é decidido por outro Administrador ou pelo Gestor.
