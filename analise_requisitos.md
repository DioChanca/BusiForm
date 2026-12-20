# Análise de requisitos — BusiForm

**Data:** 16 de dezembro de 2026  
**Alcance:** análise documental. Não houve alterações de código.

## 1. Fontes e método

| Fonte | Conteúdo relevante |
|---|---|
| `projeto interfaces.docx` | RF-01-01 a RF-07-04 (23 itens RF) e RNF-01-01 a RNF-09 (19 itens RNF) |
| `Trabalho IU V1.pdf` | RF-01 a RF-05 com subitens (25 itens RF) e RNF-01 a RNF-03 com subitens (17 itens RNF) |
| `readme.md` | versão essencial: RF01–RF12, RNF01–RNF19, requisitos de usabilidade |
| `readme2.md` | versão completa: RF01–RF17, RNF01–RNF19, requisitos de usabilidade |
| Instrução comum | regras de 16 caracteres, 3 tentativas, PT/EN, sem transferir/imprimir, tickets Aberto/Pendente/Fechado, etc. |

Método: extrair os itens das fontes, mapear para as RF/RNF dos readmes, comparar com as regras comuns e classificar cada item como **coberto**, **parcial** ou **ambiguo/contradição**. Os números de origem são mantidos para permitir rastreio.

## 2. Requisitos funcionais

### 2.1 `projeto interfaces.docx` — 23 itens RF

| RF | Tema no Word | No readme | Estado |
|---|---|---|---|
| RF-01-01…04 | Criação, edição e eliminação de contas pelo gestor; sair da conta | RF01 (contas conforme perfil); RF02 (sessão/logout) | **Coberto.** O readme e a instrução definem: Gestor cria Administradores; Administrador cria Editores e Consultores. O “gestor de departamento” do Word é ambíguo e foi substituído por esse modelo. |
| RF-02 | Autenticação na plataforma com credenciais | RF02 + RNF09/RNF10 | **Coberto.** Login por email/utilizador, CAPTCHA, 2FA e senha de 16 caracteres. |
| RF-03-01…05 | Gestão de departamentos, associação de utilizadores, subsecções (criação, gestão, eliminação) | RF05 (departamentos/utilizadores); RF06 (subsecções vários níveis) | **Coberto.** |
| RF-04-01…03 | Publicação, gestão e classificação de documentos (públicos, privados, restritos) | RF07 | **Coberto.** Upload, classificação, arquivo, pré-visualização controlada e armazenamento privado. |
| RF-05 | Pesquisa de documentos e subsecções | RF08 | **Coberto.** Por nome, departamento, tipo e data, com resultados autorizados. |
| RF-06-01…05 | Criação, consulta, atualização, fecho/eliminação e transferência de pedidos de suporte | RF09 | **Coberto.** Estados Aberto/Pendente/Fechado; ticket fechado não se reabre; transferência de **ticket** é opcional. Documentos não se transferem nem imprimem. |
| RF-07-01…04 | Notificações, alterações de perfil, registo de ações/logs e personalização | RF10 (notificações), RF04 (perfil com aprovação), RF11 (auditoria), RF12 (personalização) | **Coberto.** |

Resumo do Word: 23/23 RF mapeados.

### 2.2 `Trabalho IU V1.pdf` — 25 itens RF

| RF | Tema no PDF | No readme | Estado |
|---|---|---|---|
| RF-01-01…05 | Registar utilizador, autenticar, editar perfil, recuperar password, sair | RF01, RF02, RF03, RF04 | **Coberto.** O readme não prevê auto-registo público: as contas são criadas pelo Gestor/Administrador. Se o PDF quiser registo próprio, RF01 muda. |
| RF-02-01…04 | Organizar utilizadores, atribuir permissões, editar/eliminar utilizadores, editar acessos | RF01, RF05, RF07 | **Coberto.** Permissões validadas no servidor (Policies). |
| RF-03-01…04 | Digitalizar, importar, listar e organizar ficheiros/pastas | RF07 (upload/import/classificação/arquivo), RF08 (listar), RF06 (pastas) | **Parcial.** Upload/import está coberto; a **digitalização** (dispositivo/scanner, resolução, formato) não está especificada. Confirmar se está no âmbito. |
| RF-04-01…03 | Agrupar ficheiros nas pastas, editar e remover | RF06, RF07 | **Coberto.** Substituição/arquivo e eliminação. |
| RF-05-01…04 | Pesquisa por pastas, ficheiros, departamento e tipo de ficheiro | RF08 | **Coberto.** |

