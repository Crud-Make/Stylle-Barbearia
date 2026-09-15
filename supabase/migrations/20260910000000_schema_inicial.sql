-- Stally's Barbearia — schema inicial.
-- Substitui a planilha de controle; o porquê de cada tabela está em docs/negocio.md e docs/eda.md.
-- Regras de negócio (comissão, metas, bônus) são dados configuráveis, não código.

create extension if not exists btree_gist with schema extensions;

-- Tipos ------------------------------------------------------------------------

create type papel as enum ('dono', 'atendente', 'barbeiro');
create type forma_pagamento as enum ('pix', 'dinheiro', 'cartao');
create type categoria_servico as enum ('comum', 'extra', 'combo');
create type tipo_produto as enum ('revenda', 'expositor');
create type periodo as enum ('semanal', 'mensal');
create type status_agendamento as enum ('agendado', 'atendido', 'faltou', 'cancelado');

-- Equipe e regras ----------------------------------------------------------------

create table profissionais (
  id uuid primary key default gen_random_uuid(),
  nome text not null,
  papel papel not null,
  faz_atendimento boolean not null default false, -- dono e barbeiros atendem; atendentes não
  nivel smallint check (nivel between 1 and 3),
  ativo boolean not null default true,
  auth_user_id uuid unique references auth.users (id) on delete set null,
  criado_em timestamptz not null default now()
);

create table horarios_trabalho (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid not null references profissionais on delete cascade,
  dia_semana smallint not null check (dia_semana between 0 and 6), -- 0 = domingo, como extract(dow)
  inicio time not null,
  fim time not null,
  almoco_inicio time,
  almoco_fim time,
  unique (profissional_id, dia_semana),
  check (fim > inicio),
  check ((almoco_inicio is null) = (almoco_fim is null)),
  check (almoco_fim > almoco_inicio)
);

-- Percentual sobre o faturamento em serviços. A faixa aplicada é a de maior
-- "a_partir_de" que o total de atendimentos do período alcança.
create table regras_comissao (
  profissional_id uuid primary key references profissionais on delete cascade,
  periodo periodo not null default 'semanal'
);

create table regras_comissao_faixas (
  profissional_id uuid not null references regras_comissao on delete cascade,
  a_partir_de integer not null default 0 check (a_partir_de >= 0),
  percentual numeric(5, 2) not null check (percentual between 0 and 100),
  primary key (profissional_id, a_partir_de)
);

create table metas (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid references profissionais on delete cascade, -- null = meta da barbearia
  periodo periodo not null,
  atendimentos integer not null check (atendimentos > 0),
  unique nulls not distinct (profissional_id, periodo)
);

create table regras_bonus (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid not null references profissionais on delete cascade,
  periodo periodo not null default 'semanal',
  valor numeric(10, 2) not null check (valor > 0),
  min_atendimentos integer not null default 0,
  min_produtos integer not null default 0,
  min_combos integer not null default 0,
  min_extras integer not null default 0,
  ativo boolean not null default false -- regra ainda não confirmada pelo dono
);

-- Catálogo ------------------------------------------------------------------------

create table servicos (
  id uuid primary key default gen_random_uuid(),
  nome text not null unique,
  categoria categoria_servico not null,
  preco numeric(10, 2) not null check (preco >= 0),
  duracao_min integer not null check (duracao_min > 0),
  ativo boolean not null default true
);

create table produtos (
  id uuid primary key default gen_random_uuid(),
  nome text not null unique,
  tipo tipo_produto not null,
  preco numeric(10, 2) not null check (preco >= 0),
  comissao_percentual numeric(5, 2) check (comissao_percentual between 0 and 100), -- sugestão na venda
  ativo boolean not null default true
);

create table planos (
  id uuid primary key default gen_random_uuid(),
  nome text not null unique,
  preco numeric(10, 2) not null check (preco >= 0),
  quantidade_usos integer not null check (quantidade_usos > 0),
  validade_dias integer not null check (validade_dias > 0),
  ativo boolean not null default true
);

create table plano_servicos (
  plano_id uuid not null references planos on delete cascade,
  servico_id uuid not null references servicos on delete cascade,
  primary key (plano_id, servico_id)
);

-- Clientes e agenda ---------------------------------------------------------------

create table clientes (
  id uuid primary key default gen_random_uuid(),
  nome text not null, -- não é único: pode haver dois "Daniel"
  telefone text,
  observacao text,
  criado_em timestamptz not null default now()
);

create index clientes_nome_idx on clientes (lower(nome));

create table agendamentos (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid not null references profissionais,
  cliente_id uuid references clientes on delete set null,
  inicio timestamptz not null,
  fim timestamptz not null,
  status status_agendamento not null default 'agendado',
  observacao text,
  criado_em timestamptz not null default now(),
  check (fim > inicio),
  -- Impede dois horários sobrepostos para o mesmo barbeiro.
  constraint agendamentos_sem_conflito exclude using gist (
    profissional_id with =,
    tstzrange(inicio, fim) with &&
  ) where (status in ('agendado', 'atendido'))
);

