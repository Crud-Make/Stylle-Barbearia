# Link de agendamento

- Endereço: **https://stallys-barbearia.vercel.app/agendar**, sem login.
- Só funciona no sistema da barbearia. No app dos barbeiros (`stallys-barbeiros.vercel.app`) `/agendar` volta para o Ranking.
- Nenhuma tela do sistema mostra ou copia o link: é só o endereço.
- A página não tem tags de prévia (`og:`), então no WhatsApp o link vai sem cartão com imagem e descrição.

## Para onde vai o horário marcado
- Entra direto na **Agenda**, na coluna do barbeiro escolhido, com 🔗 ("Marcado pelo cliente no link").
- O cliente é achado pelo telefone; se é novo, é cadastrado em Clientes com o nome digitado.
- Janela: de 1 hora antes até alguns dias à frente (`JanelaDoLink`).
- Com `PAGAMENTO_NO_LINK` ligado, o horário fica guardado esperando o Pix e aparece com 💳 depois de pago; desligado (padrão), entra direto.

Código: `routes/agendar.php`, `AgendarController`, `AgendarPeloLink`.
