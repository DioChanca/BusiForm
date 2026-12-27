# 04 — Ciclo de tickets

**Requisitos:** RF09–RF10; RNF03; RF13 quando há equipamento associado.  
**Regra de destino:** indicar departamento, um ou mais destinatários individuais, ou ambos; pelo menos um destino é obrigatório.

```mermaid
flowchart TD
    A[Utilizador inicia ticket] --> B[Seleciona departamento e/ou destinatários individuais]
    B --> C{Existe pelo menos um destino?}
    C -- Não --> D[Mostrar validação e voltar ao formulário]
    D --> B
    C -- Sim --> E[Preenche assunto e descrição; data limite, anexos e equipamento são opcionais]
    E --> F{Dados válidos?}
    F -- Não --> D
    F -- Sim --> G[Guardar ticket como Aberto]
    G --> H[Confirmar o envio e notificar os destinos]
    H --> I[Destinatário autorizado assume ou responde]
    I --> J{Falta informação?}
    J -- Sim --> K[Marcar Pendente e pedir informação]
    K --> L[Autor responde]
    L --> M[Volta a Aberto automaticamente]
    M --> I
    J -- Não --> N{Transferir pedido?}
    N -- Sim --> O[Selecionar novo utilizador/departamento e registar transferência]
    O --> P[Notificar novos destinos]
    P --> I
    N -- Não --> Q[Resolver e fechar ticket]
    Q --> R[Registar fecho; ticket fechado não reabre]
    R --> S[Se necessário, criar novo ticket]
```

Quando existe departamento, os utilizadores desse departamento podem ver e assumir o ticket. Os destinatários individuais também podem vê-lo e tratá-lo, mesmo que pertençam a outro departamento. Quem assume fica como responsável. O autor mantém acesso ao próprio ticket.
