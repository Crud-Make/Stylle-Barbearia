# Link de agendamento com pagamento (Pix)

> **Status (03/11/2026):** desenho aprovado. **Etapa 1 feita** (servidor com gateway falso, desligada por padrão: `PAGAMENTO_NO_LINK=false`). Faltam as etapas 2 (telas), 3 (Appmax) e 4 (produção).
> Pedido do Luan (08/10): "link de agendamento pra mandar no zap COM pagamento pelo link".
> Base existente: `/agendar` (commit db6bd2e, `docs/negocio.md` §6, 16/09).

## 1. O que muda para o cliente

Hoje o cliente escolhe barbeiro, serviços, dia e horário, informa nome e WhatsApp, e o horário
entra direto na agenda. Com o pagamento:

0. A tela é pensada **para o celular** (o link é aberto pelo WhatsApp), uma etapa por vez.
1. As escolhas continuam as mesmas: **barbeiro** (cada cartão mostra o **próximo horário livre** dele,
   ex.: "Livre hoje às 16:30"), serviços, **dia** (cada dia mostra quantas vagas tem, ou "lotado") e
   **horário livre**. Só aparecem horários em que os serviços escolhidos cabem; horário de outro cliente,
   bloqueio e horário guardado esperando Pix ficam de fora. O botão final passa de **Marcar** para
   **Pagar R$ 45,00 no Pix**.
2. Abre a tela **Pague com Pix**, com o QR code, o botão **Copiar código Pix**, o resumo do horário e
   um relógio de **15:00** correndo.
3. O cliente paga no app do banco. Em poucos segundos a tela vira sozinha **Tudo certo, Thiago!
   Horário pago e confirmado**.
4. Se o relógio zerar sem pagamento, a tela mostra **O tempo acabou e o horário foi liberado** e o
   botão **Escolher de novo**.

Exemplo: às 10h02 o Thiago escolhe o Eduardo, Cabelo + Barba (R$ 45), quinta às 15h00. Até 10h17
o horário das 15h00 de quinta fica guardado para ele e ninguém mais consegue marcar nesse horário. Ele paga às 10h05:
o horário fica confirmado na agenda com o selo **💳 Pago**. Na quinta, o caixa lança o atendimento
já como pago, sem cobrar de novo.

## 2. Regras (decididas em 03/11)

| Regra | Decisão |
|---|---|
| Quanto paga | **Valor total** dos serviços escolhidos, pelo preço da tabela no momento da marcação (congelado) |
| É obrigatório? | **Sim.** Sem Pix pago, o horário não é confirmado |
| Reserva | O horário fica **guardado por 15 minutos** esperando o Pix. Venceu, volta a ficar livre |
| Forma de pagamento | **Só Pix** nesta versão (cartão fica para depois) |
| Devolução | **Não devolve.** Quem avisa com antecedência **remarca** com o pagamento já feito; quem falta perde |
| Antecedência para remarcar | **2 horas antes** *(proposta, confirmar com o Luan)* |
| Quem remarca | A atendente, na agenda (como hoje), a partir do WhatsApp do cliente. O pagamento acompanha o horário |
| Gateway | **Indefinido.** Construído com um contrato trocável; a Appmax é a candidata avaliada |
| Liga/desliga | O dono liga o pagamento no link nas configurações. Desligado (ou sem gateway configurado), o link funciona como hoje |

## 3. Casos que precisam de resposta

| # | Caso | Proposta |
|---|---|---|
| 1 | O cliente paga **depois** dos 15 min (ex.: no minuto 16) e o horário ainda está livre | Confirma o horário normalmente |
| 2 | Paga depois dos 15 min e **outro cliente já pegou** o horário | O pagamento fica como **"Pago sem horário"**, com aviso na agenda para a atendente remarcar ou devolver na mão |
| 3 | O cliente pede um serviço **a mais** na barbearia | O extra é lançado como outro atendimento, com a forma de pagamento escolhida no balcão. O atendimento do link continua com os serviços que foram pagos |
| 4 | **Faltou** com o horário pago | O valor entra no faturamento do dia como **falta paga**. Comissão do barbeiro: **não gera** *(confirmar com o Luan)* |
| 5 | Pediu para remarcar **com menos de 2 horas** de antecedência | A atendente decide. O sistema avisa "Fora do prazo de remarcação", mas deixa remarcar |
| 6 | O mesmo cliente abre dois Pix para horários diferentes | Pode, cada um com a própria reserva. O limite atual do link (8 por telefone/dia) continua |
| 7 | O gateway está fora do ar | A tela mostra "Não conseguimos gerar o Pix agora. Tente de novo em instantes ou chame a barbearia no WhatsApp." e o horário é liberado na hora |

## 4. Como o dinheiro aparece no sistema

- **Agenda:** horário esperando Pix aparece tracejado com **⏳ Aguardando Pix (12 min)**; pago aparece
  com **💳 Pago**; pago sem horário aparece num aviso no topo da agenda.
- **Caixa (no dia do corte):** ao fechar um atendimento pago pelo link, a forma de pagamento já vem
  como **Pago no link** e o valor não pode ser mudado. Esse dinheiro **não está na gaveta** (está na conta do
  gateway): aparece numa linha própria **Pago pelo link (já na conta)**, fora do "confere com a gaveta".
- **Faturamento e lucro:** contam no **dia do corte**, com a comissão normal do barbeiro (mesma ideia
  do plano: conta quando o cliente vem, não quando paga).
