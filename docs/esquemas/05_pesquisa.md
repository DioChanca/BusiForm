# 05 — Pesquisa

**Requisitos:** RF08; RNF03, RNF15.  
**Objetivo:** mostrar que os resultados só incluem o que a pessoa pode ver.

```mermaid
flowchart TD
    A[Escrever o nome de um documento ou subsecção] --> B[Filtrar por departamento ou data, se for preciso]
    B --> C[Servidor procura só no que a pessoa pode ver]
    C --> D{Há resultados?}
    D -- Não --> E[Ajustar a pesquisa]
    E --> A
    D -- Sim --> F[Abrir a subsecção ou o documento]
```

São mostrados até 50 documentos e 50 subsecções. Os documentos arquivados não aparecem. Os memorandos têm uma pesquisa própria.

**Por fazer:** filtros por tipo de ficheiro e por perfil; partilhar a referência de um documento com um colega.
