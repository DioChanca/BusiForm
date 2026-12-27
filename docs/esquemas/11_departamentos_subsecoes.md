# 11 — Departamentos e subsecções

**Requisitos:** RF05–RF06; RNF03.  
**Objetivo:** mostrar a organização da empresa e os limites de gestão por perfil/departamento.

```mermaid
flowchart TD
    A[Utilizador autenticado] --> B{Perfil e âmbito}
    B -- Administrador --> C[Seleciona gestão de departamentos]
    C --> D[Criar, editar ou arquivar departamento]
    D --> E[Associar utilizadores ao departamento]
    E --> F[Guardar e registar ação na auditoria]
    B -- "Chefe, ou Administrador na Administração" --> G[Abre o próprio departamento]
    G --> H[Criar, editar ou arquivar subsecção]
    H --> I{Subsecção pertence ao seu departamento?}
    I -- Não --> J[Recusar operação]
    I -- Sim --> K[Definir subsecção-pai opcional]
    K --> L[Guardar hierarquia e registar ação]
    B -- Departamento --> N[Alterar só o texto das subsecções do seu departamento]
    B -- Outro perfil --> M[Sem permissão para gerir estrutura]
```

O Administrador gere os departamentos de toda a empresa, mas só as subsecções da Administração. As restantes são geridas pelo chefe de cada departamento.
