# Stally's Barbearia — Mapa de dependências do schema

Acoplamento entre as tabelas, medido pelas chaves estrangeiras do schema real. A fonte é o
snapshot `app/database/schema/estrutura.sql`, que sai das migrations do Laravel rodadas num
Postgres limpo. Mudou migration: rode `composer db:schema` em `app/` e depois
`uv run scripts/mapa_dependencias.py` na raiz. `--conferir` falha se este arquivo estiver defasado.

<!-- inicio:mapa-gerado -->
Gerado por `scripts/mapa_dependencias.py` a partir de `backend/database/schema/estrutura.sql`. Não editar à mão.

**32 tabelas** · **3 views** · **29 dependências** (média de 0.9 por tabela).

## 1. Acoplamento entre camadas

Quanto uma parte do sistema depende de outra, contando só as chaves estrangeiras que **cruzam a fronteira**. O número na seta é a quantidade de dependências.

```mermaid
flowchart LR
  equipe["Equipe e regras"]
  catalogo["Catálogo"]
  agenda["Agenda"]
  caixa["Caixa"]
  config["Configuração"]
  infra["Infraestrutura do Laravel"]
  equipe -->|1| infra
  agenda -->|2| equipe
  caixa -->|5| equipe
  caixa -->|3| catalogo
  caixa -->|6| agenda
```

**Matriz** — a linha depende da coluna. A diagonal é dependência interna à camada.

| Depende de → | Equipe e regras | Catálogo | Agenda | Caixa | Configuração | Infraestrutura do Laravel | Total sai |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Equipe e regras | **5** | · | · | · | · | 1 | 1 |
| Catálogo | · | **2** | · | · | · | · | 0 |
| Agenda | 2 | · | **1** | · | · | · | 2 |
| Caixa | 5 | 3 | 6 | **3** | · | · | 14 |
| Configuração | · | · | · | · | **0** | · | 0 |
| Infraestrutura do Laravel | · | · | · | · | · | **1** | 0 |

| Camada | Tabelas | Interno | Ce | Ca | I |
| --- | ---: | ---: | ---: | ---: | ---: |
| Equipe e regras | 6 | 5 | 1 | 7 | 0.12 |
| Catálogo | 4 | 2 | 0 | 3 | 0.00 |
| Agenda | 3 | 1 | 2 | 6 | 0.25 |
| Caixa | 8 | 3 | 14 | 0 | 1.00 |
| Configuração | 1 | 0 | 0 | 0 | — |
| Infraestrutura do Laravel | 10 | 1 | 0 | 1 | 0.00 |

## 2. Mapa das tabelas

```mermaid
flowchart TD
  subgraph equipe["Equipe e regras"]
    horarios_trabalho
    metas
    profissionais
    regras_bonus
    regras_comissao
    regras_comissao_faixas
  end
  subgraph catalogo["Catálogo"]
    plano_servicos
    planos
    produtos
    servicos
  end
  subgraph agenda["Agenda"]
    agendamentos
    bloqueios_agenda
    clientes
  end
  subgraph caixa["Caixa"]
    assinatura_usos
    assinaturas
    atendimento_servicos
    atendimentos
    avaliacoes
    despesas
    fiados
    vendas
  end
  subgraph config["Configuração"]
    configuracoes
  end
  subgraph infra["Infraestrutura do Laravel"]
    cache
    cache_locks
    failed_jobs
    job_batches
    jobs
    migrations
    passkeys
    password_reset_tokens
    sessions
    users
  end
  agendamentos --> clientes
  agendamentos --> profissionais
  assinatura_usos --> assinaturas
  assinatura_usos --> atendimentos
  assinaturas --> clientes
  assinaturas --> planos
  assinaturas --> profissionais
  atendimento_servicos --> atendimentos
  atendimento_servicos --> servicos
  atendimentos --> agendamentos
  atendimentos --> clientes
  atendimentos --> profissionais
  avaliacoes --> clientes
  avaliacoes --> profissionais
  bloqueios_agenda --> profissionais
  despesas --> profissionais
  fiados --> clientes
  horarios_trabalho --> profissionais
  metas --> profissionais
  passkeys --> users
  plano_servicos --> planos
  plano_servicos --> servicos
  profissionais --> users
  regras_bonus --> profissionais
  regras_comissao --> profissionais
  regras_comissao_faixas --> regras_comissao
  vendas --> clientes
  vendas --> produtos
  vendas --> profissionais
```

## 3. Onde cada parte se conecta

Cada chave estrangeira do schema: por qual coluna a ligação passa, se ela é obrigatória e o que acontece com o registro quando o destino é apagado.

