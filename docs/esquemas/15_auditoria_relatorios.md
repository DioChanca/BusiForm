# 15 — Consulta e geração de relatório de auditoria

**Requisitos:** RF11, RF17; RNF03–RNF04.  
**Objetivo:** separar o registo contínuo das ações do pedido pontual de relatório.

```mermaid
flowchart TD
    A[Ação relevante ocorre] --> B[Sistema grava evento mínimo de auditoria]
    C[Gestor ou Administrador pede relatório] --> D[Identificar perfil e âmbito]
    D --> E{Pedido autorizado?}
    E -- Não --> F[Recusar]
    E -- Sim --> G[Filtrar eventos permitidos]
    G --> H[Apresentar dashboard]
    H --> I{Pedir exportação?}
    I -- Não --> J[Fim]
    I -- Sim --> K[Abrir página para imprimir ou guardar em PDF]
    K --> L[Registar a exportação, exceto se for do gestor]
```

O Gestor consulta auditoria dos Administradores; o Administrador consulta auditoria dos departamentos. A retenção documentada é de um ano.
