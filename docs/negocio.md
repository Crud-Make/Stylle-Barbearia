# Stally's Barbearia — Descoberta do negócio

Fonte: `PLANILHA(1).xlsx` (planilha de controle usada hoje, estado de ago–set/2026).
Itens marcados com **(?)** são hipóteses a confirmar com o dono.
Números, hipóteses de extração e qualidade dos dados: [`eda.md`](eda.md).

## 1. Equipe

| Pessoa | Papel | Comissão sobre serviço | Meta de atendimentos |
|---|---|---|---|
| Luan | **Dono** e barbeiro | não recebe comissão; fica com o resultado | 55/semana |
| Eduardo | Barbeiro nível 3 | escalonada: 50% abaixo de 30 atend., 60% acima de 30 | 30 |
| Neto | Barbeiro nível 1 | fixa 40% | 10–12 (a planilha tem os dois números) |
| Ariele, Alessandra | **Atendentes** (recepção; também coletam avaliações) | — | meta de avaliações |
| Kevi, Jardel | Aparecem só no ranking de atendimentos — ex-barbeiros ou colaboradores **(?)** | — | — |

- Existe um sistema de **níveis de barbeiro** (1 e 3 aparecem; o nível 2 presumivelmente existe).
- Bônus de **R$ 50** ao bater um pacote de metas **(?)**:
  - Eduardo: 30 atendimentos + 3 produtos + 1 combo
  - Neto: 12 atendimentos + 1 produto + 1 extra
- Meta da barbearia: **300 atendimentos/mês**.

## 2. Catálogo e preços

**Serviços comuns:** cabelo R$ 30 · barba R$ 30 · pezinho R$ 15 · sobrancelha R$ 10 · hidratação de barba R$ 30

**Serviços extras:** matização, pigmentação, alisante, hidratação, reconstrução, camuflagem (R$ 30 cada) · epilação de nariz / ouvido (R$ 20) · luzes R$ 120 · luzes platinadas R$ 140 · descoloração R$ 130 · nevou R$ 180

**Produtos (com vendedor e comissão):** pomada grande R$ 25 / pequena R$ 15 · balm de barba R$ 40 · óleo de barba R$ 40 · minoxidil R$ 80 · pente garfo R$ 20 · bucha R$ 20 · dermaroller R$ 20 · gola pacote R$ 40 / unidade R$ 10 · leave-in R$ 40 · escova redonda R$ 40 · kit R$ 110

**Expositor (geladeira, sem vendedor):** Heineken R$ 10 · água com/sem gás R$ 3 · refrigerante R$ 5

**Combos:** citados como meta, mas sem preço na tabela **(?)**

**Planos de assinatura:**
- **Master:** R$ 200, 4 cortes, válido por 2 meses
- **Premium:** R$ 110, 2 cortes, válido por 1 mês
- Cada corte usado é registrado com data; o plano tem vendedor (todos os atuais foram vendidos pelo Luan).

## 3. Fluxos atuais (como a planilha é usada)

1. **Agenda semanal:** o cliente pede o horário **pelo WhatsApp** e o horário vai para uma grade por barbeiro, de segunda a sábado, com slots de 1h (alguns de 30 min). Luan e Eduardo atendem das 09h às 19h; Neto das 08h às 17h. O almoço é marcado com "X". Na célula vai o nome do cliente, às vezes com observações ("kids").
2. **Registro do atendimento:** na aba do barbeiro, por dia, anota-se **nome do cliente, forma de pagamento (pix/dinheiro/cartão) e valor**. Uma fórmula soma o dia e a semana, e outra conta os atendimentos da semana contra a meta.
3. **Gastos, caixinha e produtos por barbeiro:** blocos na aba de cada barbeiro (ex.: água R$ 3, cocada R$ 5, "corte max" R$ 125).
4. **Consolidado de atendimentos:** contagem por semana e por barbeiro, com o percentual de participação de cada um no total do mês.
5. **Vendas:** o expositor é lançado por semana e a semana é marcada como "fechada"; os produtos são lançados por semana com o vendedor.
6. **Total de vendas do mês:** produto, vendedor, valor e comissão, lançados manualmente.
7. **Fiado ("débitos"):** lista de clientes com o valor devido (hoje são 9 clientes, R$ 485 no total).
8. **Clientes perdidos:** barbeiro, cliente e valor (ex.: Eduardo/Rikelme R$ 30). Faltas ou desistências **(?)**.
9. **Avaliações:** contagem por funcionária, com data (provavelmente avaliações no Google **(?)**).
10. **Pagamento:** Pix pelo CNPJ da barbearia.

## 4. Dores e riscos que a planilha revela

- **Dados digitados duas vezes:** o cliente é escrito na agenda e depois de novo na aba do barbeiro. Nada liga um ao outro.
- **Preço digitado à mão:** o valor é digitado a cada atendimento, sem vínculo com o serviço. Não dá para saber *o que* foi feito (corte? barba? combo?), só quanto custou.
- **Comissão de produto inconsistente:** pomada de R$ 25 paga R$ 5 (20%), pomada de R$ 30 paga R$ 10 (33%), leave-in de R$ 40 paga R$ 10 (25%). O minoxidil foi vendido a R$ 60 com tabela de R$ 80. Não existe regra única.
- **Comissão de serviço feita na mão:** a regra escalonada do Eduardo depende de contar atendimentos no mês, o que é fácil de errar.
- **Planos sem controle de validade:** um cliente do Master tem cortes em 02/05, 23/05 e 11/07. A ordem das datas está trocada e o prazo de 2 meses foi ultrapassado sem que ninguém percebesse.
- **Fiado numa lista solta:** não há data da dívida, histórico nem baixa quando o cliente paga.
- **Horários em formatos diferentes** ("09;00", "09:00:00", "13;30,"), o que impede qualquer cálculo.
- **Uma planilha por período:** os meses estão listados, mas só o atual é preenchido. Não há histórico para comparar mês a mês.
- **Nomes inconsistentes:** "Edu" e "Eduardo", "livin", "leavin" e "leave in", "ppomada".

## 5. Entidades do domínio (primeiro rascunho)

