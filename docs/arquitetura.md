# Stally's Barbearia — Mapa de dependências do schema

Acoplamento entre as tabelas, medido pelas chaves estrangeiras do schema real. A fonte é o
snapshot `app/database/schema/estrutura.sql`, que sai das migrations do Laravel rodadas num
Postgres limpo. Mudou migration: rode `composer db:schema` em `app/` e depois
`uv run scripts/mapa_dependencias.py` na raiz. `--conferir` falha se este arquivo estiver defasado.

<!-- inicio:mapa-gerado -->
Gerado por `scripts/mapa_dependencias.py` a partir de `backend/database/schema/estrutura.sql`. Não editar à mão.

**41 tabelas** · **3 views** · **52 dependências** (média de 1.3 por tabela).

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
  agenda -->|2| catalogo
  agenda -->|1| infra
  caixa -->|5| equipe
  caixa -->|7| catalogo
  caixa -->|6| agenda
  caixa -->|7| infra
```

**Matriz** — a linha depende da coluna. A diagonal é dependência interna à camada.

| Depende de → | Equipe e regras | Catálogo | Agenda | Caixa | Configuração | Infraestrutura do Laravel | Total sai |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Equipe e regras | **5** | · | · | · | · | 1 | 1 |
| Catálogo | · | **3** | · | · | · | · | 0 |
| Agenda | 2 | 2 | **4** | · | · | 1 | 5 |
| Caixa | 5 | 7 | 6 | **8** | · | 7 | 25 |
| Configuração | · | · | · | · | **0** | · | 0 |
| Infraestrutura do Laravel | · | · | · | · | · | **1** | 0 |

| Camada | Tabelas | Interno | Ce | Ca | I |
| --- | ---: | ---: | ---: | ---: | ---: |
| Equipe e regras | 6 | 5 | 1 | 7 | 0.12 |
| Catálogo | 5 | 3 | 0 | 9 | 0.00 |
| Agenda | 7 | 4 | 5 | 6 | 0.45 |
| Caixa | 12 | 8 | 25 | 0 | 1.00 |
| Configuração | 1 | 0 | 0 | 0 | — |
| Infraestrutura do Laravel | 10 | 1 | 0 | 9 | 0.00 |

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
    estilos_de_corte
    plano_servicos
    planos
    produtos
    servicos
  end
  subgraph agenda["Agenda"]
    agendamento_servicos
    agendamentos
    bloqueios_agenda
    clientes
    eventos_de_pagamento
    indicacoes
    pagamentos_do_link
  end
  subgraph caixa["Caixa"]
    assinatura_usos
    assinaturas
    atendimento_servicos
    atendimentos
    avaliacoes
    caixas
    despesas
    fechamentos_mensais
    fiados
    movimentos_expositor
    movimentos_loja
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
  agendamento_servicos --> agendamentos
  agendamento_servicos --> servicos
  agendamentos --> clientes
  agendamentos --> estilos_de_corte
  agendamentos --> profissionais
  assinatura_usos --> assinaturas
  assinatura_usos --> atendimentos
  assinatura_usos --> servicos
  assinaturas --> atendimentos
  assinaturas --> clientes
  assinaturas --> planos
  assinaturas --> profissionais
  atendimento_servicos --> atendimentos
  atendimento_servicos --> servicos
  atendimentos --> agendamentos
  atendimentos --> clientes
  atendimentos --> estilos_de_corte
  atendimentos --> profissionais
  atendimentos --> users
  avaliacoes --> clientes
  avaliacoes --> profissionais
  bloqueios_agenda --> profissionais
  caixas --> users
  despesas --> caixas
  despesas --> profissionais
  despesas --> users
  estilos_de_corte --> servicos
  fechamentos_mensais --> users
  fiados --> atendimentos
  fiados --> clientes
  fiados --> users
  horarios_trabalho --> profissionais
  indicacoes --> clientes
  indicacoes --> users
  metas --> profissionais
  movimentos_expositor --> produtos
  movimentos_expositor --> users
  movimentos_expositor --> vendas
  movimentos_loja --> produtos
  movimentos_loja --> users
  movimentos_loja --> vendas
  pagamentos_do_link --> agendamentos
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
| `estilos_de_corte` | `servico_id` | `servicos` | sim | protegida — impede apagar o destino |
| `plano_servicos` | `plano_id` | `planos` | sim | parte de — some junto |
| `plano_servicos` | `servico_id` | `servicos` | sim | parte de — some junto |
| `agendamento_servicos` | `agendamento_id` | `agendamentos` | sim | parte de — some junto |
| `agendamento_servicos` | `servico_id` | `servicos` | sim | protegida — impede apagar o destino |
| `agendamentos` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `agendamentos` | `estilo_de_corte_id` | `estilos_de_corte` | não | solta — o registro sobrevive sem ela |
| `agendamentos` | `profissional_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `bloqueios_agenda` | `profissional_id` | `profissionais` | sim | parte de — some junto |
| `indicacoes` | `cliente_id` | `clientes` | sim | parte de — some junto |
| `indicacoes` | `registrado_por` | `users` | não | solta — o registro sobrevive sem ela |
| `pagamentos_do_link` | `agendamento_id` | `agendamentos` | sim | protegida — impede apagar o destino |
| `assinatura_usos` | `assinatura_id` | `assinaturas` | sim | parte de — some junto |
| `assinatura_usos` | `atendimento_id` | `atendimentos` | não | solta — o registro sobrevive sem ela |
| `assinatura_usos` | `servico_id` | `servicos` | não | solta — o registro sobrevive sem ela |
| `assinaturas` | `cliente_id` | `clientes` | sim | protegida — impede apagar o destino |
| `assinaturas` | `plano_id` | `planos` | sim | protegida — impede apagar o destino |
| `assinaturas` | `sobrancelha_atendimento_id` | `atendimentos` | não | solta — o registro sobrevive sem ela |
| `assinaturas` | `vendedor_id` | `profissionais` | não | protegida — impede apagar o destino |
| `atendimento_servicos` | `atendimento_id` | `atendimentos` | sim | parte de — some junto |
| `atendimento_servicos` | `servico_id` | `servicos` | sim | protegida — impede apagar o destino |
| `atendimentos` | `agendamento_id` | `agendamentos` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `alterado_por` | `users` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `estilo_de_corte_id` | `estilos_de_corte` | não | solta — o registro sobrevive sem ela |
| `atendimentos` | `profissional_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `avaliacoes` | `atendente_id` | `profissionais` | sim | protegida — impede apagar o destino |
| `avaliacoes` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `caixas` | `aberto_por` | `users` | sim | protegida — impede apagar o destino |
| `caixas` | `fechado_por` | `users` | não | protegida — impede apagar o destino |
| `despesas` | `caixa_id` | `caixas` | não | solta — o registro sobrevive sem ela |
| `despesas` | `profissional_id` | `profissionais` | não | protegida — impede apagar o destino |
| `despesas` | `registrado_por` | `users` | não | protegida — impede apagar o destino |
| `fechamentos_mensais` | `fechado_por` | `users` | sim | protegida — impede apagar o destino |
| `fiados` | `atendimento_id` | `atendimentos` | não | protegida — impede apagar o destino |
| `fiados` | `cliente_id` | `clientes` | sim | protegida — impede apagar o destino |
| `fiados` | `quitado_por` | `users` | não | solta — o registro sobrevive sem ela |
| `movimentos_expositor` | `produto_id` | `produtos` | sim | protegida — impede apagar o destino |
| `movimentos_expositor` | `registrado_por` | `users` | não | protegida — impede apagar o destino |
| `movimentos_expositor` | `venda_id` | `vendas` | não | solta — o registro sobrevive sem ela |
| `movimentos_loja` | `produto_id` | `produtos` | sim | protegida — impede apagar o destino |
| `movimentos_loja` | `registrado_por` | `users` | não | solta — o registro sobrevive sem ela |
| `movimentos_loja` | `venda_id` | `vendas` | não | solta — o registro sobrevive sem ela |
| `vendas` | `cliente_id` | `clientes` | não | solta — o registro sobrevive sem ela |
| `vendas` | `produto_id` | `produtos` | sim | protegida — impede apagar o destino |
| `vendas` | `vendedor_id` | `profissionais` | não | protegida — impede apagar o destino |
| `passkeys` | `user_id` | `users` | sim | parte de — some junto |

## 4. Placar por tabela

`Ce` = de quantas depende · `Ca` = quantas dependem dela · `I` = Ce/(Ce+Ca), de **0 (alicerce)** a **1 (folha)** · `nível` = profundidade · `↓`/`↑` = alcance transitivo para baixo e para cima.

| Tabela | Camada | Ce | Ca | I | Nível | ↓ | ↑ |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| `profissionais` | Equipe e regras | 1 | 11 | 0.08 | 1 | 1 | 19 |
| `users` | Infraestrutura do Laravel | 0 | 10 | 0.00 | 0 | 0 | 24 |
| `clientes` | Agenda | 0 | 7 | 0.00 | 0 | 0 | 13 |
| `servicos` | Catálogo | 0 | 5 | 0.00 | 0 | 0 | 10 |
| `atendimentos` | Caixa | 5 | 4 | 0.56 | 3 | 6 | 4 |
| `produtos` | Catálogo | 0 | 3 | 0.00 | 0 | 0 | 3 |
| `agendamentos` | Agenda | 3 | 3 | 0.50 | 2 | 5 | 7 |
| `planos` | Catálogo | 0 | 2 | 0.00 | 0 | 0 | 3 |
| `estilos_de_corte` | Catálogo | 1 | 2 | 0.33 | 1 | 1 | 8 |
| `vendas` | Caixa | 3 | 2 | 0.60 | 2 | 4 | 2 |
| `caixas` | Caixa | 1 | 1 | 0.50 | 1 | 1 | 1 |
| `regras_comissao` | Equipe e regras | 1 | 1 | 0.50 | 2 | 2 | 1 |
| `assinaturas` | Caixa | 4 | 1 | 0.80 | 4 | 8 | 1 |
| `cache` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `cache_locks` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `configuracoes` | Configuração | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `eventos_de_pagamento` | Agenda | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `failed_jobs` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `job_batches` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `jobs` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `migrations` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `password_reset_tokens` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `sessions` | Infraestrutura do Laravel | 0 | 0 | 0.00 | 0 | 0 | 0 |
| `agendamento_servicos` | Agenda | 2 | 0 | 1.00 | 3 | 6 | 0 |
| `assinatura_usos` | Caixa | 3 | 0 | 1.00 | 5 | 9 | 0 |
| `atendimento_servicos` | Caixa | 2 | 0 | 1.00 | 4 | 7 | 0 |
| `avaliacoes` | Caixa | 2 | 0 | 1.00 | 2 | 3 | 0 |
| `bloqueios_agenda` | Agenda | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `despesas` | Caixa | 3 | 0 | 1.00 | 2 | 3 | 0 |
| `fechamentos_mensais` | Caixa | 1 | 0 | 1.00 | 1 | 1 | 0 |
| `fiados` | Caixa | 3 | 0 | 1.00 | 4 | 7 | 0 |
| `horarios_trabalho` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `indicacoes` | Agenda | 2 | 0 | 1.00 | 1 | 2 | 0 |
| `metas` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `movimentos_expositor` | Caixa | 3 | 0 | 1.00 | 3 | 5 | 0 |
| `movimentos_loja` | Caixa | 3 | 0 | 1.00 | 3 | 5 | 0 |
| `pagamentos_do_link` | Agenda | 1 | 0 | 1.00 | 3 | 6 | 0 |
| `passkeys` | Infraestrutura do Laravel | 1 | 0 | 1.00 | 1 | 1 | 0 |
| `plano_servicos` | Catálogo | 2 | 0 | 1.00 | 1 | 2 | 0 |
| `regras_bonus` | Equipe e regras | 1 | 0 | 1.00 | 2 | 2 | 0 |
| `regras_comissao_faixas` | Equipe e regras | 1 | 0 | 1.00 | 3 | 3 | 0 |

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
