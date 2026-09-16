# Stally's Barbearia — Análise exploratória da planilha

Fonte: `PLANILHA(1).xlsx`, estado de 10/09/2026. Extração: `scripts/extrair_planilha.py` → `data/*.csv` e `backend/database/seeders/planilha.json`.
Todos os totais extraídos foram conferidos contra as fórmulas da própria planilha e batem.

## 1. Da planilha para o banco

| Aba | Vira | Observação |
|---|---|---|
| LUAN, EDUARDO, NETO | `atendimentos`, `despesas` | Cada linha = cliente + pagamento + valor em um dia da semana |
| AGENDA SEMANAL | `agendamentos`, `bloqueios_agenda`, `horarios_trabalho` | O "x" no lugar do nome vira bloqueio; o "X" na coluna de hora vira almoço |
| VALORES | `servicos`, `produtos`, `fiados`, `configuracoes` (Pix) | Tabela de preços + lista de débitos |
| VENDAS | `vendas` | Expositor (sem vendedor) e produtos (com vendedor) |
| PLANOS | `planos`, `assinaturas`, `assinatura_usos` | |
| AVALIACOES | `avaliacoes` | Só 2 avaliações detalhadas; totais em `data/avaliacoes_resumo.csv` |
| ATENDIMENTOS | só `data/atendimentos_semanais.csv` | Contagens sem os atendimentos em si |
| TOTAL VENDAS MES | só `data/total_vendas_mes.csv`, `data/clientes_perdidos.csv` | Sem data; serviu para deduzir a comissão de produto |
| Notas soltas nas abas | `regras_comissao*`, `metas`, `regras_bonus` | Bônus importado **desativado** até o Luan confirmar |

## 2. Hipóteses usadas na extração

A planilha não registra datas na maior parte das abas. Onde a data exata não existe, o registro recebe a melhor referência disponível e o campo `observacao`/`descricao` avisa ("data aproximada").

| Hipótese | Evidência |
|---|---|
| As abas dos barbeiros e a agenda são da semana de **07 a 12/09/2026** | O Luan tem segunda a quarta preenchidas; as avaliações são de 08 e 09/09; o arquivo foi salvo na quinta, 10/09 |
| Na aba VENDAS, a "semana 3" é a semana corrente (semana 1 = 24/08, semana 2 = 31/08) | As semanas 1 e 2 estão marcadas "fechada"; a pomada vendida pelo Eduardo aparece na aba dele e na semana 3 |
| Um plano começa na data do 1º corte | A data de compra não é registrada |
| Agendamentos importados duram 30 min | A agenda tem horários de 30 em 30 (13:00, 13:30, 14:00) |
| O fiado leva data de 10/09 e as despesas, de 07/09 | Não há data na planilha |
| "refri 10" = 2 refrigerantes; "agua" = água sem gás | O refrigerante custa R$ 5; as duas águas custam o mesmo |
| Mesma pessoa: Adryel/Adriel, Caique/Kaique, Alan/Allan, Mamaao/Mamao, Davi/Davizin | Mesmo nome, mesmo dia e mesmo barbeiro na agenda e no atendimento |
| Kevi e Jardel não entram na equipe | São rótulos antigos no ranking: "KEVI" está na coluna do Neto e a coluna do "JARDEL" está vazia |

## 3. O que os números mostram

### Semana corrente (segunda 07 a quinta 10/09, dados parciais)

| Barbeiro | Atendimentos | Faturamento | Ticket médio | Meta semanal | Comissão calculada |
|---|---|---|---|---|---|
| Luan (dono) | 17 | R$ 800 | R$ 47,06 | 55 | — |
| Eduardo | 9 | R$ 250 | R$ 27,78 | 30 | 50% = R$ 125 |
| Neto | 3 | R$ 90 | R$ 30,00 | 12 | 40% = R$ 36 |
| **Total** | **29** | **R$ 1.140** | R$ 39,31 | | |

- O Luan responde por **59% dos atendimentos e 70% do faturamento**. O negócio depende do dono na cadeira.
- **69% dos atendimentos custam exatamente R$ 30**, o preço de um corte ou de uma barba. Os de R$ 60 (4), R$ 100 e R$ 130 devem ser combos ou químicas, mas a planilha não diz qual serviço foi feito.
- O Eduardo cobrou R$ 20 e R$ 25 em três atendimentos. O corte custa R$ 30 na tabela, então houve desconto ou foi outro serviço.
- **Pagamento:** Pix 66% do valor (19 atendimentos), dinheiro 24% (7), cartão 10% (3).
- **Por dia:** segunda 7 atendimentos / R$ 210, terça 9 / R$ 490, quarta 11 / R$ 395, quinta 2 / R$ 45 (até o salvamento).
- **Clientes que voltaram na semana:** Gustavo (2 visitas, R$ 160) e Vitor (2).

### Agenda × atendimento

