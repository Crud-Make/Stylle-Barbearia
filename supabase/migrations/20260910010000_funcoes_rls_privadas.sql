-- Tira as funções usadas pelo RLS do schema public, que a API expõe em /rest/v1/rpc.
-- As policies referenciam as funções pelo OID: mover de schema e recriar com
-- "create or replace" mantém todas funcionando.

create schema if not exists private;

alter function public.papel_atual() set schema private;
alter function public.eh_equipe() set schema private;
alter function public.eh_dono() set schema private;

create or replace function private.eh_equipe() returns boolean
language sql stable security definer set search_path = ''
as $$ select private.papel_atual() is not null $$;

create or replace function private.eh_dono() returns boolean
language sql stable security definer set search_path = ''
as $$ select coalesce(private.papel_atual() = 'dono', false) $$;

revoke all on function private.papel_atual(), private.eh_equipe(), private.eh_dono() from public, anon;
grant usage on schema private to authenticated;
grant execute on function private.papel_atual(), private.eh_equipe(), private.eh_dono() to authenticated;
