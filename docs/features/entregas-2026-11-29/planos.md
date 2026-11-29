# Criar e apagar plano

Regras em `docs/negocio.md` (29/11). Só o dono (`PlanoPolicy::create` / `delete`).

## Criar
- Botão **➕ Novo plano** em Planos à venda: nome, preço, atendimentos e prazo.
- Entra à venda como os outros: mensal, cada vinda gasta 1 atendimento (cabelo, barba ou os dois).
- O nome não repete o de nenhum plano, nem dos que saíram da venda ("Já existe um plano com esse nome.").

Rota `POST planos/valores` (`planos.criar`). Código: `CriarPlano`, `CriarPlanoRequest`, `CriarPlanoData`; tela `components/planos/criar-plano.tsx`. Teste: `tests/Feature/Actions/Planos/CriarPlanoTest.php`.

## Apagar (lixeira no Editar plano)
- Plano **nunca vendido**: sai de vez.
- Plano **já vendido**: só sai da venda (`ativo = false`); quem comprou segue com o saldo e o histórico.

Rota `DELETE planos/valores/{plano}` (`planos.apagar`). Código: `ApagarPlano`, `ApagarPlanoRequest`; tela `components/planos/apagar-plano.tsx`. Teste: `tests/Feature/Actions/Planos/ApagarPlanoTest.php`.
