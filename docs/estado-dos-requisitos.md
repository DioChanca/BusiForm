# Estado dos requisitos

**Atualizado em 26/12/2026**, por comparação com o código. Este é o documento de referência para saber o que o BusiForm já faz. Os requisitos completos estão em [Requisitos e permissões](requisitos-e-permissoes.md).

| Símbolo | Significado |
|---|---|
| ✅ | Feito |
| 🟡 | Feito em parte, ou de forma diferente do requisito |
| ⬜ | Por fazer |
| 🔍 | Por medir ou verificar |

## Resumo

| | ✅ | 🟡 | ⬜ | 🔍 | Total |
|---|---:|---:|---:|---:|---:|
| Funcionais (RF) | 14 | 3 | 0 | 0 | 17 |
| Não funcionais (RNF) | 4 | 5 | 5 | 6 | 20 |

## Requisitos funcionais

| ID | Tema | Estado | O que o site faz hoje |
|---|---|:---:|---|
| RF01 | Contas | 🟡 | Criar, editar, desativar e reativar; palavra-passe temporária de 24 h. **Falta** eliminar definitivamente (anonimizar) uma conta. |
| RF02 | Início de sessão | 🟡 | Por email ou nome de utilizador. **Faltam** o CAPTCHA e o 2FA. |
| RF03 | Recuperar a palavra-passe | ✅ | Por pedido de suporte, tratado pelo administrador; os dos administradores são tratados pelo gestor. O gestor repõe a sua por comando no servidor. |
| RF04 | Editar o perfil | ✅ | Com aprovação de um administrador. O gestor também pode decidir os pedidos dos administradores. Ninguém aprova o próprio pedido. |
| RF05 | Departamentos | ✅ | Gestão pelo administrador. Os administradores pertencem automaticamente à Administração. |
| RF06 | Subsecções | ✅ | Vários níveis, com editor visual e imagens. O chefe gere as do seu departamento e o administrador as da Administração; o perfil departamento altera apenas o texto. |
| RF07 | Documentos | ✅ | Público, privado ou restrito, com arquivo e substituição. O site não tem botões para transferir nem imprimir, mas o leitor de PDF do navegador pode ter os seus. |
| RF08 | Pesquisa e partilha | 🟡 | Pesquisa por nome, só no que a pessoa pode ver. **Falta** partilhar uma referência com um colega. |
| RF09 | Pedidos de suporte | ✅ | Destino combinado, assumir, pendente, transferir e fechar. Um pedido fechado não reabre. |
| RF10 | Notificações | ✅ | No site. Não há envio por email. |
| RF11 | Registo de ações | ✅ | Tudo o que é auditável, exceto as ações do gestor. |
| RF12 | Personalização e cópias | ✅ | Nome, logótipo, ícone e uma cor principal. Cópia manual e cópia diária às 02:00. O restauro é manual. |
| RF13 | Parque informático | ✅ | Tipos, equipamentos, faturas, reparações e ligação aos pedidos. Gerido só pelo gestor. |
| RF14 | Só equipamentos registados | ✅ | Verificação pelo IP no início de sessão. Vem **desligada**; o gestor ativa-a na configuração. |
| RF15 | Políticas | ✅ | O administrador publica as da empresa e o chefe as do departamento. Só em texto, sem ficheiro. |
| RF16 | Memorandos | ✅ | Privados ou restritos, com ramos de sugestões e versão final. |
| RF17 | Relatórios de auditoria | ✅ | Painel por período. O PDF é guardado pela impressão do navegador. |

## Requisitos não funcionais

| ID | Tema | Estado | Situação |
|---|---|:---:|---|
| RNF01 | Palavras-passe em bcrypt | ✅ | |
| RNF02 | Bloqueio e sessão | ✅ | Bloqueio de 15 minutos após 5 falhas, com aviso ao gestor. A sessão termina após 1 hora de inatividade. |
| RNF03 | Permissões e HTTPS | 🟡 | Permissões validadas no servidor. O HTTPS depende do servidor onde for instalado. |
| RNF04 | Privacidade | ✅ | Página de privacidade e registos durante 1 ano. A limpeza precisa da tarefa agendada. |
| RNF05 | Windows ou Linux | 🔍 | Usado em Windows; por testar em Linux. |
| RNF06 | ZIP e assistente | 🟡 | O assistente existe. **Falta** o ZIP de distribuição. |
| RNF07 | 200 contas e 50 sessões | 🔍 | Testado com 300 contas; falta o teste com 50 sessões simultâneas. |
| RNF08 | Do smartphone à TV | 🔍 | O desenho adapta-se ao ecrã; por testar em vários equipamentos. |
| RNF09 | 2FA e CAPTCHA | ⬜ | Não existem. Já se cumpre a parte de não haver auto-registo. |
| RNF10 | Palavra-passe de 8 caracteres | ✅ | Com maiúscula, minúscula, número e carácter especial. |
| RNF11 | Validação de ficheiros | 🟡 | Tipo, extensão e tamanho. **Faltam** a análise de malware e a quarentena. |
| RNF12 | Cópias e recuperação | 🟡 | Cópia diária feita. **Falta** testar o restauro e guardar as cópias fora do servidor. |
| RNF13 | Contactos para partilha | ⬜ | |
| RNF14 | Desempenho | 🔍 | As páginas medidas em 26/12/2026 demoraram entre 60 e 190 ms a gerar, uma de cada vez, com dados de teste em SQLite. Falta medir com MySQL e 50 pessoas em simultâneo. |
| RNF15 | Rapidez e filtros | 🟡 | A pesquisa filtra por departamento e data. **Faltam** os filtros por perfil e tipo de ficheiro. |
| RNF16 | Arrastar e soltar | ⬜ | |
| RNF17 | Ajuda e assistência | ⬜ | Só há textos de apoio em alguns formulários. |
| RNF18 | Português e inglês | ⬜ | Só português. |
| RNF19 | Disponibilidade de 99,5% | 🔍 | Só se mede em uso real. |
| RNF20 | Acessibilidade WCAG 2.2 AA | 🔍 | Por avaliar. |

As metas de usabilidade (RNF-US-01 a 03) ainda não foram testadas com pessoas.

## Previsto nos documentos e ainda por fazer

- **Contas:** validade das palavras-passe definida pela administração; anonimizar contas; exportar os memorandos de quem sai.
- **Segurança:** limite de pedidos por IP no login e na recuperação; proxies de confiança, necessários para o controlo por IP atrás de um proxy.
- **Documentos:** vídeos colocados diretamente numa pasta do servidor; políticas em ficheiro.
- **Interface:** modo escuro; mais do que uma cor personalizável.
- **Instalação:** chave de instalação, página de atualização, dados de demonstração e ZIP.

## Feito além do planeado

- Editor visual nas subsecções, com imagens.
- Menu de departamentos no topo, só com o que a pessoa pode abrir.
- Restrições por pessoa, departamento ou função (chefe ou colaborador).
- Reparações na informática ou numa empresa externa, com histórico.
- Equipamentos de "Todo o departamento" e fatura em ficheiro.
- Letras guardadas no projeto, para funcionar sem internet.
