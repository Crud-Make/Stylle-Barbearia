# Bebidas do expositor à parte

"Bebida" é venda de produto do tipo `expositor` (`TipoProduto::Expositor`). "Produto" é revenda da loja.

## Caixa
- Entradas do dia: a coluna Vendas virou **Produtos** (loja e combos) e **Bebidas**.
- **🔒 Fechar o caixa** mostra "🥤 N bebidas vendidas hoje".
- Total, faturamento e lucro do dia não mudaram. O caixa segue em no máximo 7 consultas (as bebidas vêm na mesma consulta das vendas).

Código: `CaixaDoDiaQuery` (colunas `bebida_quantidade`/`bebida_valor`), `EntradaPorFormaData::$bebidasCentavos`, `CaixaDoDiaData::$bebidasVendidas`; telas `components/caixa/entradas-do-dia.tsx`, `linha-a-parte.tsx`, `fechar-caixa.tsx`. Teste: `tests/Feature/Caixa/CaixaTest.php`.

## Painel do dia
- **🙏 Caixinha saiu do painel** (continua no Meu painel do barbeiro, que é o ganho dele).
- No lugar, **🥤 Bebidas**: unidades e valor no expositor, com um copo de água animado que enche conforme as bebidas do dia (cheio com 20, escala fixa porque o expositor não tem meta).
- **🧴 Produtos vendidos** conta só a loja.
- Quem não vê valores (atendente, barbeiro) vê só as quantidades.

Código: `ResumoDoDiaQuery`, `IndicadoresDaBarbeariaData` (`bebidasQuantidade`, `bebidasCentavos`; sem `caixinhaCentavos`); telas `components/painel/indicadores-do-dia.tsx`, `cartao-de-bebidas.tsx`, `copo-de-agua.tsx`, `cartao-de-vendidos.tsx`; animações `onda` e `bolha` em `app.css`. Testes: `tests/Feature/Painel/PainelControllerTest.php`, `tests/Feature/Queries/Painel/ResumoDoDiaQueryTest.php`.
