# 12 — Parque informático e acesso por equipamento

**Requisitos:** RF13–RF14; RNF03.  
**Objetivo:** ligar a gestão de equipamentos ao controlo do equipamento usado para aceder à plataforma.

```mermaid
flowchart TD
    A[Gestor define tipo de equipamento] --> B[Gestor regista equipamento]
    B --> C[Gestor associa pessoas ou todo o departamento]
    C --> D[Guardar associação e aprovar o dispositivo com o IP]
    D --> E[Utilizador tenta iniciar sessão]
    E --> K{Controlo por equipamento ativo?}
    K -- Não --> H
    K -- Sim --> F[Sistema compara o IP com os dispositivos aprovados]
    F --> G{IP aprovado e equipamento associado à pessoa?}
    G -- Sim --> H[Entrar]
    G -- Não --> I[Recusar acesso e registar o dispositivo como pendente]
    I --> J[Notificar Gestor para validar/registar dispositivo]
```

O controlo vem desligado e é o gestor que o ativa. Os pedidos feitos no próprio servidor são sempre aceites. Atrás de um proxy, é preciso definir `TRUSTED_PROXIES` (ver [Produção](../plano-tecnico.md#produção)). Se o IP mudar, o acesso é recusado até o gestor atualizar o registo.