create index agendamentos_inicio_idx on agendamentos (inicio);

create table bloqueios_agenda (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid not null references profissionais on delete cascade,
  inicio timestamptz not null,
  fim timestamptz not null,
  motivo text,
  check (fim > inicio)
);

-- Caixa -----------------------------------------------------------------------------

create table atendimentos (
  id uuid primary key default gen_random_uuid(),
  agendamento_id uuid unique references agendamentos on delete set null,
  profissional_id uuid not null references profissionais,
  cliente_id uuid references clientes on delete set null,
  data date not null default current_date,
  hora time,
  valor numeric(10, 2) not null check (valor >= 0), -- total cobrado pelos serviços
  forma_pagamento forma_pagamento, -- null quando o corte sai de um plano
  caixinha numeric(10, 2) not null default 0 check (caixinha >= 0),
  observacao text,
  criado_em timestamptz not null default now()
);

create index atendimentos_profissional_data_idx on atendimentos (profissional_id, data);
create index atendimentos_data_idx on atendimentos (data);

create table atendimento_servicos (
  atendimento_id uuid not null references atendimentos on delete cascade,
  servico_id uuid not null references servicos,
  preco numeric(10, 2) not null check (preco >= 0), -- preço cobrado, pode diferir da tabela
  primary key (atendimento_id, servico_id)
);

create table vendas (
  id uuid primary key default gen_random_uuid(),
  produto_id uuid not null references produtos,
  vendedor_id uuid references profissionais, -- null no expositor
  cliente_id uuid references clientes on delete set null,
  data date not null default current_date,
  quantidade integer not null default 1 check (quantidade > 0),
  valor_total numeric(10, 2) not null check (valor_total >= 0),
  comissao_valor numeric(10, 2) not null default 0 check (comissao_valor >= 0),
  forma_pagamento forma_pagamento,
  observacao text,
  criado_em timestamptz not null default now()
);

create index vendas_data_idx on vendas (data);
create index vendas_vendedor_data_idx on vendas (vendedor_id, data);

create table assinaturas (
  id uuid primary key default gen_random_uuid(),
  plano_id uuid not null references planos,
  cliente_id uuid not null references clientes,
  vendedor_id uuid references profissionais,
  inicio date not null,
  fim date not null,
  valor_pago numeric(10, 2) not null check (valor_pago >= 0),
  forma_pagamento forma_pagamento,
  observacao text,
  criado_em timestamptz not null default now(),
  check (fim >= inicio)
);

create table assinatura_usos (
  id uuid primary key default gen_random_uuid(),
  assinatura_id uuid not null references assinaturas on delete cascade,
  data date not null default current_date,
  atendimento_id uuid unique references atendimentos on delete set null
);

create index assinatura_usos_assinatura_idx on assinatura_usos (assinatura_id);

create table fiados (
  id uuid primary key default gen_random_uuid(),
  cliente_id uuid not null references clientes,
  valor numeric(10, 2) not null check (valor > 0),
  data date not null default current_date,
  descricao text,
  quitado_em date,
  forma_pagamento_quitacao forma_pagamento,
  criado_em timestamptz not null default now()
);

create index fiados_abertos_idx on fiados (cliente_id) where quitado_em is null;

create table despesas (
  id uuid primary key default gen_random_uuid(),
  profissional_id uuid references profissionais, -- null = despesa da barbearia
  data date not null default current_date,
  valor numeric(10, 2) not null check (valor > 0),
  descricao text,
  descontar_da_comissao boolean not null default false,
  criado_em timestamptz not null default now()
);

create table avaliacoes (
  id uuid primary key default gen_random_uuid(),
  atendente_id uuid not null references profissionais,
  cliente_id uuid references clientes on delete set null,
  data date not null default current_date,
  criado_em timestamptz not null default now()
);

create table configuracoes (
  chave text primary key,
  valor jsonb not null
);

-- Views -----------------------------------------------------------------------------

-- Produção e comissão por profissional em cada período da sua regra (semana ou mês).
create view v_comissoes with (security_invoker = true) as
with producao as (
  select
    a.profissional_id,
    coalesce(r.periodo, 'semanal') as periodo,
    date_trunc(
      case when r.periodo = 'mensal' then 'month' else 'week' end,
      a.data::timestamp
    )::date as periodo_inicio,
    count(*) as atendimentos,
    sum(a.valor) as faturamento_servicos,
    sum(a.caixinha) as caixinha
  from atendimentos a
  left join regras_comissao r using (profissional_id)
  group by 1, 2, 3
)
select
  p.id as profissional_id,
  p.nome,
  x.periodo,
  x.periodo_inicio,
  x.atendimentos,
  x.faturamento_servicos,
  f.percentual as comissao_percentual,
  round(x.faturamento_servicos * coalesce(f.percentual, 0) / 100, 2) as comissao_servicos,
  coalesce(v.vendas_produtos, 0) as vendas_produtos,
  coalesce(v.comissao_produtos, 0) as comissao_produtos,
  x.caixinha,
  coalesce(d.descontos, 0) as descontos,
  round(x.faturamento_servicos * coalesce(f.percentual, 0) / 100, 2)
    + coalesce(v.comissao_produtos, 0) + x.caixinha - coalesce(d.descontos, 0) as total_a_receber