`Barbeiro` (nível, regra de comissão, metas, horário de trabalho) · `Cliente` (nome, telefone, kids?) ·
`Serviço` (comum/extra, preço, duração) · `Produto` (preço, estoque?, comissão, expositor ou não) ·
`Agendamento` (cliente, barbeiro, horário, serviços, status: marcado/atendido/faltou) ·
`Atendimento` (serviços feitos, valor, forma de pagamento, caixinha) · `Venda` (produto, vendedor, valor) ·
`Plano` + `Assinatura` (cliente, validade, cortes usados) · `Fiado` (cliente, valor, data, quitado em) ·
`Despesa` · `Avaliação` · `Meta`/`Bônus`

## 6. Decisões (10/09/2026)

- **Objetivo:** substituir a planilha. É um sistema interno de **uma barbearia só**, sem pretensão de virar SaaS por enquanto.
- **O cliente não usa o sistema.** O agendamento continua pelo WhatsApp, e a atendente lança o horário na agenda.
  - **Atualização 16/09/2026:** além disso, o cliente pode marcar sozinho pelo **link de agendamento** (`/agendar`, sem login). Decisões: o horário entra direto na agenda (origem `link`); o cliente informa nome e WhatsApp, sem código, e é achado pelo telefone (novo é cadastrado); abre de 1 hora antes até 14 dias à frente, de 30 em 30 minutos; o cliente sempre escolhe o barbeiro; tentativas limitadas por IP (10/hora) e por telefone (8/dia). Pagamento na marcação fica para depois. *(03/11/2026: pagamento no link em construção, ver `docs/features/link-com-pagamento.md`: valor total no Pix, obrigatório, horário guardado por 15 minutos, sem devolução. Etapa 1, só o servidor, ligada por `PAGAMENTO_NO_LINK`, desligada por padrão.)*
- **Usuários e permissões:**
  - **Dono (Luan):** acesso total, incluindo financeiro, comissões, preços, regras e relatórios.
  - **Atendentes (Ariele, Alessandra):** agenda, fechamento de atendimento, vendas, fiado e planos. Não veem o financeiro consolidado **(a confirmar)**.
  - **Barbeiros:** veem a própria agenda e a própria produção/comissão **(a confirmar)**.
- **Não existe regra oficial de comissão.** Por isso, **nenhuma regra fica fixa no código**: tudo é configurável pelo dono, com valores iniciais tirados da planilha:
  - comissão de serviço por barbeiro, fixa (Neto, 40%) ou escalonada por faixa de atendimentos no mês (Eduardo, 50% até 30 e 60% acima);
  - comissão de produto como percentual padrão por produto, com possibilidade de ajustar na venda (a planilha mostra valores variando caso a caso);
  - preço da tabela como sugestão, com possibilidade de desconto no fechamento (caso do minoxidil vendido a R$ 60);
  - metas e bônus como regras configuráveis, que podem ficar desligadas no início.
- **Tudo que a planilha faz, o sistema tem que fazer.** O que a planilha não deixa claro vira configuração, em vez de suposição.

### Decisões de 16/09/2026

- **Financeiro primeiro.** Ordem: cadastros base → caixa do dia → fiado → comissões e fechamento → planos → relatórios. A agenda fica para depois.
- **Padrões do financeiro** (até o Luan dizer o contrário): uma forma de pagamento por atendimento; cartão sem crédito/débito nem taxa; fiado com baixa total; corte de plano não gera comissão (*mudou em 05/10: vale a parte dele no plano e gera comissão*); lançamento editável com registro de quem mudou até a semana ser fechada, depois só estorno; comissão e preço congelados no lançamento.
- **Cadastros base:**
  - Só o dono cria e altera cadastros; atendentes e barbeiros consultam.
  - Nada é apagado: serviço, produto e profissional são **desativados**, para não quebrar o histórico. Cliente não é excluído.
  - Telefone do cliente é **opcional**; quando preenchido, é guardado no formato internacional (`+5561999998888`) e não pode repetir entre clientes.
  - Comissão de serviço é por faixas de atendimentos no período (semanal ou mensal). Comissão **fixa** é uma faixa só, a partir de 0 (Neto: 40%). **Escalonada** tem mais faixas (Eduardo: 50% a partir de 0 e 60% a partir de 30 atendimentos, como está na carga da planilha). A primeira faixa sempre começa em 0.
  - A comissão de produto é um percentual sugerido no cadastro do produto e pode ser ajustada na venda.
- **App de clientes (futuro):** o dono quer um app mobile para os clientes agendarem. Não está no MVP, mas as regras ficam no servidor (Actions) para uma API reaproveitar.

### Decisões de 18/09/2026

- **Liberação de acesso.** Qualquer pessoa pode criar conta, mas só entra depois que o dono a liga a um profissional ativo da equipe. Até lá, vê a tela "Aguardando liberação". Na Equipe, o dono vê os pedidos (com contador no menu) e escolhe **Liberar**, que diz quem a conta é na equipe (o papel vem do profissional), ou **Recusar**, que apaga a conta pendente. Só o dono libera ou recusa. Para tirar o acesso de quem já foi liberado, desativa-se o profissional.
- **Correção de atendimento no caixa (canetinha).** Dono e atendente corrigem um atendimento lançado (barbeiro, serviços, valor, forma de pagamento, caixinha, cliente, observação) **só enquanto o caixa do dia está aberto**; depois de fechado, não muda mais. Corte de plano não se altera por aqui. O caixa recalcula na hora e o lançamento mostra quem alterou por último e quando.
- **Cliente sem cadastro no caixa.** Ao lançar ou corrigir, dá para digitar o nome de quem ainda não tem cadastro: o cliente é criado com esse nome (sem telefone) e, se já existe um com o mesmo nome, é reaproveitado.
- **Stally's Shop (loja).** Os produtos de revenda (pomada, balm, óleo, minoxidil, kit…) têm tela própria no menu **Loja**: preço, comissão de quem vende (%) e o que vendeu no mês. Só o dono cadastra e altera; produto sai de venda desativado. **Estoque (18/09, revisto):** o dono dá **entrada** (chegou mercadoria) e **saída** sem venda (perda, uso no salão, com motivo); a venda no caixa baixa sozinha e é recusada se faltar unidade. Produto sem nenhuma entrada fica "sem contagem" e vende sem baixar até a primeira contagem. Cada produto tem um estoque mínimo (padrão 3) para aparecer como acabando; a tela lista as últimas entradas, saídas e vendas. No caixa aberto, **Vender produto** abre um **carrinho** (vários produtos e quantidades numa venda), com um vendedor (qualquer integrante ativo), uma forma de pagamento e cliente opcional. A comissão de cada item vem do produto e **pode ser ajustada na hora**; o valor é arredondado ao centavo. Cada produto do carrinho vira uma venda, e a venda entra no caixa, no lucro (a comissão sai) e no painel do barbeiro.
- **Caixa de dia anterior.** Só o **dono** escolhe outro dia no Caixa (seletor de dia, até hoje) e, num dia passado **do mês corrente**, abre o caixa daquele dia, lança atendimentos, vendas da loja e saídas e fecha. Tudo entra com a data daquele dia e **sem hora**. **Bebida do expositor só no caixa de hoje** (o estoque é o de agora). Caixa de hoje continua como antes: dono e atendentes abrem, lançam e fecham. Mês passado e dia futuro, ninguém.
- **Combos do Clube de Vantagens (18/09, foto do Luan).** Combo Master: 4 cabelos ou 4 barbas por R$ 100; Combo Premium: 2 cabelos ou 2 barbas por R$ 55. Vendido no caixa (**Vender combo**) para um cliente (obrigatório), com vendedor e forma de pagamento; o valor entra nas vendas do dia. Nas visitas, o atendimento marca **"Usar o combo"**: o serviço do combo sai a R$ 0 e gasta um uso, a **sobrancelha é grátis uma vez por combo** e os **extras saem pela metade**; o que sobrar a pagar vai numa forma de pagamento normal. O que a foto não diz ficou assim (a confirmar com o Luan): **sem validade** (vale até usar tudo) e **sem comissão para o barbeiro no corte do combo** (decisão de 16/09; *mudou em 05/10: o corte vale preço ÷ usos e gera comissão, ver 🎟️ Planos mensais*). Atendimento que usou combo não se altera pela canetinha. Os planos antigos da planilha (Master R$ 200, Premium R$ 110) saíram de venda; quem já tinha segue com o saldo.