- **Financeiro:** uma linha **Recebido pelo link no mês**, para bater com o extrato do gateway.

## 5. Desenho técnico (resumo)

Segue o CLAUDE.md: Command com Form Request, Job em fila para a chamada externa, idempotência e
Query pura.

```
Cliente ── POST /agendar ──► AgendarPeloLinkRequest ──► AgendarPeloLink (Action)
                               cria agendamento "aguardando_pagamento" (reserva 15 min)
                               cria pagamento "pendente"
                               despacha GerarPix (Job) ──► Gateway.gerarPix()
           ◄── 202 + tela "Pague com Pix" (consulta a cada 3 s até o Pix e o "pago" chegarem)

Gateway ── POST /webhooks/pagamentos/{gateway} ──► grava o evento (único por pedido+evento), responde 200
                               despacha ConfirmarPagamento (Job)
                                 └─► Gateway.consultar(pedido)   ← não confia no aviso: pergunta ao gateway
                                 └─► pago? confirma o horário (ou "pago sem horário", caso 2)
```

- **Contrato `GatewayDePagamento`** com duas operações: `gerarPix(pagamento)` e `consultar(cobrancaId)`.
  Implementações: `GatewayFalso` (testes e desenvolvimento) e `GatewayAppmax` (quando escolhido).
- **Por que consultar o gateway:** a Appmax não assina o webhook (sem HMAC), então qualquer um poderia
  mandar um "pagou" falso. A confirmação só vale depois da consulta.
- **Idempotência:** a chave do formulário (já existe) + evento único por `pedido + evento` + o Job
  `ConfirmarPagamento` como `ShouldBeUnique` por pedido. Aviso repetido não confirma duas vezes.
- **Falhas:** Jobs com tentativas e espera crescente; o que falhar de vez vai para a `failed_jobs` (DLQ),
  sem travar a fila.
- **Reserva vencida:** a regra de vaga (`GarantirVagaNaAgenda`, `HorariosLivresQuery`) só conta
  "aguardando_pagamento" enquanto a reserva não venceu. Assim a vaga volta **sem depender de agendador**.
  Uma limpeza periódica só arruma o status depois.

### Banco

- `agendamentos.status`: novo valor `aguardando_pagamento`; nova coluna `reservado_ate` (nula).
- Tabela nova `pagamentos_do_link`: `agendamento_id`, `gateway`, `cobranca_id` (do gateway), `valor`,
  `status` (`pendente | pago | expirado | pago_sem_horario`), `pix_copia_e_cola`, `pix_qr`,
  `expira_em`, `pago_em`, `chave_idempotencia` (única).
- Tabela nova `eventos_de_pagamento`: `gateway`, `cobranca_id`, `evento`, `payload`, `processado_em`,
  com índice único `(gateway, cobranca_id, evento)`.
- `FormaPagamento`: novo caso `link` ("pago no link"), fora de `queEntramNoCaixa()`.

## 6. Decisão de infraestrutura (bloqueia a ida para produção)

A produção do Luan roda na **Vercel** (PHP serverless) com banco no Supabase. Lá **não existe
worker de fila nem agendador** rodando o tempo todo, e o CLAUDE.md proíbe chamada externa
pesada dentro da requisição. Caminhos:

| Caminho | Como fica |
|---|---|
| **A. Ir para a VPS antes (recomendado)** | O Stally's migra para a VPS, como já está planejado para a Instinto: worker de fila e agendador de verdade, Redis local. O link com pagamento liga depois da migração |
| B. Continuar na Vercel | O Job roda logo depois de responder (`afterResponse`) e o Vercel Cron chama a limpeza. Funciona, mas não tem nova tentativa de verdade nem DLQ, e no plano Hobby o cron é diário |

A construção (etapas 1 a 3) não depende dessa escolha; só a etapa 4 depende.

## 7. Etapas (cada uma para revisão antes da próxima)

1. **Backend com gateway falso:** estados, reserva de 15 min, Jobs, webhook, consulta, casos 1–7, testes.
2. **Telas:** "Pague com Pix", confirmação, tempo esgotado, selos da agenda, "Pago no link" no caixa
   (desenho aprovado antes).
3. **Adaptador da Appmax** no ambiente de testes deles (sandbox), com credencial de teste.
4. **Produção:** conta da Appmax no CNPJ do Luan (ação dele), URL do webhook cadastrada, infraestrutura
   da seção 6, ligar nas configurações.

## 8. Critérios de aceite

- marcar pelo link com pagamento ligado cria o horário "aguardando Pix" e mostra o Pix;
- durante os 15 min ninguém mais consegue marcar o mesmo horário; depois deles, consegue;
- o aviso de pago do gateway confirma o horário uma vez só, mesmo chegando repetido;
- aviso de pago que o gateway não confirma na consulta é ignorado;
- pago depois do horário ter sido pego vira "pago sem horário", com aviso na agenda;
- o atendimento de um horário pago entra no caixa como "Pago no link", fora da gaveta, e conta no faturamento do dia;
- com o pagamento desligado, o link funciona exatamente como hoje;
- gateway fora do ar: mensagem em português e o horário liberado.

## 9. Perguntas para o Luan

1. Até quantas horas antes dá para remarcar sem perder? (proposta: 2 h)
2. Falta com horário pago: o barbeiro ganha comissão? (proposta: não)
3. Ele já tem conta na Appmax ou foi indicação? Ela aceita barbearia (serviço) no CNPJ dele?
4. Cartão também, ou só Pix por enquanto? (proposta: só Pix)