Resumo do PDF: 24/25 RF cobertos; 1 parcial (RF-03-01, digitalização).

## 3. Requisitos não funcionais

### 3.1 `projeto interfaces.docx` — 19 itens RNF

| RNF | Tema no Word | No readme | Estado |
|---|---|---|---|
| RNF-01-01…02 | Home < 5 s; carregamento não aumenta até 50 pessoas | RNF14 | **Coberto.** Páginas < 5 s e até 50 simultâneos sem degradação. |
| RNF-01-03 | Página utilizada internamente e via internet | RNF05/RNF08 | **Parcial.** O readme diz intranet + VPN. Confirmar que não é acesso público à internet; se for, acrescentar RNF de rede/segurança. |
| RNF-02-01…03 | Hash bcrypt; limite/bloqueio após 2–3 falhas; sessão expira após X horas | RNF01, RNF02 | **Coberto.** bcrypt; 3 tentativas (configurável); sessão de 1 hora. O “2–3” foi unificado para 3. |
| RNF-04-01…06 | HTTPS, CSRF/cookies seguros, armazenamento privado, Policies, validação MIME, backups mensal/bimestral/anual | RNF03, RNF11, RNF12; secção 8 para CSRF/cookies/privado/MIME | **Coberto com conflito resolvido.** O readme passou para backups **diários**, alinhado com o PDF e com a instrução. O Word diz “mensal/bi-annual/annual”; manter diário e documentar RTO/RPO. |
| RNF-05-01…02 | Funcional 24/7 ou tempo laboral; browsers suportados | RNF19, RNF08 | **Coberto.** |
| RNF-06-01 | Apresentar/notificar testes antes de atualização | RNF18 | **Coberto.** |
| RNF-07-01…02 | Interface simples/intuitiva; vários dispositivos | RNF16, RNF08 | **Coberto.** |
| RNF-08 | Escalável para centenas de utilizadores | RNF07 | **Coberto.** |
| RNF-09 | Documentos/anexos em áreas privadas, sem acesso direto pelo servidor web | RNF03/RNF11; secção 8 | **Coberto.** Armazenamento privado e entrega por controlador após autorização. |

Resumo do Word: 18/19 RNF cobertos; 1 parcial (RNF-01-03).

### 3.2 `Trabalho IU V1.pdf` — 17 itens RNF

| RNF | Tema no PDF | No readme | Estado |
|---|---|---|---|
| RNF-01-01…04 | Interface limpa/intuitiva; PT/EN; tutoriais; linha de assistência | RNF16, RNF18, RNF17 | **Coberto.** |
| RNF-02-01…04 | Páginas < 5 s; registo simples/rápido; drag and drop; partilha com contactos | RNF14, RNF15, RNF16, RNF13 | **Coberto.** |
| RNF-02-05 (primeiro) | Pesquisa com filtros de departamento/cargo ou tipo de ficheiro | RNF15 | **Coberto.** |
| RNF-02-05 (repetido) | Suportar vários acesos diários e transferências de dados | — | **Ambíguo.** Não há métrica de “vários acesos diários” nem definição de “transferências de dados”. A instrução proíbe transferir documentos; o termo pode conflitar. Definir ou retirar. |
| RNF-03-01…07 | 2FA; password 16 caracteres; CAPTCHA; HTTPS; backups diários; validação de malware; barreiras por posição | RNF09, RNF10, RNF03, RNF12, RNF11 | **Coberto.** “Barreiras por posição” corresponde a permissões por perfil/departamento e Policies. |

Resumo do PDF: 16/17 RNF cobertos; 1 ambíguo (RNF-02-05 repetido).

### 3.3 Resumo geral

| Fonte | Itens | Cobertos | Parciais | Ambíguos |
|---|---:|---:|---:|---:|
| Word RF | 23 | 23 | 0 | 0 |
| Word RNF | 19 | 18 | 1 | 0 |
| PDF RF | 25 | 24 | 1 | 0 |
| PDF RNF | 17 | 16 | 0 | 1 |
| **Total** | **84** | **81** | **2** | **1** |

## 4. Regras comuns da instrução