### Decisões de 19/09/2026

- **Cliente na marcação de horário.** Na agenda, a busca é pelo nome (ou telefone). Se o cliente não aparece, **"Cadastrar como cliente novo"** abre nome, aniversário (obrigatório) e WhatsApp (opcional) e o cliente é cadastrado junto com o horário, sem reaproveitar outro de mesmo nome (a atendente já viu a lista). Acaba o "deixe em branco e escreva o nome na observação": a agenda mostra sempre o nome. Horários antigos sem cliente continuam mostrando a observação.
- **Aniversário do cliente.** Dia e mês (`22/09`), **obrigatórios ao cadastrar** cliente (na agenda e em Clientes > Novo); o ano é opcional (`22/09/1995`). Ao editar cliente antigo que veio da planilha sem aniversário, não trava. Escolhe-se dia e mês em listas. Aparece no cadastro de Clientes (formulário e lista) e na busca da agenda. Na agenda, o horário ganha 🎂 quando o aniversário cai na semana do dia marcado (de segunda a domingo). 29/02 é aceito; em ano sem 29/02 conta como semana do dia 28/02.
- **Apagar lançamento do caixa.** Ao lado da canetinha, uma **lixeira** apaga o atendimento lançado por engano (pergunta antes). Valem as mesmas travas da correção: só enquanto o caixa do dia está aberto, só lançamento daquele dia, nunca corte de plano, e só quem lança (dono e atendente). O lançamento sai com os serviços dele e o caixa do dia recalcula na hora; não há lixeira, o que foi apagado não volta.
- **Barbeiros e Fechamento do mês** (desenho aprovado em 19/09): duas telas novas, só do dono. Barbeiros: produção e "a repassar" por barbeiro na semana (padrão) ou no mês, com botão **"Paguei"** que registra o repasse (data, valor, forma). Fechamento: entradas, comissões, saídas, lucro, gráfico por dia e relatório dia a dia. Construídas depois do cliente na agenda.

### Decisões de 22/09/2026 (pedidos do Luan)

- **Aniversário opcional na agenda.** Ao marcar horário (ou trocar o cliente do horário) com **cliente novo**, o aniversário deixa de ser obrigatório: quem marca pelo WhatsApp nem sempre sabe a data. Em **Clientes > Novo** continua obrigatório.
- **O telefone é que diz quem é o cliente.** Dois clientes com o mesmo nome eram confundidos: o caixa reaproveitava o cadastro de quem tinha o mesmo nome digitado e só listava os 200 clientes mais recentes. Agora:
  - a busca da agenda e do caixa acha o telefone digitado de qualquer jeito (`(61) 99999-8888`, `061 9 9999 8888`, `+55 61…`, sem o 9) e, com o **número inteiro** de um cliente, já o escolhe sozinha;
  - o caixa busca entre **todos** os clientes;
  - no caixa (atendimento, correção, loja e combo), **nome digitado sempre cria um cliente novo**, com **WhatsApp opcional**. Se já existe cliente com o mesmo nome, a lista mostra os dois com o telefone ao lado e o botão diz "Cadastrar outro …";
  - no cliente novo (agenda e caixa), um WhatsApp que já é de alguém mostra "Esse número já é de João" com o botão **Usar João**. Se mesmo assim for enviado, o servidor recusa: "Este telefone já é de outro cliente".
- **Financeiro (fechamento do mês).** Menu **Financeiro**, só do dono. O mês começa **todo dia 1** e vai até o último dia (o mês corrente, até hoje). A tela é aberta no mês de hoje, e um seletor mostra os meses anteriores. Mostra:
  - entradas (serviços + caixinha + vendas da loja, do expositor e dos combos), entradas por forma de pagamento, comissões, saídas do caixa e **lucro** (serviços + vendas − comissões − saídas), com as mesmas contas do Caixa do dia; a soma dos dias bate com os caixas;
  - um gráfico e um **relatório dia a dia** (atendimentos, entradas, saídas, comissões, lucro e se o caixa do dia foi fechado);
  - o **💈 Acerto dos barbeiros** (26/09, pedido do Luan: "a conta final da planilha"): para cada um, comissão dos cortes (pela faixa, a mesma conta das comissões do mês) + comissão dos produtos que vendeu + caixinha − vales marcados para descontar da comissão = **Recebe**. A soma das comissões dos barbeiros bate com as comissões do mês;
  - o botão **Fechar o mês**, que grava os totais, quem fechou, quando e uma observação. Só vale para mês que já terminou (o do mês corrente só no dia 1 seguinte), porque depois disso ninguém lança mais nada nele. Fechar não trava nada; fechar de novo não muda o que foi gravado. Dia com caixa ainda aberto aparece em aviso, sem impedir o fechamento.