from producao x
join profissionais p on p.id = x.profissional_id
left join lateral (
  select fx.percentual
  from regras_comissao_faixas fx
  where fx.profissional_id = x.profissional_id and fx.a_partir_de <= x.atendimentos
  order by fx.a_partir_de desc
  limit 1
) f on true
left join lateral (
  select sum(vd.valor_total) as vendas_produtos, sum(vd.comissao_valor) as comissao_produtos
  from vendas vd
  where vd.vendedor_id = x.profissional_id
    and date_trunc(case when x.periodo = 'mensal' then 'month' else 'week' end, vd.data::timestamp)::date
      = x.periodo_inicio
) v on true
left join lateral (
  select sum(de.valor) as descontos
  from despesas de
  where de.profissional_id = x.profissional_id
    and de.descontar_da_comissao
    and date_trunc(case when x.periodo = 'mensal' then 'month' else 'week' end, de.data::timestamp)::date
      = x.periodo_inicio
) d on true;

create view v_assinaturas with (security_invoker = true) as
select
  s.id,
  s.cliente_id,
  c.nome as cliente,
  pl.nome as plano,
  s.inicio,
  s.fim,
  pl.quantidade_usos,
  count(u.id) as usos,
  pl.quantidade_usos - count(u.id) as usos_restantes,
  count(u.id) filter (where u.data > s.fim) as usos_fora_da_validade,
  case
    when count(u.id) >= pl.quantidade_usos then 'esgotada'
    when current_date > s.fim then 'vencida'
    else 'ativa'
  end as situacao
from assinaturas s
join planos pl on pl.id = s.plano_id
join clientes c on c.id = s.cliente_id
left join assinatura_usos u on u.assinatura_id = s.id
group by s.id, c.id, pl.id;

create view v_fiados_abertos with (security_invoker = true) as
select c.id as cliente_id, c.nome as cliente, count(*) as lancamentos, sum(f.valor) as total, min(f.data) as desde
from fiados f
join clientes c on c.id = f.cliente_id
where f.quitado_em is null
group by c.id;

-- Acesso (RLS) ------------------------------------------------------------------------
-- Só quem está em "profissionais" com auth_user_id vinculado acessa algo.
-- Cadastros e regras: a equipe lê, só o dono altera.
-- Operação do dia a dia: a equipe lê, cria e edita; só o dono exclui.

create function public.papel_atual() returns public.papel
language sql stable security definer set search_path = ''
as $$
  select papel from public.profissionais where auth_user_id = auth.uid() and ativo
$$;

create function public.eh_equipe() returns boolean
language sql stable security definer set search_path = ''
as $$ select public.papel_atual() is not null $$;

create function public.eh_dono() returns boolean
language sql stable security definer set search_path = ''
as $$ select coalesce(public.papel_atual() = 'dono', false) $$;

do $$
declare
  t text;
begin
  foreach t in array array[
    'profissionais', 'horarios_trabalho', 'regras_comissao', 'regras_comissao_faixas', 'metas',
    'regras_bonus', 'servicos', 'produtos', 'planos', 'plano_servicos', 'configuracoes'
  ] loop
    execute format('alter table public.%I enable row level security', t);
    execute format('create policy "equipe lê" on public.%I for select to authenticated using (public.eh_equipe())', t);
    execute format('create policy "dono gerencia" on public.%I for all to authenticated using (public.eh_dono()) with check (public.eh_dono())', t);
  end loop;

  foreach t in array array[
    'clientes', 'agendamentos', 'bloqueios_agenda', 'atendimentos', 'atendimento_servicos', 'vendas',
    'assinaturas', 'assinatura_usos', 'fiados', 'despesas', 'avaliacoes'
  ] loop
    execute format('alter table public.%I enable row level security', t);
    execute format('create policy "equipe lê" on public.%I for select to authenticated using (public.eh_equipe())', t);
    execute format('create policy "equipe registra" on public.%I for insert to authenticated with check (public.eh_equipe())', t);
    execute format('create policy "equipe edita" on public.%I for update to authenticated using (public.eh_equipe()) with check (public.eh_equipe())', t);
    execute format('create policy "dono exclui" on public.%I for delete to authenticated using (public.eh_dono())', t);
  end loop;
end
$$;