| De | Coluna | Para | Obrigatória | Natureza do vínculo |
| --- | --- | --- | --- | --- |
| `horarios_trabalho` | `profissional_id` | `profissionais` | sim | parte de — some junto |
| `metas` | `profissional_id` | `profissionais` | não | parte de — some junto |
| `profissionais` | `user_id` | `users` | não | solta — o registro sobrevive sem ela |
| `regras_bonus` | `profissional_id` | `profissionais` | sim | parte de — some junto |
| `regras_comissao` | `profissional_id` | `profissionais` | sim | parte de — some junto |
| `regras_comissao_faixas` | `profissional_id` | `regras_comissao` | sim | parte de — some junto |
| `plano_servicos` | `plano_id` | `planos` | sim | parte de — some junto |
| `plano_servicos` | `servico_id` | `servicos` | sim | parte de — some junto |
| `agendamentos` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `agendamentos` | `profissional_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `bloqueios_agenda` | `profissional_id` | `profissionais` | sim | parte de — some junto |
| `assinatura_usos` | `assinatura_id` | `assinaturas` | sim | parte de — some junto |
| `assinatura_usos` | `atendimento_id` | `atendimentos` | não | solta — o registro sobrevive sem ela |
| `assinaturas` | `cliente_id` | `clientes` | sim | protegida — impede apagar o destino |
| `assinaturas` | `plano_id` | `planos` | sim | protegida — impede apagar o destino |
| `assinaturas` | `vendedor_id` | `profissionais` | não | protegida — impede apagar o destino |
| `atendimento_servicos` | `atendimento_id` | `atendimentos` | sim | parte de — some junto |
| `atendimento_servicos` | `servico_id` | `servicos` | sim | protegida — impede apagar o destino |
| `atendimentos` | `agendamento_id` | `agendamentos` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `profissional_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `avaliacoes` | `atendente_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `avaliacoes` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `despesas` | `profissional_id` | `profissionais` | não | protegida — impede apagar o destino |
| `fiados` | `cliente_id` | `clientes` | sim | protegida — impede apagar o destino |
| `vendas` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `vendas` | `produto_id` | `produtos` | sim | protegida — impede apagar o destino |
| `vendas` | `vendedor_id` | `profissionais` | não | protegida — impede apagar o destino |
| `passkeys` | `user_id` | `users` | sim | parte de — some junto |

## 4. Placar por tabela

`Ce` = de quantas depende · `Ca` = quantas dependem dela · `I` = Ce/(Ce+Ca), de **0 (alicerce)** a **1 (folha)** · `nível` = profundidade · `↓`/`↑` = alcance transitivo para baixo e para cima.

| Tabela | Camada | Ce | Ca | I | Nível | ↓ | ↑ |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| `profissionais` | Equipe e regras | 1 | 11 | 0.08 | 1 | 1 | 14 |
| `clientes` | Agenda | 0 | 6 | 0.00 | 0 | 0 | 8 |
| `planos` | Catálogo | 0 | 2 | 0.00 | 0 | 0 | 3 |
| `servicos` | Catálogo | 0 | 2 | 0.00 | 0 | 0 | 2 |
| `users` | Infraestrutura do Laravel | 0 | 2 | 0.00 | 0 | 0 | 16 |
| `atendimentos` | Caixa | 3 | 2 | 0.60 | 3 | 4 | 2 |
| `produtos` | Catálogo | 0 | 1 | 0.00 | 0 | 0 | 1 |
| `regras_comissao` | Equipe e regras | 1 | 1 | 0.50 | 2 | 2 | 1 |
| `agendamentos` | Agenda | 2 | 1 | 0.67 | 2 | 3 | 3 |
| `assinaturas` | Caixa | 3 | 1 | 0.75 | 2 | 4 | 1 |
| `cache` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `cache_locks` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `configuracoes` | Configuração | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `failed_jobs` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `job_batches` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `jobs` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `migrations` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `password_reset_tokens` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `sessions` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `assinatura_usos` | Caixa | 2 | 0 | 1.00 | 4 | 7 | 0 |
| `atendimento_servicos` | Caixa | 2 | 0 | 1.00 | 4 | 6 | 0 |
| `avaliacoes` | Caixa | 2 | 0 | 1.00 | 2 | 3 | 0 |
| `bloqueios_agenda` | Agenda | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `despesas` | Caixa | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `fiados` | Caixa | 1 | 0 | 1.00 | 1 | 1 | 0 |
| `horarios_trabalho` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `metas` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `passkeys` | Infraestrutura do Laravel | 1 | 0 | 1.00 | 1 | 1 | 0 |
| `plano_servicos` | Catálogo | 2 | 0 | 1.00 | 1 | 2 | 0 |
| `regras_bonus` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `regras_comissao_faixas` | Equipe e regras | 1 | 0 | 1.00 | 3 | 3 | 0 |
| `vendas` | Caixa | 3 | 0 | 1.00 | 2 | 4 | 0 |

## 5. Views

Nada no banco depende de uma view, mas cada uma concentra leitura: mexer numa tabela de origem quebra a view em silêncio.

```mermaid
flowchart LR
  assinatura_usos --> v_assinaturas
  assinaturas --> v_assinaturas
  clientes --> v_assinaturas
  planos --> v_assinaturas
  atendimentos --> v_comissoes
  despesas --> v_comissoes
  profissionais --> v_comissoes
  regras_comissao --> v_comissoes
  regras_comissao_faixas --> v_comissoes
  vendas --> v_comissoes
  clientes --> v_fiados_abertos
  fiados --> v_fiados_abertos
```

| View | Lê de | Tabelas |
| --- | ---: | --- |
| `v_assinaturas` | 4 | `assinatura_usos`, `assinaturas`, `clientes`, `planos` |
| `v_comissoes` | 6 | `atendimentos`, `despesas`, `profissionais`, `regras_comissao`, `regras_comissao_faixas`, `vendas` |
| `v_fiados_abertos` | 2 | `clientes`, `fiados` |
<!-- fim:mapa-gerado -->