### Decisões de 23/09/2026 (pedidos do Luan)

- **Corte infantil.** No lançamento e na correção do atendimento no caixa há o botão **🧒 Corte infantil**. Ele marca o atendimento como de criança sem mudar serviço nem preço, e aparece na lista do dia ("🧒 infantil"), no resumo do caixa ("🧒 2 infantis") e no mês do Financeiro.
- **Caixa com gráficos.** O caixa do dia mostra **Entrou e saiu hoje** (verde e vermelho, com o lucro para o dono e o saldo para a equipe), **Como pagaram hoje**, **Por barbeiro hoje** (serviços pagos) e **Movimento por hora** (das 8h às 19h, ou mais se houve lançamento fora disso; o caixa de dia passado não tem hora).

### Decisões de 25/09/2026 (pedidos do Luan)

- **Ranking dos barbeiros (gamificação).** Menu **🏆 Ranking**, que toda a equipe vê. Mostra o mês (aberto no mês de hoje, com seletor para os anteriores) em três pódios:
  - **Quem mais atendeu:** atendimentos fechados no caixa.
  - **Quem mais vendeu serviço:** serviços feitos nos atendimentos. Corte + barba num atendimento contam 2.
  - **Quem mais faturou:** soma dos serviços, sem a caixinha, igual à tela Barbeiros.

  Entram os mesmos barbeiros da tela Barbeiros: quem atende hoje e quem atendeu no mês, mesmo desativado depois. Quem empata fica na mesma posição (dois 🥇 e depois o 🥉). A posição de todos é visível para todos. O **valor em R$** segue a regra do faturado: o dono vê o de todos, o barbeiro só o próprio e a atendente nenhum.

  Exemplo: Luan fez 48 atendimentos com 55 serviços e R$ 2.070; Eduardo fez 29 atendimentos com 35 serviços e R$ 960; Kaio fez 9 atendimentos com 9 serviços e R$ 255. Luan fica em 🥇 nos três pódios, Eduardo em 🥈 e Kaio em 🥉.
- **Ranking de indicação dos clientes.** Na mesma tela **🏆 Ranking**, abaixo dos barbeiros, fica **🤝 Clientes que mais indicaram**. Qualquer pessoa da equipe registra uma indicação em **Registrar indicação**: escolhe o cliente que indicou (já cadastrado) e digita o nome de quem ele trouxe. A data é a de hoje.
  - Cada indicação vale **10 pontos**. O ranking é do mês escolhido (pontos das indicações registradas no mês), e cada cliente mostra também o total de pontos acumulados.
  - Quem empata divide a posição e aparece em ordem de nome, como no ranking dos barbeiros.
  - A lista das indicações do mês fica logo abaixo. Só o dono apaga uma indicação registrada por engano.
  - Exemplo: em setembro, Anderson indicou 3 pessoas (30 pontos) e Gustavo 1 (10 pontos). Anderson já tinha indicado 2 em agosto, então o total acumulado dele é 50 pontos.
- **Plano no pagamento (áudio de 24/09).** No lançamento do atendimento, a forma de pagamento tem quatro botões: **Pix**, **Dinheiro**, **Cartão** e **🎟️ Plano**. O combo (plano) do cliente só é usado quando alguém toca em **Plano**; a caixinha "Usar o combo" saiu, e no lugar fica o aviso com o saldo ("Tem o Combo Master · restam 3 de 4"). Com **Plano**:
  - se o cliente tem combo ativo, gasta 1 uso e o serviço do combo sai de graça, com as vantagens de sempre. Se sobrar algo a pagar (um extra), aparece a forma de pagamento só do que sobrou;
  - sem cliente, ou com cliente sem plano, a tela avisa e diz para usar **Vender combo**, no topo do caixa, para cadastrar o cliente no plano.
- **Painel: cortes em cima da meta.** O cartão da meta do mês mostra, em número grande logo acima da barra, quantos cortes já foram feitos ("48 cortes de 120").
- **Caixa sem lucro.** O Caixa do dia não mostra mais o lucro, nem para o dono: o último cartão passa a ser **✂️ Atendimentos** (quantos, quantos pagos, quantos do plano e quantos infantis). O gráfico **Entrou e saiu hoje** mostra para todos o saldo do caixa (entradas com caixinha − saídas). Lucro e comissões ficam no Financeiro.
- **Barbeiros contam por atendimento.** Na tela Barbeiros, o cartão de cada barbeiro mostra os atendimentos de cliente com cadastro, e não mais os clientes diferentes. Quem voltou 3 vezes conta 3, e com cadastro + sem cadastro = cortes. No topo, ao lado do total de cortes, entra o cartão **Cortes por barbeiro**.
- **Agenda e Caixa salvam o cliente sozinhos.** Ao marcar (ou lançar o atendimento, a venda ou o combo no Caixa), se foi digitado um nome na busca e ninguém da lista foi escolhido, esse nome é salvo como cliente novo, junto com o horário. Aparece o aviso de que o nome vira cliente novo (pedido do Luan em áudio de 23/09). Sem nome digitado (em branco ou só um número), o horário fica sem cliente.

### Decisões de 27/09/2026

