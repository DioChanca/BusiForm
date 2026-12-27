# 03 — Documentos: publicar, consultar e arquivar

**Requisitos:** RF07–RF08; RNF03, RNF11.  
**Objetivo:** mostrar o percurso de um documento, desde a publicação até ao arquivo.

## Publicar e arquivar

```mermaid
flowchart TD
    A[Escolher o ficheiro e preencher a ficha] --> B{Tipo e tamanho aceites?}
    B -- Não --> C[Mostrar o erro e voltar ao formulário]
    C --> A
    B -- Sim --> D[Guardar em armazenamento privado, com a classificação escolhida]
    D --> E[Documento publicado]
    E --> F{O que muda depois?}
    F -- Ficheiro novo --> G[Publicar o novo e arquivar o anterior]
    F -- Apagar --> H[Enviar para o arquivo]
    F -- Só a ficha --> E
```

## Consultar

```mermaid
flowchart TD
    A[Utilizador com sessão abre um documento] --> B{Pode abrir a subsecção onde está?}
    B -- Não --> X[Acesso recusado]
    B -- Sim --> C{Classificação?}
    C -- Público --> P[Pré-visualizar no navegador]
    C -- Privado --> D{É do mesmo departamento?}
    C -- Restrito --> R{É o chefe, o autor ou alguém autorizado?}
    D -- Sim --> P
    D -- Não --> X
    R -- Sim --> P
    R -- Não --> X
```

- O administrador vê todos os documentos. O gestor só vê os públicos.
- O arquivo serve só para consulta, pelo chefe e pelo perfil departamento do próprio departamento e pelos administradores.
- O site não tem botões para transferir nem imprimir, mas o leitor de PDF do navegador pode ter os seus.

**Por fazer:** análise de malware.
