# WhatsApp

## Na Agenda (uso do dia a dia)
- Cada horário **agendado** de cliente com telefone tem o ícone verde do WhatsApp ao lado do "⋯".
- Clicar abre **o WhatsApp instalado no PC** (`whatsapp://send`), já na conversa com o número que o cliente cadastrou e com a mensagem escrita; o atendente só envia:

  > Olá, Rafa! Seu agendamento está confirmado ✅
  > Sábado, 5 de dezembro de 2026, às 14:00
  > Barbeiro: Eduardo
  > Serviços: Cabelo

- Só funciona no PC com o WhatsApp instalado (Windows/Mac). Sem o aplicativo, o clique não abre nada.

Código: `components/agenda/whatsapp-do-horario.tsx`, `components/logo-do-whatsapp.tsx`, `lib/whatsapp.ts` (`confirmacaoParaOCliente`, `numeroParaOWhatsapp`, `linkDoAppDoWhatsapp`). Teste: `lib/whatsapp.test.ts`.

## No link de agendamento (para o cliente)
- Depois de marcar, a tela "Tudo certo" mostra **Confirmar no WhatsApp**, que abre a conversa com a barbearia e a confirmação pronta.
- Só aparece com `MARCA_WHATSAPP` configurado na Vercel (projeto `stallys-barbearia`, com DDI e DDD, ex.: `5561999998888`). **Ainda não configurado.**

Código: `config/marca.php` (`whatsapp`), `MarcaData::$whatsapp`, `components/agendar/botao-do-whatsapp.tsx`. Teste: `tests/Feature/Http/Middleware/HandleInertiaRequestsTest.php`.