- **🔥 Como foi o dia (fechamento do caixa com placar).** Os dados mostraram o caixa usado todo dia, mas 4 de 9 caixas nunca fechados. Fechar o caixa passa a dar um resultado: com o caixa do dia **fechado**, o Caixa mostra no topo o cartão **Como foi o dia**, para todos que veem o caixa (também ao reabrir a tela de um dia já fechado). Só leitura, sem nada novo gravado:
  - **Atendimentos e faturado do dia:** o faturado é o dos serviços, sem caixinha, igual ao Painel.
  - **Contra a semana passada:** diferença de atendimentos para o mesmo dia da semana anterior ("2 a mais que no sábado passado", "5 a menos…", "igual ao sábado passado"). Se naquele dia não houve atendimento, a comparação não aparece.
  - **Recorde:** mais atendimentos que **todos os dias anteriores do mês** → "🏆 Melhor dia do mês"; senão, mais que todos os **mesmos dias da semana anteriores do mês** (precisa haver ao menos um) → "🔥 Melhor sábado do mês". Empate não é recorde; o primeiro dia trabalhado do mês não tem recorde.
  - **Meta da barbearia** (se houver): quantos faltam no período dela, semana ou mês ("Faltam 176 para a meta: 124 de 300") ou "🎉 Meta batida: 312 de 300".
  - **Sequência:** quantos dias trabalhados seguidos, terminando no dia, a barbearia fez pelo menos o **ritmo da meta** (teto de meta ÷ dias úteis do período; 300 em setembro/2026, de segunda a sábado = 26 dias, dá 12 por dia). Dia sem atendimento (domingo, feriado) não conta nem quebra. Aparece a partir de 2 dias ("🔥 3 dias seguidos no ritmo da meta"). Sem meta, sem sequência. Olha no máximo 60 dias para trás.

  Exemplo (setembro/2026, meta 300 → ritmo 12): quinta 24/09 com 12, sexta 25/09 com 17 e sábado 26/09 com 16 atendimentos; o sábado anterior (19/09) teve 15 e o dia mais forte do mês até ali foi 17 (18/09 e 25/09). Fechando o sábado 26/09: "16 atendimentos", "1 a mais que no sábado passado", "🔥 Melhor sábado do mês" (16 > 15; não é o melhor dia do mês porque 17 > 16) e "🔥 3 dias seguidos no ritmo da meta" (24, 25 e 26 com 12 ou mais).

- **💸 Fiado (27/09, decidido com o dono).** O fiado nasce no caixa, como forma de pagamento do **atendimento**, e sai quando o cliente paga:
  - **No lançamento:** a forma de pagamento ganha o botão **💸 Fiado**, ao lado de Pix, Dinheiro, Cartão e Plano. Fiado **exige cliente** (quem deve) e **não aceita caixinha**. O atendimento conta como qualquer outro para o barbeiro: atendimentos, meta, faturado, ranking e **comissão** (o serviço foi feito; *a confirmar com o Luan se a comissão do fiado espera o pagamento*). Cada atendimento fiado cria um fiado em aberto com o valor do atendimento, o cliente e a data.
  - **Só no atendimento:** loja, combo, expositor e saída não têm fiado.
  - **No caixa do dia do serviço, o dinheiro não entra:** o fiado fica fora das entradas, do total, do saldo e do dinheiro esperado na gaveta, e aparece à parte como "💸 Fiado (a receber)". O faturamento do dia inclui o fiado (é serviço feito).
  - **Atendimento fiado não se altera nem se apaga pela canetinha/lixeira**, como o corte de plano: o valor já virou dívida do cliente.
  - **Receber ("Recebi"):** na tela **💸 Fiado** (menu do dono e das atendentes), cada fiado em aberto tem o botão **Recebi**, com a forma (Pix, Dinheiro ou Cartão). A baixa é **total** e precisa do **caixa de hoje aberto**: o valor entra nas entradas do caixa de hoje, na forma escolhida, como "fiado recebido". Não é faturamento de novo (já contou no dia do serviço). Dono e atendentes dão baixa; barbeiro não vê a tela.
  - **A tela:** quem deve, quanto, desde quando (dias em aberto) e a descrição, do mais antigo para o mais novo; no topo, o total em aberto e quantos clientes devem. Embaixo, os recebidos no mês. Os 9 fiados da planilha (R$ 485) aparecem aqui.
  - **No Financeiro:** o mês conta o fiado no faturamento e no lucro do dia do serviço (como hoje); nas entradas por forma, ele aparece como "Fiado".

  Exemplo: sábado 26/09, Eduardo corta o João (R$ 30) no fiado. O caixa de sábado mostra 1 atendimento a mais e R$ 30 a mais no faturamento, mas nada nas entradas nem no dinheiro esperado; "💸 Fiado (a receber): R$ 30". A comissão do Eduardo conta os R$ 30. Na terça 29/09, com o caixa aberto, a atendente toca **Recebi → Pix** no fiado do João: o caixa de terça tem R$ 30 a mais nas entradas em Pix ("fiado recebido"), o faturamento de terça não muda, e o fiado sai da lista de abertos.

- **💼 Salário fixo e conferência das comissões (28/09, pedido do Luan).** Quem ganha um valor fixo por mês (a **Ariele**, atendente de meio período, **R$ 600/mês**) tem o **salário fixo** no cadastro da Equipe (opcional, em reais, maior que zero; em branco = sem salário). O salário entra no **acerto do mês** ("Recebe" = salário + comissões + caixinha − vales) e **sai do lucro do mês** (como as comissões, sem lançar no caixa; não lançar o pagamento como saída, senão desconta duas vezes). Conta o mês inteiro, sem proporção, a partir do mês em que a pessoa entrou na equipe, e só de quem está ativo. O valor só aparece para o dono. A Equipe mostra em **"Como ganha"** a regra de cada um: Luan **70%** dos serviços, Eduardo e Neto **50%** (mensal), Ariele salário fixo. Conferência de setembro com esses percentuais: Luan R$ 2.850 em serviços pagos → R$ 1.995; Eduardo R$ 1.580 → R$ 790; Neto R$ 435 → R$ 217,50 (a conta do sistema bateu). Atenção: a comissão é calculada com a regra **atual**; mudar a porcentagem de alguém muda também os meses já passados.
- **🔒 Senha do Financeiro (27/09, pedido do dono; senha própria desde 28/09).** O Financeiro continua só do dono e pede **uma senha só dele, diferente da senha do login**, toda vez que se entra nele, para quem pegar o computador ou o celular da barbearia com o Luan logado não ver as contas. A senha tem de 4 a 100 caracteres (pode ser um número, como 1234) e fica guardada cifrada, nunca em texto. **Primeira vez:** enquanto não existe senha, tocar em Financeiro pede para **criar** a senha (digitar duas vezes, iguais) e já entra. **Trocar:** dentro do Financeiro, o botão "Trocar senha" pede a senha nova duas vezes. **Esqueceu:** o suporte apaga a senha e, na próxima entrada, o Luan cria outra. Tocando em Financeiro no menu, a senha é pedida num **modal** por cima da tela (senha errada mostra o erro ali mesmo, e depois de 6 tentativas erradas num minuto é preciso esperar); a página inteira de senha só aparece quando se abre o Financeiro por link direto ou atualizando a página. Enquanto a pessoa está no Financeiro (trocando de mês, fechando o mês), não pede de novo; ao ir para qualquer outra tela, a liberação acaba e a próxima entrada pede a senha outra vez. As outras telas não mudam.
- **🫙 Vendas do produto na Loja (01/10, pedido do Luan).** Na Loja, o dono toca no cartão de um produto (a pomada, por exemplo) e abre um **modal com o que saiu dele no mês**: quantas unidades, quanto vendeu e quanto foi de comissão, e a lista de cada venda com dia e hora, quantidade, valor, forma de pagamento, quem vendeu, a comissão e o cliente (quando houver). Abaixo, as **entradas e saídas de estoque** daquele produto no mês (com o motivo); produto sem contagem mostra "sem contagem". Um seletor anda pelos meses anteriores, até o de hoje. Só o dono abre o modal (tem comissão de cada um); barbeiros e atendentes continuam vendo só o cartão. Exemplo de 01/10: Pomada grande, 1 vendida, R$ 25,00, Pix, vendida pela Alessandra, comissão R$ 5,00 (20%).

