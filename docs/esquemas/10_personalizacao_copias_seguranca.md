# 10 — Personalização e cópias de segurança

**Requisito:** RF12; RNF03–RNF04, RNF12.  
**Objetivo:** representar as duas tarefas de operação atribuídas ao Gestor.

```mermaid
flowchart TD
    subgraph Personalizacao
      A[Gestor abre a configuração do site] --> B[Altera nome, logótipo, ícone ou cor]
      B --> C{Dados e ficheiros válidos?}
      C -- Não --> D[Mostrar erros e manter configuração atual]
      D --> B
      C -- Sim --> E[Guardar configuração]
      E --> F[Aplicar alterações no site]
    end
    subgraph Backup
      H[Gestor inicia cópia manual ou chega a execução agendada] --> I[Copiar base de dados e ficheiros privados]
      I --> J{Cópia concluída?}
      J -- Sim --> K[Guardar resultado e localização da cópia]
      J -- Não --> L[Guardar falha e motivo]
      K --> M[Mostrar na lista de cópias]
      L --> M
    end
```

A cópia automática é diária, às 02:00. As cópias ficam em `storage/app/copias` e não são apagadas automaticamente. As ações do gestor não entram na auditoria.
