# BusiForm

Site interno para uma empresa organizar documentos, políticas, pedidos de suporte e equipamentos. Cada pessoa entra com a sua conta e só vê o que o seu perfil e departamento permitem.

Projeto de portfólio em desenvolvimento, feito com Laravel 13, PHP 8.3 e MySQL.

## O que faz

- **Departamentos:** cada um tem as suas páginas (subsecções), com texto e imagens.
- **Documentos:** imagem, PDF, vídeo e áudio; públicos, privados ou restritos.
- **Políticas:** da empresa ou de um departamento.
- **Pedidos de suporte:** conversa com a equipa responsável, com anexos e prazos.
- **Memorandos:** notas privadas ou partilhadas, onde os convidados deixam sugestões.
- **Equipamentos:** inventário, faturas e reparações.
- **Gestão:** contas, notificações, auditoria, personalização e cópias de segurança.

**Ainda falta:** autenticação em dois passos, CAPTCHA, análise de malware e versão em inglês. Vê a [lista completa](docs/estado-dos-requisitos.md).

## Quem usa

| Perfil | O que faz |
|---|---|
| **Gestor** | Técnico externo que prepara e mantém o site. Não vê conteúdo privado nem restrito. |
| **Administrador** | Gere os departamentos, as contas e as políticas da empresa. Vê todos os documentos. |
| **Chefe de departamento** | Gere as páginas, os documentos e as políticas do seu departamento. |
| **Departamento** | Publica documentos e atualiza os textos do seu departamento. |
| **Consultor** | Consulta o que lhe é permitido e pede suporte. |

## Instalar no computador

**Precisas de:** PHP 8.3 ou superior, Composer, Node.js (com npm) e MySQL. No Windows, o Laragon já traz PHP e MySQL.

1. Na pasta do projeto, prepara tudo:

   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

2. Liga o MySQL.

3. Arranca o site:

   ```bash
   php artisan serve --no-reload
   ```

4. Noutro terminal, arranca o CSS e o JavaScript:

   ```bash
   npm run dev
   ```

5. Abre `http://localhost:8000` e segue o assistente, que cria a base de dados e a conta do gestor.

Para publicar o site num servidor, segue o [guia de produção](docs/plano-tecnico.md#produção).

### Se algo correr mal

- **Apareceu a página de instalação num site já instalado:** confirma se o MySQL está ligado e se não faltam migrações (`php artisan migrate`). Não preenchas o assistente outra vez.
- **As páginas dão erro sem o `npm run dev`:** deixa-o ligado ou corre `npm run build`. Repete o `build` sempre que mudares o aspeto do site.

## Comandos úteis

| Comando | Para que serve |
|---|---|
| `php artisan test` | Corre os testes, sem tocar nos dados reais |
| `php artisan busiform:copia` | Faz uma cópia de segurança em `storage/app/copias` |
| `php artisan migrate` | Aplica alterações à base de dados (corre antes o `busiform:copia`) |
| `php artisan busiform:repor-palavra-passe` | Muda a palavra-passe do gestor ou de um administrador |

## Saber mais

| Quero saber… | Documento |
|---|---|
| O que é o projeto e para quem é | [O que é o BusiForm](docs/o-que-e.md) |
| O que está feito e o que falta | [Estado dos requisitos](docs/estado-dos-requisitos.md) |
| O que cada perfil pode fazer | [Requisitos e permissões](docs/requisitos-e-permissoes.md) |
| Como instalar e como está organizado o código | [Plano técnico](docs/plano-tecnico.md) |
| Como se organizam os dados | [Modelo conceptual](docs/modelo-conceptual.md) |
| Como foi desenhado e como será avaliado | [Método, rastreabilidade e avaliação](docs/metodologia-e-avaliacao.md) |