### Decisões de 05/10/2026

- **📱 Meu painel (app do barbeiro).** Um app para o barbeiro acompanhar o próprio trabalho pelo celular, instalável na tela inicial (PWA, com nome e ícone próprios: "Stally's Barbeiro").
  - **Endereço separado, mesmo sistema.** O app é publicado num **segundo projeto da Vercel** (`stallys-barbeiros.vercel.app`), com o mesmo código, o mesmo banco e as mesmas contas: quem já entra no sistema entra no app com o mesmo e-mail e senha. Nesse endereço só abrem o **Meu painel** (*mudou em 08/10: abrem também o Ranking e os Barbeiros, e o app começa no Ranking*; *mudou em 08/10 (noite): o app entra **sem senha** — a tela de login vira "Quem é você?" com todos da equipe ativos que têm login (inclusive o Luan), e conta, senha, e-mail e cadastro deixam de abrir no app, para quem tem o link não trocar o login de ninguém*; *mudou em 08/10 (noite): sai o Meu painel (do app e do menu) e entra a aba **💰 Financeiro** nos Barbeiros, no sistema e no app, com o acerto do mês (o mesmo do topo do Financeiro): o dono vê todos e cada barbeiro o próprio*; *mudou em 08/10 (noite): entra a aba **📅 Agenda** no app — a mesma agenda do sistema, e cada barbeiro marca, remarca, dá falta e desmarca só na própria coluna (o dono e a atendente, em todas, como antes); no celular, um barbeiro por vez, começando pelo próprio; editar o cadastro do cliente continua com o dono e a atendente*), o login (e o "criar conta", que continua esperando o dono liberar) e as configurações da conta; qualquer outra tela leva ao Meu painel. No endereço principal nada muda, e o Meu painel aparece no menu como **📱 Meu painel** para quem pode usá-lo.
  - **Quem usa:** quem faz atendimento, ou seja, o **barbeiro** e o **dono** (o Luan também corta). Atendente e conta não liberada não abrem (atendente recebe 403; conta pendente vai para "Aguardando liberação"). Cada um vê **só o próprio**: não existe escolher outro barbeiro.
  - **Cortes:** atendimentos fechados no caixa e serviços feitos (corte + barba num atendimento contam 2, como no Ranking), no **dia**, na **semana** (segunda a domingo) ou no **mês**, com um seletor de período e de data (até hoje; abre em "hoje"). Também o **faturado** (serviços, sem caixinha, igual à tela Barbeiros) e a caixinha. Na semana e no mês, um gráfico de atendimentos por dia.
  - **Contra o período anterior:** o mesmo período antes (ontem, a semana passada, o mês passado), **cortado no mesmo ponto** quando o período ainda está correndo: na quarta, a semana compara com segunda a quarta da semana passada; no dia 5, o mês compara com os dias 1 a 5 do mês passado (se o mês passado for mais curto, até o último dia dele). Período já terminado compara inteiro.
  - **💰 Meu ganho no mês:** o mesmo **Recebe** do 💈 Acerto dos barbeiros no Financeiro, só dele, no mês da data escolhida: comissão dos cortes (pela faixa) + comissão dos produtos que vendeu + caixinha − vales descontados da comissão (+ salário fixo, para quem tem). Vem aberto em partes e com o **ganho acumulado dia a dia** num gráfico, ao lado do acumulado do mês passado até o mesmo dia. O total bate com o Acerto do Financeiro. Como lá, a comissão usa a regra **atual** do barbeiro. O lucro da barbearia continua só no Financeiro.
  - **Faixa de comissão:** no período da regra dele (semana ou mês da data escolhida), quantos atendimentos já fez, a porcentagem da faixa em que está e **quantos faltam para a próxima** ("8 atendimentos no mês → 50%. Faltam 22 para 60%"). Na faixa mais alta: "Você está na faixa mais alta". Sem regra cadastrada: "Sem regra de comissão: fale com o dono".
  - **Meta:** a meta individual dele, se houver, com a mesma barra do Painel (feitos, faltam e quanto por dia para bater).
  - **Meus atendimentos:** a lista do período, do mais novo para o mais antigo: dia e hora, cliente (ou "sem cadastro"), serviços, valor, forma (Pix, Dinheiro, Cartão, Fiado ou 🎟️ Plano), caixinha e 🧒 quando infantil.
  - **Minha agenda de hoje:** os horários dele marcados para hoje (sem os cancelados), com hora, cliente e o que vai fazer, e se já foi atendido ou faltou.
  - Só leitura: o app não lança, não altera e não apaga nada.

  Exemplo (regra mensal do Eduardo: 50% a partir de 0, 60% a partir de 30). Até segunda 05/10/2026 ele fez 8 atendimentos e 10 serviços, R$ 260 em serviços pagos, R$ 10 de caixinha, vendeu 1 pomada grande (comissão R$ 5) e pegou um vale de R$ 20 para descontar. O Meu painel do mês mostra 8 atendimentos, 10 serviços, R$ 260 faturados; o ganho é R$ 130 (50% de R$ 260) + R$ 5 + R$ 10 − R$ 20 = **R$ 125**; a faixa diz "8 atendimentos no mês → 50%. Faltam 22 para 60%". Se de 01 a 05/09 ele tinha feito 6, aparece "2 a mais que no mesmo ponto do mês passado".

