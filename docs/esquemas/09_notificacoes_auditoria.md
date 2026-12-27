# 09 — Notificações e auditoria

**Requisitos:** RF10–RF11; RNF03–RNF04.  
**Objetivo:** separar o registo de uma ação da notificação que possa ser enviada por causa dela.

```mermaid
flowchart TD
    A[Utilizador executa uma ação] --> B{A ação é autorizada?}
    B -- Não --> C[Recusar a ação]
    C --> H
    B -- Sim --> E[Executar a ação]
    E --> F[Registar a ação na auditoria, exceto se for do gestor]
    E --> G{A ação deve gerar notificação?}
    G -- Não --> H[Fim]
    G -- Sim --> I[Selecionar destinatários autorizados]
    I --> J[Criar notificação no perfil]
    J --> K[Destinatário consulta a notificação]
    K --> L[Marcar como lida]
    L --> H
```

As tentativas recusadas não ficam na auditoria. A auditoria não guarda palavras-passe nem o conteúdo de documentos ou memorandos. O acesso aos registos é limitado pelo perfil.
