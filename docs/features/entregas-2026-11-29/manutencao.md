# Avisos de atualização, gate e ambiente

## Avisos de atualização para quem usa o sistema
- `frontend/src/lib/novidades.ts`: cada entrega ganha uma linha no topo (id `AAAA-MM-DD-assunto`). Quem abre o sistema vê cada uma uma vez, como aviso "Atualização" (toast no `app-layout`).
- As entregas de 29/11 foram registradas (#87, #88).

## Gate
- Formatados `lista-de-planos.tsx`, `busca.ts` e `novidades.ts`, que quebravam o `vp check` (#79).
- `phpunit.xml` com `memory_limit` 512M: o teste de arquitetura derrubava o PHP com 128M (#79).
- `entradas-do-dia.tsx` voltou a ter menos de 150 linhas (`LinhaAParte` em arquivo próprio, #82).

## Ambiente local (fora do git)
- Testes de Redis (`RedisTest`, 5) falham nesta máquina por falta da extensão `redis` do PHP.
- Para subir a memória do PHP local: `sudo sed -i 's/^memory_limit = .*/memory_limit = 512M/' /etc/php/php.ini`.
- Wayfinder no lugar certo: `php artisan wayfinder:generate --with-form --path=../frontend/src` (sem `--path` ele gera em `backend/resources/js`).

## Deploy
- Merge na `main` dispara deploy de produção na Vercel nos dois projetos (`stallys-barbearia` e `stallys-barbeiros`). Cada branch enviada também gera preview, e a fila monta um por vez.