- **🎟️ Planos mensais e o corte do plano no caixa (05/10, pedido do dono).** Além dos combos do Clube de Vantagens, a barbearia volta a vender **planos mensais**, com saldo **por serviço**:
  - **Plano Master:** R$ 200, **4 cabelos e 4 barbas**.
  - **Plano Premium:** R$ 110, **2 cabelos e 2 barbas**.
  - **Plano VIP:** só **demonstração** na tela ("Em breve"); não se vende.
  - **Mensal:** o plano vale **30 dias** a partir da compra (comprado em 05/10, vale até 04/11). O que não for usado na validade expira, sem renovação automática: o cliente compra outro (*a confirmar com o Luan*).
  - **Venda:** igual ao **Vender combo** do caixa (os planos mensais aparecem nele): cliente, plano, quem vendeu e forma de pagamento. O valor inteiro **entra na gaveta no dia da venda** (é o dinheiro de verdade).
  - **⭐ VIP no caixa:** ao escolher no lançamento um cliente com combo ou plano ativo, aparece o selo **⭐ VIP** com o saldo, e o pagamento já vem em **🎟️ Plano** (dá para trocar para outra forma, se ele quiser pagar à parte e guardar o saldo).
  - **Cada uso vale a parte dele no plano** (muda a decisão de 16/09 de corte de plano a R$ 0 e sem comissão): **preço do plano ÷ usos**. Combo Master R$ 100 ÷ 4 = **R$ 25**; Combo Premium R$ 55 ÷ 2 = **R$ 27,50**; Plano Master R$ 200 ÷ 8 = **R$ 25**; Plano Premium R$ 110 ÷ 4 = **R$ 27,50**. O serviço do plano entra no atendimento com esse valor, conta no faturado e na meta do barbeiro e **gera a comissão pela regra normal dele** (50% do Eduardo: R$ 12,50 num corte de R$ 25), mas **não entra de novo na gaveta** nem nas entradas do caixa: aparece à parte como "🎟️ Do plano", como o fiado. O que for fora do plano (um extra, a sobrancelha) é cobrado numa forma normal.
  - **Saldo por serviço no plano mensal:** corte + barba no mesmo atendimento gastam 1 cabelo e 1 barba. Serviço sem saldo (as 4 barbas já usadas) é cobrado normal. As vantagens do Clube (sobrancelha grátis e extras pela metade) continuam **só dos combos** (*a confirmar*). Atendimento com plano não se altera pela canetinha, como hoje.
  - **Clientes → aba "Do plano":** na tela **Clientes**, uma aba com quem tem combo ou plano ativo: cliente, plano, saldo de cada serviço ("Cabelo 3 de 4 · Barba 4 de 4"), válido até e quem vendeu. Ali também se corrige um plano lançado errado (**Alterar**: cliente, quem vendeu e observação; plano, valor, saldo e validade não mudam por aqui). Dono e atendentes; barbeiro não vê.

  Exemplo: segunda 05/10, João compra o Combo Master (R$ 100) no Pix: o caixa de segunda tem R$ 100 a mais nas entradas. Quarta 07/10, o Eduardo corta o João: ao escolher o João aparece "⭐ VIP · Combo Master · restam 4 de 4", o pagamento vem em 🎟️ Plano e o corte entra a **R$ 25**. O caixa de quarta mostra 1 atendimento, "🎟️ Do plano: R$ 25", nada a mais nas entradas nem no dinheiro esperado; o faturado do Eduardo sobe R$ 25 e a comissão dele R$ 12,50. O saldo fica 3 de 4.

  Critérios de aceite:
  - o corte do plano entra no atendimento com o preço do plano dividido pelos usos;
  - o corte do plano conta no faturado e na comissão do barbeiro, mas não nas entradas do caixa;
  - o cliente com plano vem marcado como VIP nas opções do caixa;
  - no plano mensal, cada serviço com saldo gasta o saldo daquele serviço;
  - serviço sem saldo no plano mensal é cobrado e não tem sobrancelha grátis;
  - a aba Do plano lista os clientes com plano ativo e o saldo de cada serviço;
  - altera o cliente, o vendedor e a observação do plano;
  - barbeiro não vê nem mexe nos planos dos clientes.

### Decisões de 08/10/2026

- **📱 App do barbeiro abre no Ranking e mostra todos os barbeiros.** O app (`stallys-barbeiros.vercel.app`) deixa de ser só o Meu painel: a primeira tela é o **🏆 Ranking** do mês, e abrem também os **Barbeiros** (todos, com faturado e cortes do mês) e a tela de cada um (agenda do mês, próximos horários, cabelos cortados e clientes). O Meu painel continua lá. Abas no topo levam de uma tela à outra; o resto do sistema segue fechado, e qualquer outra tela leva ao Ranking.
  - **Valores:** a regra é a do sistema completo. O dono vê o faturado de todos; o barbeiro vê o próprio e só as posições dos outros.
  - **Indicações** aparecem no Ranking, mas no app não se registra nem se apaga (o app continua só leitura, fora a foto).
- **📷 Foto pela tela do barbeiro.** Tocando na foto (ou nas iniciais) da tela de um barbeiro, abre a câmera ou a galeria e a foto nova já vale. **Cada um troca a própria; o dono troca a de qualquer um.** Mesmas regras da foto da Equipe: JPG, PNG ou WebP de até 2 MB. Vale no app e no sistema completo.

  Exemplo: o Eduardo abre o app no celular e cai no Ranking de outubro. Na aba Barbeiros vê o Luan, o Neto e ele mesmo, com o próprio faturado (R$ 250,00) e, dos outros, só os cortes. Na tela dele, toca nas iniciais "E", tira uma selfie e a foto aparece no lugar das iniciais, no app e no sistema. Na tela do Neto a foto não tem a câmera.

  Critérios de aceite:
  - no app, entrar sem tela escolhida leva ao Ranking;
  - no app abrem Ranking, Barbeiros, a tela de cada barbeiro e o Meu painel; caixa, agenda e o resto levam ao Ranking;
  - no app, registrar ou apagar indicação dá 404;
  - o barbeiro troca a própria foto e recebe 403 na do colega; atendente e conta sem vínculo recebem 403;
  - o dono troca a foto de qualquer barbeiro;
  - foto que não é JPG, PNG ou WebP, ou com mais de 2 MB, é recusada com a mensagem em português.