| Regra | Onde aparece no readme/esquemas | Estado |
|---|---|---|
| Gestor cria Administradores; Administrador cria Editores e Consultores | Secção 5, matriz de permissões, 01 | **Coberto** |
| Primeiro acesso: senha temporária de 24 h, trocada no primeiro login | RF03, 02 | **Coberto** |
| Senha mínima de 16 caracteres com maiúscula, minúscula, número e especial | RNF10, secção 8 | **Coberto** |
| Login por email/utilizador, CAPTCHA e 2FA | RF02, RNF09 | **Coberto** |
| Bloqueio após 3 falhas com aviso ao Gestor; sessão de 1 h | RNF02, 02 | **Coberto** |
| Recuperação por ticket ao Gestor; a do Gestor por comando no servidor | RF03, 02 | **Coberto** |
| Gestor não acede a pastas nem ficheiros da empresa | Secção 5/8, 01, 03 | **Coberto** |
| Ninguém transfere nem imprime documentos pela plataforma | RF07, RF09, secção 6/8, 03/04/05 | **Coberto no texto**, com exceção a corrigir (ver 5.1) |
| Tickets: estado apenas para Administrador/Gestor, salvo dirigidos; Aberto/Pendente/Fechado; fechado não reabre | Secção 5/8, 04 | **Coberto** |
| Interface em português e inglês | RNF18, secção 7 | **Coberto** |

## 5. Lacunas, contradições e questões abertas

1. **Alto — Transferência de conteúdo pelo Administrador.** A matriz diz “Tratar o conteúdo de quem sai (transferir, arquivar, eliminar)”. Isso contradiz “ninguém transfere documentos pela plataforma”. Proporcionar: “Tratar o conteúdo de quem sai (arquivar/anonimizar, eliminar)” e remover “transferir”. Se a transferência for uma ação administrativa externa ao platform, descrever o fluxo e a autorização.
2. **Médio — “Vários acesos diários e transferências de dados”** (PDF RNF-02-05 repetido). Ambiguidade. Definir métricas (sessões/dia, concurso) e esclarecer que “transferência de dados” não é transferência de documentos para utilizadores; se for exportação/backup, nomear isso.
3. **Médio — Digitalização.** O Word/PDF pedem “digitalizar ficheiros”; o readme só descreve upload/import. Confirmar se digitalização (scanner/device) está no âmbito. Se sim, criar RF/RNF para dispositivo, formato, resolução e validação; se não, declarar “fora de âmbito” no PDF.
4. **Médio — Acesso via internet.** O Word diz “internamente e via internet”; o readme diz intranet + VPN. Confirmar que não é acesso público. Se for, acrescentar requisitos de rede, TLS, VPN/firewall e registo de acessos.
5. **Baixo — Tabela RNF incompleta.** CSRF, cookies seguros, armazenamento privado e validação MIME estão na secção 8, não na tabela. Acrescentar RNF20–RNF23 ou uma nota “ver secção 8”.
6. **Baixo — “Registar Utilizador” (PDF RF-01-01).** O readme não tem auto-registo; as contas são criadas por perfil. Confirmar se é intencional. Se quiser registo público, RF01 e o fluxo 02 mudam.
7. **Baixo — Frequência de backups.** Word: mensal/bimestral/anual; readme/PDF: diário. Resolvido para diário; documentar RTO/RPO e teste de restauro.
8. **Baixo — Valores já unificados.** “8 caracteres” → 16; “2–3” → 3; “X horas” → 1 h. Não há mais estes pontos nos readmes.

## 6. Recomendações

- **P1 — antes de fechar:** confirmar os pontos 2, 3 e 4; corrigir o ponto 1 no `readme.md`/`readme2.md`.
- **P2:** acrescentar RNF20–RNF23 (CSRF/cookies/privado/MIME) e documentar o que está fora de âmbito (digitalização, se aplicável).
- **P3:** acrescentar critérios de aceitação/testes para RNF14, RNF19 e os requisitos de usabilidade; atualizar o PDF, que termina por “FALTA: FLUXOGRAMA / TEMPLATE” — já existem os esquemas 01–07 e os `.drawio` `_v2`.
- **P3:** manter backups diários e definir RTO/RPO; teste de restauro periódico.

## 7. Conclusão

A cobertura é elevada: 81 dos 84 itens das fontes estão mapeados nos readmes, 2 são parciais e 1 é ambíguo. Não há contradição bloqueante além da matriz de “transferir conteúdo” do Administrador (ponto 1) e da ambiguidade de “transferências de dados” (ponto 2). A análise é documental; a implementação e a validação final ficam para a sessão B.
