# 13 — Publicação e consulta de políticas

**Requisitos:** RF15, RF10; RNF03.  
**Objetivo:** mostrar a publicação pelo Administrador (empresa) ou pelo Chefe (departamento) e a consulta conforme a classificação.

```mermaid
flowchart TD
    A[Administrador ou Chefe cria política] --> B[Escreve o texto e escolhe a classificação]
    B --> C{Classificação?}
    C -- Pública --> D[Todos, exceto o gestor]
    C -- Privada --> E[Só o departamento; as da empresa, só os administradores]
    C -- Restrita --> M[Só pessoas, departamentos ou funções autorizados]
    D --> F[Validar e publicar]
    E --> F
    M --> F
    F --> G[Registar publicação na auditoria]
    F --> H[Notificar utilizadores abrangidos]
    I[Utilizador procura política] --> J{Tem autorização pelo âmbito?}
    J -- Sim --> K[Apresentar política]
    J -- Não --> L[Não apresentar conteúdo]
```