- Foram 23 agendamentos (Luan 20, Eduardo 3, Neto nenhum) e só **11 viraram atendimento registrado**.
- **18 de 29 atendimentos (62%) não aparecem na agenda.** Podem ser clientes que chegaram sem marcar, ou barbeiros que não usam a agenda: o Neto não tem nenhum nome nela e o Eduardo tem 1 dos 9.
- **7 horários passados ficaram sem atendimento correspondente:** Dany, Negão, Pedro Quixaba, Clarice, João e Any (Luan) e Davi (Eduardo). São faltas ou nomes escritos de outro jeito; a planilha não diferencia.
- **Horário de trabalho:** Luan e Eduardo das 09h às 20h, Neto das 08h às 18h com almoço às 12h, sempre de segunda a sábado. A aba do barbeiro tem coluna de domingo, mas a agenda não.

### Semanas anteriores (aba ATENDIMENTOS)

| | Semana 1 | Semana 2 |
|---|---|---|
| Luan | 15 | **55** |
| Eduardo | 25 | 22 |
| Neto | 8 | 8 |

- O acumulado é de 133 atendimentos, contra uma meta de 300 por mês.
- O 55 do Luan na semana 2 é igual à meta dele e 3,7 vezes a semana anterior. Parece a meta digitada no lugar do realizado.

### Vendas

- **Produtos (semanas 1–3): R$ 390.** Foram 2 kits (R$ 220), 4 pomadas (R$ 100), 1 leave-in e 1 escova. O Luan fez 7 das 8 vendas.
- Leave-in e escova saíram por R$ 35 com tabela de R$ 40. O minoxidil (aba TOTAL VENDAS MES) saiu por R$ 60 com tabela de R$ 80. **Desconto é rotina**, então o sistema precisa aceitar preço diferente da tabela.
- **Expositor: R$ 49** em três semanas (8 águas e 5 refrigerantes). É pouco, mas é caixa que hoje não tem controle.
- O "kit" (R$ 110) é o produto mais vendido em valor e não está na tabela de preços.

### Comissão de produto (aba TOTAL VENDAS MES)

| Produto | Vendas | Comissão observada |
|---|---|---|
| Pomada | 6 | 20% em 5 vendas; 33% na venda de R$ 30 |
| Leave-in | 3 | 25% |
| Minoxidil | 1 | 33% (R$ 20 sobre R$ 60) |

- No total, R$ 335 em vendas geraram R$ 85 de comissão (25,4%).
- Os percentuais mais comuns viraram a **sugestão** em `produtos.comissao_percentual`, que pode ser alterada em cada venda.
- **9 das 10 vendas com comissão são do Luan, que é o dono.** A planilha registra comissão para ele, o que contradiz "o dono não recebe comissão". Precisa confirmar.

### Saldos em aberto

- **Fiado:** 9 clientes devem **R$ 485**, o equivalente a 43% do faturamento da semana. Os maiores são Daniel (R$ 110) e Alex (R$ 100). Não há data de nenhuma dívida.
- **Planos:** 3 assinaturas Master (R$ 600 vendidos) e nenhuma Premium.
  - Pedro e Mamão: ativos, com 3 cortes restantes, vencem em 06 e 07/10.
  - Denilson: **o plano venceu em 01/07 e ele usou um corte em 11/07**. As datas também estão fora de ordem (23/05, 02/05, 11/07).
- **Clientes perdidos:** 2, ambos do Eduardo, somando R$ 90.
- **Avaliações:** a Ariele declara 18 e a Alessandra 8, mas só 2 estão detalhadas (08 e 09/09).

## 4. Qualidade dos dados

| Problema | Exemplos | Como o sistema resolve |
|---|---|---|
| Horário em formatos diferentes | "09;00", "09:00:00", "13;30," | Campo de hora |
| Nome do cliente com grafias diferentes | Adryel/Adriel, Caique/Kaique, Alan/Allan | Cadastro de cliente com busca |
| Cliente sem nome ou genérico | linha sem nome (Luan, segunda), "senhor", "kids" | Atendimento sem cliente é permitido e fica marcado |
| Produto com grafias diferentes | leavin, livin, LEAVE IN; ppomada | Produto escolhido do catálogo |
| Valor sem o serviço | 29 atendimentos só com o valor | `atendimento_servicos` registra o que foi feito |
| **Nenhum telefone de cliente** | todos os 47 clientes | Campo de telefone; é a lacuna mais cara para quem agenda pelo WhatsApp |
| Números soltos sem rótulo | Eduardo: 402, 12, 390; "corte max" R$ 125 = exatamente 50% dos R$ 250 dele | Perguntar ao Luan (vale? adiantamento?) |
| Meta do Neto em dobro | "META 10" e "12 ATENDIMENTOS" | Importado 12 (o número do bloco de meta) |

## 5. Perguntas que a análise acrescenta

1. O Luan recebe comissão de produto? A planilha registra comissão em 9 vendas dele.
2. O que é o "corte max" de R$ 125 na aba do Eduardo, e os números 402 / 12 / 390?
3. O 55 na semana 2 do Luan é o realizado ou a meta?
4. O que vem no "kit" de R$ 110?
5. O Denilson pode usar o corte que sobrou do plano vencido?
