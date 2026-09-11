# Stylle Barbearia

Sistema interno para substituir a planilha de controle da barbearia: agenda, caixa, comissões, planos e fiado.

- `docs/negocio.md`: descoberta do negócio, decisões e MVP
- `docs/eda.md`: análise exploratória da planilha
- `supabase/migrations/`: schema do banco (Postgres + RLS por papel)
- `supabase/seed.sql`: carga inicial, **gerada** a partir da planilha
- `scripts/extrair_planilha.py`: extração e limpeza (`data/*.csv` e `seed.sql`)

## Regerar os dados da planilha

```bash
uv run scripts/extrair_planilha.py
```

O script confere os totais extraídos com as fórmulas da planilha e imprime a conferência.

## Banco no Supabase

Local (precisa de Docker):

```bash
supabase start
supabase db reset        # aplica as migrations e o seed.sql
```

Projeto na nuvem:

```bash
supabase login
supabase link --project-ref <ref-do-projeto>
supabase db push --include-seed
```

### Primeiro acesso

O RLS só libera dados para quem está em `profissionais` com `auth_user_id` preenchido. Depois de criar o usuário do Luan em Authentication, vincule-o no SQL Editor:

```sql
update profissionais set auth_user_id = '<uuid do usuário>' where nome = 'Luan';
```

Faça o mesmo para as atendentes e os barbeiros.

| Papel | Cadastros e regras | Operação (agenda, caixa, fiado...) |
|---|---|---|
| dono | lê e altera | lê, cria, edita e exclui |
| atendente, barbeiro | lê | lê, cria e edita |

## MCP do Supabase

Configurado em `.mcp.json`. Na primeira sessão do Claude Code, aprove o servidor e autentique com `/mcp`. Para limitar o acesso a um único projeto, troque a URL por `https://mcp.supabase.com/mcp?project_ref=<ref-do-projeto>`.