- **🎟️ Aba Planos (pedido do Luan).** Item novo no menu lateral, para dono e atendentes (barbeiro não vê). Cada cliente com plano dentro da validade (ou combo com saldo) aparece num cartão com o nome, o plano, o **⏳ reloginho** dos dias que faltam (amarelo a 7 dias, vermelho a 3, "Vence hoje") e uma fileira de **quadradinhos por serviço** (Cabelo, Barba; o combo tem uma só): cada vinda preenche o próximo com o dia e quem atendeu. Com o caixa de hoje aberto, a aba tem **Registrar cliente no plano** (a mesma venda do Vender combo, com o dinheiro no caixa de hoje) e os botões **+ Cabelo**, **+ Barba** e **+ Cabelo e Barba**, que perguntam quem atendeu e lançam o atendimento no caixa de hoje pago pelo plano, igual ao 🎟️ Plano do lançamento. Sem caixa aberto, a aba só mostra.
- **💰 O plano entra no lucro corte a corte, não na venda.** O valor do corte do plano (preço ÷ usos, R$ 25 no Master) é o que conta no faturamento e no lucro, no dia em que o cliente vem. A venda do plano é dinheiro que entrou na gaveta: continua nas **entradas** do caixa e do Financeiro (para bater com a gaveta), mas **não** entra no faturamento nem no lucro. Muda o "a parte do plano fica fora do lucro" de 05/10.

  Exemplo: segunda, o Thiago compra o Plano Master (R$ 200) no Pix: o caixa de segunda tem R$ 200 a mais nas entradas e nada a mais no lucro. Quarta, o Eduardo corta o Thiago e o caixa lança com 🎟️ Plano: o lucro de quarta sobe R$ 25 (menos a comissão do Eduardo), a gaveta não muda e, na aba Planos, o quadradinho 1 de Cabelo fica com "✓ quarta · Eduardo".

  Critérios de aceite:
  - a aba Planos mostra cada cliente com um quadradinho por uso, o dia e quem atendeu, e os dias que faltam;
  - plano vencido, e combo sem validade já usado por inteiro, saem da aba;
  - "+ Cabelo" lança um atendimento pago pelo plano no caixa de hoje, com a comissão de quem atendeu;
  - não passa do saldo do serviço; sem quem atendeu, a tela pede "Escolha quem atendeu.";
  - sem o caixa de hoje aberto a aba só mostra, e barbeiro recebe 403;
  - a venda do plano entra nas entradas e não no lucro; cada corte do plano entra no lucro pelo valor dele.
- **Só três planos à venda (pedido do dono).** No caixa (Vender combo) e na aba Planos, a mesma lista: **Plano VIP** R$ 100 (4 cabelos), **Plano Premium** R$ 110 (2 cabelos e 2 barbas) e **Plano Master** R$ 200 (4 cabelos e 4 barbas), todos com **prazo de 30 dias**. Os combos do Clube de Vantagens saem de venda; quem já comprou segue com o saldo. O preço do VIP (R$ 25 por corte, como o Master) é *a confirmar com o Luan*.
- **Apagar plano à venda (29/11).** Em "Editar plano" há uma lixeira (só o dono). Plano que nunca foi vendido sai de vez; plano que já tem venda só sai da venda (fica inativo), e quem comprou segue com o saldo e o histórico.
- **Criar plano (29/11).** Na aba Planos o dono cria um plano novo: nome, preço, atendimentos e prazo. Vale como os outros: cada vinda gasta 1 atendimento (cabelo, barba ou os dois) e cada atendimento vale preço ÷ atendimentos. O nome não pode repetir o de outro plano, nem de um que saiu da venda.
- **🗑️ Excluir plano (pedido do dono).** No cartão da aba Planos, a lixeira apaga o plano lançado errado (ou de teste) com as vindas dele e os atendimentos dessas vindas; os caixas recalculam. Como a lixeira do caixa: só enquanto o caixa do dia da venda e o de cada vinda estão abertos; com algum já fechado, a tela recusa ("Esse plano tem venda ou vinda num caixa já fechado: não dá para excluir."). Dono e atendentes; barbeiro não.

## 7. Proposta de MVP

Substituir a planilha no dia a dia, usado pelo dono, pelas atendentes e pelos barbeiros:

1. **Agenda por barbeiro:** horários de trabalho configuráveis e agendamento com cliente + serviço(s). O almoço não é fixo: o barbeiro almoça quando tiver vaga.
2. **Fechar atendimento a partir da agenda:** o valor sai da tabela de serviços, a forma de pagamento é escolhida e a caixinha é opcional. Com isso some a digitação duplicada.
3. **Venda de produto e expositor** no mesmo caixa.
4. **Comissão e metas calculadas automaticamente**, seguindo a regra de cada barbeiro/nível, com o bônus.
5. **Planos:** saldo de cortes e validade, com aviso de vencimento.
6. **Fiado:** registro com data e baixa do pagamento.
7. **Relatórios:** faturamento do dia, da semana e do mês; ranking de barbeiros; histórico mês a mês.

8. **Avaliações:** contagem por atendente, com data (substitui a aba AVALIACOES).
9. **Despesas e caixinha:** lançamento por barbeiro, como nos blocos de gastos e caixinha da planilha.

Fora do MVP: lembretes automáticos por WhatsApp e controle de estoque. (O agendamento online pelo cliente saiu desta lista em 16/09/2026: ver §6.)

## 8. Perguntas em aberto

Nenhuma bloqueia o início, porque cada uma vira configuração com um valor inicial razoável. Ficam para validar com o Luan quando houver uma primeira versão para ele usar.

| # | Pergunta | Como o sistema trata até lá |
|---|---|---|
| 1 | Quem são Kevi e Jardel? | Barbeiros podem ser desativados sem perder o histórico |
| 2 | Como funciona o bônus de R$ 50? O que é "combo" e o que é "extra"? | Bônus configurável e desligado por padrão; combo = pacote de serviços com preço próprio |
| 3 | "Clientes perdidos" quer dizer falta? | O agendamento tem status "faltou", e o relatório de faltas substitui a lista |
| 4 | Os planos cobrem só corte? O que acontece com cortes não usados quando o plano vence? | O plano define quais serviços cobre e quantos usos; cortes não usados expiram com a validade |
| 5 | A meta de avaliações ("1;00") é R$ 1 por avaliação? | Só contagem por atendente; o valor fica configurável |
| 6 | Os gastos na aba do barbeiro são descontados da comissão dele? | Despesa tem a opção de ser "descontar da comissão", desligada por padrão |
| 7 | O que as atendentes e os barbeiros podem ver? | Permissões por papel, conforme a seção 6 |
