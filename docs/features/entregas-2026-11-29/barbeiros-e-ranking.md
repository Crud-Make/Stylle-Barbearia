# Produtos vendidos por barbeiro e ranking de produtos

## Tela do barbeiro (Barbeiros → barbeiro)
- "Agenda do mês" saiu; no lugar, **🧴 Produtos vendidos no mês**: cada produto com unidades e total.
- Clicar num produto abre as vendas dele: dia, cliente ("Sem cadastro" quando não tem), unidades e valor.
- O valor (total e de cada venda) some para quem não pode ver o faturamento do barbeiro (`ProfissionalPolicy::verFaturamento`).
- Conta só produto de **revenda**; bebida do expositor fica de fora.

Código: `ProdutosVendidosQuery`, `ProdutoVendidoData`, `VendaDoBarbeiroData`, `MesDoBarbeiroData`; tela `components/barbeiros/produtos-vendidos.tsx`. Teste: `tests/Feature/Barbeiros/BarbeirosTest.php`.

## Ranking
- Novo pódio **🧴 Quem mais vendeu produto**, por unidades de revenda no mês (expositor não conta). Empate divide a posição.

Código: `RankingDosBarbeirosQuery::produtosPorBarbeiro`, `RankingDosBarbeirosData::$produtos`; tela `pages/barbeiros/ranking.tsx`. Teste: `tests/Feature/Queries/Cadastros/RankingDosBarbeirosQueryTest.php`.
