-- Schema próprio para as tabelas de infraestrutura do Laravel: users, sessions,
-- cache, jobs, passkeys e a migrations do próprio framework.
--
-- Por que não no `public`: a Data API expõe os schemas listados em config.toml
-- (`public`, `graphql_public`). Tabela do Laravel no `public` sairia publicada em
-- /rest/v1/ sem nenhuma policy, já que o RLS deste projeto cobre só o domínio.
-- Um schema fora daquela lista não é alcançável pela API, sem depender de RLS.
--
-- O Laravel conecta com search_path='laravel,public': migra para cá e enxerga o
-- domínio no `public` sem prefixo.

create schema if not exists laravel;

-- Os papéis da Data API não têm o que fazer aqui.
revoke all on schema laravel from anon, authenticated;

alter default privileges in schema laravel
  revoke all on tables from anon, authenticated;
