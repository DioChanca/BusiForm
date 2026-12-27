# 14 — Memorando e sugestões

**Requisitos:** RF16; RNF03.  
**Objetivo:** distinguir o texto final do autor dos ramos de sugestão dos participantes.

```mermaid
flowchart TD
    A[Autor cria memorando] --> B[Define acesso privado ou participantes autorizados]
    B --> C[Partilha com participantes]
    C --> D[Participante consulta se autorizado]
    D --> E[Participante cria ou atualiza o seu ramo]
    E --> F[Guardar sugestão sem alterar o texto final]
    F --> G[Autor revê sugestões]
    G --> H{Aceita alterações?}
    H -- Não --> I[Manter versão final atual]
    H -- Sim --> J[Autor atualiza e fixa a versão final]
    J --> K[Notificar participantes da versão final]
```

A autorização é verificada no servidor tanto na consulta como na escrita do ramo. Só o autor altera/fixa o conteúdo final.
