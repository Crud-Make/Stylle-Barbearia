-- Gerado por scripts/extrair_planilha.py a partir de PLANILHA(1).xlsx. Não editar à mão.

insert into public.configuracoes (chave, valor) values
  ('nome_barbearia', '"Stally''s Barbearia"'::jsonb),
  ('chave_pix', '"38.112.729.0001-22"'::jsonb),
  ('fuso_horario', '"America/Sao_Paulo"'::jsonb);

insert into public.profissionais (id, nome, papel, faz_atendimento, nivel, ativo) values
  ('6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'Luan', 'dono', true, null, true),
  ('4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'Eduardo', 'barbeiro', true, 3, true),
  ('37c9afa8-39f2-584b-b2f2-e068ab268da4', 'Neto', 'barbeiro', true, 1, true),
  ('a1c1000a-ac08-5843-afba-8e914b78646b', 'Ariele', 'atendente', false, null, true),
  ('6ea0197c-2e6f-5fa8-ab94-ba482a0dac99', 'Alessandra', 'atendente', false, null, true);

insert into public.horarios_trabalho (id, profissional_id, dia_semana, inicio, fim, almoco_inicio, almoco_fim) values
  ('af505b19-755a-5e81-985a-257885126da4', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 1, '09:00', '20:00', null, null),
  ('ccf3e1cd-c058-55ee-ae65-e9c027a4eeb4', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 2, '09:00', '20:00', null, null),
  ('cd9af2fb-6b1e-5f24-afe7-1ddbb57c22dd', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 3, '09:00', '20:00', null, null),
  ('4566beeb-babe-5a86-951b-0d2e3a0ed755', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 4, '09:00', '19:00', null, null),
  ('49ccf7d6-8b61-5539-8580-7f22ad1fc467', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 5, '09:00', '20:00', null, null),
  ('8b06a3bf-d66f-5343-bdf9-339983d1f066', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 6, '09:00', '19:00', null, null),
  ('6b081118-926d-5323-aa27-76ea187b0f8c', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 1, '09:00', '20:00', null, null),
  ('e6c16821-6dae-535e-8d43-4e4980ca8554', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 2, '09:00', '20:00', null, null),
  ('a881e822-0846-55cd-a168-817de46ffcd1', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 3, '09:00', '20:00', null, null),
  ('412aa280-723c-570e-ac27-ec6bef03b822', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 4, '09:00', '20:00', null, null),
  ('3a0571ee-f340-5fa1-95b9-96de23424673', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 5, '09:00', '20:00', null, null),
  ('99e238a6-789a-547a-9b91-1e459ff64b3e', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 6, '09:00', '20:00', null, null),
  ('7622716f-379f-5cda-ac8e-d307f8cce06a', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 1, '08:00', '18:00', '12:00', '13:00'),
  ('dd1518a9-267e-5aab-84cf-614ca85ad19f', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 2, '08:00', '18:00', '12:00', '13:00'),
  ('78fd4c4e-5530-5741-a317-31e923152703', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 3, '08:00', '18:00', '12:00', '13:00'),
  ('a4795db3-fb34-5692-9d26-5bc51e670273', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 4, '08:00', '18:00', '12:00', '13:00'),
  ('bc8f87ed-be07-5ec5-beaa-f2cbe698a9f5', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 5, '08:00', '18:00', '12:00', '13:00'),
  ('bcee66fe-4a1b-52b2-b120-36dc040694c2', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 6, '08:00', '18:00', '12:00', '13:00');

insert into public.regras_comissao (profissional_id, periodo) values
  ('37c9afa8-39f2-584b-b2f2-e068ab268da4', 'semanal'),
  ('4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'semanal');

insert into public.regras_comissao_faixas (profissional_id, a_partir_de, percentual) values
  ('37c9afa8-39f2-584b-b2f2-e068ab268da4', 0, 40),
  ('4eff4f73-ba2c-59ab-bc34-a41b1966e780', 0, 50),
  ('4eff4f73-ba2c-59ab-bc34-a41b1966e780', 30, 60);

insert into public.metas (id, profissional_id, periodo, atendimentos) values
  ('19852c6b-fa3e-5a1a-8c24-a058a6d5ec09', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'semanal', 55),
  ('33c881f5-d301-5e92-a0fc-472141db793c', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'semanal', 30),
  ('f0bd9281-5b05-5399-ab3f-58495d258f60', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 'semanal', 12),
  ('cdfd84dc-35a6-5ffe-a50a-d1a5b696ed45', null, 'mensal', 300);

insert into public.regras_bonus (id, profissional_id, periodo, valor, min_atendimentos, min_produtos, min_combos, min_extras, ativo) values
  ('d11a4753-24f2-52b5-88a7-277fad915b93', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'semanal', 50, 30, 3, 1, 0, false),
  ('178219a8-1f70-5a58-95e9-d6c160f9a2f6', '37c9afa8-39f2-584b-b2f2-e068ab268da4', 'semanal', 50, 12, 1, 0, 1, false);

insert into public.servicos (id, nome, categoria, preco, duracao_min, ativo) values
  ('bcb548a9-47a8-5fe6-99ad-c1c392a210a0', 'Cabelo', 'comum', 30, 60, true),
  ('c52e7a50-d81a-5714-8a5a-d627be141c96', 'Matização', 'extra', 30, 30, true),
  ('2b775ff2-be59-5194-abbf-81b0c9eb01ed', 'Barba', 'comum', 30, 30, true),
  ('5dbc2b3f-9a5e-5622-ae01-542ddf0a4e9d', 'Pigmentação', 'extra', 30, 30, true),
  ('b4ab71c4-2aae-505a-960b-efec44a83560', 'Pezinho', 'comum', 15, 15, true),
  ('9d6a4747-0e79-5f1a-80ad-c6aa2176aa3b', 'Alisante', 'extra', 30, 30, true),
  ('cba9984a-d814-5c5e-91ca-d4726594c94b', 'Sobrancelha', 'comum', 10, 15, true),
  ('10d05a4c-8ef7-5553-9180-232b848e9145', 'Hidratação', 'extra', 30, 30, true),
  ('77cf3c0a-8cd3-5e65-a365-38bdf3fd9735', 'Hidratação de barba', 'comum', 30, 30, true),
  ('b9af160a-e4a2-5502-a22b-cf4fbb4bdd1e', 'Reconstrução', 'extra', 30, 30, true),
  ('08f77627-96d2-5b7a-985a-014d0a628f98', 'Camuflagem', 'extra', 30, 30, true),
  ('33667395-768b-52e2-9282-8c19c8eb6d94', 'Epilação de nariz', 'extra', 20, 15, true),
  ('4caedcc2-b560-576a-accb-6b42852a4fd8', 'Epilação de ouvido', 'extra', 20, 15, true),
  ('a4d37cb5-1b5f-5142-a63e-1e8bd7cc8862', 'Luzes', 'extra', 120, 120, true),
  ('099ee8dd-fd55-592a-a658-073021ae8096', 'Luzes platinadas', 'extra', 140, 120, true),
  ('41ed5ec9-b56c-5d5f-b477-b1f0bf43fa70', 'Descoloração', 'extra', 130, 120, true),
  ('554f0319-4910-5476-a691-4c31aacc5e4f', 'Nevou', 'extra', 180, 120, true);

insert into public.produtos (id, nome, tipo, preco, comissao_percentual, ativo) values
  ('fe06f7ab-a839-5273-9f6a-a02727523d97', 'Pomada grande', 'revenda', 25, 20, true),
  ('abcbe611-e5f3-51fe-ba01-6ad732349952', 'Heineken', 'expositor', 10, null, true),
  ('1170dfb6-1567-5dfa-960c-ae7b35fb358b', 'Pomada pequena', 'revenda', 15, null, true),
  ('7e3c5224-eb5b-52f4-877d-e440644d114c', 'Água com gás', 'expositor', 3, null, true),
  ('cbebed10-6035-59c9-9efc-bf6546771461', 'Balm para barba', 'revenda', 40, null, true),
  ('a8dda730-d1af-526e-8877-6b998eeb3a84', 'Água sem gás', 'expositor', 3, null, true),
  ('bede1c96-1e99-5205-8116-d265a5d41e5a', 'Óleo para barba', 'revenda', 40, null, true),
  ('81e5d2ce-7ce1-51dc-878c-28b01352b425', 'Refrigerante', 'expositor', 5, null, true),
  ('eeceafa7-3e1f-5f9b-9c3d-161f7cb9c304', 'Minoxidil', 'revenda', 80, 33.33, true),
  ('e6785ac5-7c9a-5cca-a0f0-5e7e8c87c6fd', 'Pente garfo', 'revenda', 20, null, true),
  ('882f8c3d-a8f7-561c-8938-b3bea39968ad', 'Bucha nudred', 'revenda', 20, null, true),
  ('eafe0203-a09b-509a-93a8-bf55d3d92b8c', 'Derma roller', 'revenda', 20, null, true),
  ('ed53b3b7-e2ce-530f-8642-54d373b5ac00', 'Gola (pacote)', 'revenda', 40, null, true),
  ('e23667c6-285a-544b-a3a9-7a02ff106724', 'Gola (unidade)', 'revenda', 10, null, true),
  ('cbf78dbe-4f65-5a53-a8cc-238a672d251e', 'Leave-in', 'revenda', 40, 25, true),
  ('ee33ddf8-a3ab-592d-91ac-c8d97da8061c', 'Escova redonda azul', 'revenda', 40, null, true),
  ('a308d95f-2701-55fb-a846-e04780e2427d', 'Kit', 'revenda', 110, null, true);

insert into public.planos (id, nome, preco, quantidade_usos, validade_dias, ativo) values
  ('ab35f4ed-fa6a-580e-8e6b-7a02c5b49c77', 'Master', 200, 4, 60, true),
  ('78a12c3e-90eb-5d93-9ff5-d17f742a0513', 'Premium', 110, 2, 30, true);

insert into public.plano_servicos (plano_id, servico_id) values
  ('ab35f4ed-fa6a-580e-8e6b-7a02c5b49c77', 'bcb548a9-47a8-5fe6-99ad-c1c392a210a0'),
  ('78a12c3e-90eb-5d93-9ff5-d17f742a0513', 'bcb548a9-47a8-5fe6-99ad-c1c392a210a0');

insert into public.clientes (id, nome, telefone, observacao) values
  ('5360e892-26d0-52b8-bf85-2e2702ac3fe5', 'Adriel', null, null),
  ('60fa87cc-1740-5867-8a79-155a9576d662', 'Alex', null, null),
  ('7856ab49-3b4a-5e43-9edd-642066a10433', 'Allan', null, null),
  ('90772889-4bc9-53cd-807a-0b1150142c83', 'Ana', null, null),
  ('8dcd63e1-3733-5778-a9a5-b79fe24f204c', 'Andre', null, null),
  ('8530a32e-8c32-50b1-826e-63260315cc50', 'Any', null, null),
  ('18addf1a-695c-56e8-98b5-59731d56e2ff', 'Bernado', null, null),
  ('a014f33e-5582-5086-8c1f-5553722f8183', 'Bondifica', null, null),
  ('04461b58-3ca6-54e7-bef7-27dea9b1aa42', 'Carina', null, null),
  ('dbbeedd2-79c3-55d3-9b9c-8b073e30d165', 'Clarice', null, 'marcado como kids na agenda'),
  ('4a40cf07-5660-5172-93ed-00619fa0b75e', 'Daniel', null, null),
  ('ac4f9890-d389-551a-856e-c28e40527708', 'Daniel Cafuba', null, null),
  ('ded45bb5-6237-55be-8c5a-7937ab758dde', 'Dany', null, 'marcado como kids na agenda'),
  ('ed3be889-d3ae-53be-8c82-ea286df65a45', 'Davi', null, null),
  ('35635ac3-ce61-5e85-b429-3e16c3ae97da', 'David', null, null),
  ('cc06409a-01d3-5677-92b8-331001b59d96', 'Denilson', null, null),
  ('a37fd42e-e590-57ed-aa56-968c34f62320', 'Emerson', null, null),
  ('4e240246-1d3a-5f1f-9cbc-138e064b2db5', 'Glenner', null, null),
  ('0bdfefcd-6b5c-5cd4-a68a-962abb683e48', 'Guilherme', null, null),
  ('5939f479-16f2-52e8-a67c-80cd0ce2a773', 'Gustavo', null, null),
  ('6063a442-0e8c-5e99-8e58-c4de47eaa03f', 'Igor', null, null),
  ('e24c8595-404a-5899-b609-36218ea09996', 'Jaque', null, null),
  ('70c40f05-2550-5938-9a3a-c776969c66c0', 'Joao', null, null),
  ('3e96950a-7b61-5b6f-b72f-6453000d6806', 'Jorge', null, null),
  ('59d96038-46e5-5146-9aec-447846695c9a', 'Judete', null, null),
  ('b7e7f5f7-d11d-5e27-b441-5b5ec9aa0ca1', 'Kaique', null, null),
  ('c25d7384-9fa4-587b-979f-af2e9288baf7', 'Lasaro', null, null),
  ('71de87c7-0133-51c0-ad4b-6bc62330364c', 'Lemuel', null, null),
  ('6f1aaf9f-a5ff-5ea1-ae29-92ac6c9ab341', 'Luis', null, null),
  ('334b7fe5-bb8a-57c9-8f4a-d08577d60787', 'Mamao', null, null),
  ('61e889e9-b31c-5a37-92b6-233f73c71d8b', 'Mauricio', null, null),
  ('b0f7955c-e985-5fa1-9894-55575a6829de', 'Miguel', null, null),
  ('bb92a50b-ee7b-5283-a4c9-aa38b751b273', 'Mirelton', null, null),
  ('27ef51c1-97c8-5239-a451-bc3efc82384e', 'Moises', null, null),
  ('42865cbf-3084-5a14-9eee-8a09a89af8b3', 'Negao', null, null),
  ('8f39e1af-829e-5c2b-8a55-40f35007da01', 'Neto', null, null),
  ('abc084cc-fa97-5972-931c-e527634a1fce', 'Pablo', null, null),
  ('b8a67a0b-49f1-505c-80bc-dfca0bc901f7', 'Pedro', null, null),
  ('f23f8017-afc8-5928-9c03-9dd765706841', 'Pedro Quixaba', null, null),
  ('3f9e0b2b-d1ee-58b6-b7d6-375bc04d5c4d', 'Raquel', null, null),
  ('91341575-bcb4-586b-9ead-f75bb51f35fc', 'Ricardo', null, null),
  ('2cbd7a40-a745-5ab1-a59d-df698ff9b34b', 'Rikelme', null, null),
  ('768f92a2-e318-5ad0-b94c-ed9e51aec595', 'Sabrina', null, null),
  ('4a1c9e1d-35b9-59bf-b0cc-28125fd0fdb7', 'Samuel', null, null),
  ('36458fb0-6c80-5632-a51c-5fc374e55efa', 'Samuka', null, null),
  ('1bd32208-6aec-582c-9c9c-85ca9ff5298a', 'Trindade', null, null),
  ('cfeab759-d842-53df-a730-fbf16237b83d', 'Vitor', null, null);

insert into public.agendamentos (id, profissional_id, cliente_id, inicio, fim, status, observacao) values
  ('cd393cbe-9f82-5c24-b992-4dec719ef779', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'ded45bb5-6237-55be-8c5a-7937ab758dde', '2026-09-07 09:00-03:00', '2026-09-07 09:30-03:00', 'agendado', 'kids'),
  ('f4809f6d-cadf-5f1d-9346-43d7ac32da4e', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '8f39e1af-829e-5c2b-8a55-40f35007da01', '2026-09-07 10:00-03:00', '2026-09-07 10:30-03:00', 'atendido', null),
  ('df3a0cd4-9179-5e64-b029-605ac316bf5a', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '42865cbf-3084-5a14-9eee-8a09a89af8b3', '2026-09-07 11:00-03:00', '2026-09-07 11:30-03:00', 'agendado', null),
  ('749e8713-7563-5bf9-999f-1fc49d6ed546', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '5360e892-26d0-52b8-bf85-2e2702ac3fe5', '2026-09-07 12:00-03:00', '2026-09-07 12:30-03:00', 'atendido', null),
  ('725a774d-b816-5ddb-bc8e-b6ef2d0a0235', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'f23f8017-afc8-5928-9c03-9dd765706841', '2026-09-07 15:00-03:00', '2026-09-07 15:30-03:00', 'agendado', null),
  ('3915b76c-ef60-5dda-8d99-a7c35e6ae351', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'dbbeedd2-79c3-55d3-9b9c-8b073e30d165', '2026-09-07 16:00-03:00', '2026-09-07 16:30-03:00', 'agendado', 'kids'),
  ('f85af0e5-94fd-55a8-bd08-4b0b1a2324fd', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '04461b58-3ca6-54e7-bef7-27dea9b1aa42', '2026-09-08 13:00-03:00', '2026-09-08 13:30-03:00', 'atendido', null),
  ('bb5a0993-e920-55c2-b864-48d103a88f0a', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '5939f479-16f2-52e8-a67c-80cd0ce2a773', '2026-09-08 13:30-03:00', '2026-09-08 14:00-03:00', 'atendido', null),
  ('b6e1d967-5eea-5248-8001-823640d2d671', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '768f92a2-e318-5ad0-b94c-ed9e51aec595', '2026-09-08 14:00-03:00', '2026-09-08 14:30-03:00', 'atendido', null),
  ('48749ecd-2284-5b3f-9fe0-c11ae2481244', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'bb92a50b-ee7b-5283-a4c9-aa38b751b273', '2026-09-08 17:00-03:00', '2026-09-08 17:30-03:00', 'atendido', null),
  ('b3d1334f-1894-562e-b34d-6783f65c6555', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'abc084cc-fa97-5972-931c-e527634a1fce', '2026-09-08 18:00-03:00', '2026-09-08 18:30-03:00', 'atendido', null),
  ('76d0421c-ff9d-547b-be31-3cce535fb962', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '3e96950a-7b61-5b6f-b72f-6453000d6806', '2026-09-08 19:00-03:00', '2026-09-08 19:30-03:00', 'atendido', null),
  ('d82c6756-4dd7-5248-b579-6629c461988d', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '27ef51c1-97c8-5239-a451-bc3efc82384e', '2026-09-09 09:00-03:00', '2026-09-09 09:30-03:00', 'atendido', null),
  ('fe482dac-26de-5181-a087-05466fe66f04', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'b7e7f5f7-d11d-5e27-b441-5b5ec9aa0ca1', '2026-09-09 10:00-03:00', '2026-09-09 10:30-03:00', 'atendido', null),
  ('061f330f-3167-5b06-9131-4e6b90bd2bdf', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '70c40f05-2550-5938-9a3a-c776969c66c0', '2026-09-09 11:00-03:00', '2026-09-09 11:30-03:00', 'agendado', null),
  ('2666a876-2f5e-507d-a4ec-60be85dd63c7', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '8530a32e-8c32-50b1-826e-63260315cc50', '2026-09-09 13:00-03:00', '2026-09-09 13:30-03:00', 'agendado', null),
  ('b7bcbb72-86bd-579f-aadd-6024f129b0aa', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '35635ac3-ce61-5e85-b429-3e16c3ae97da', '2026-09-10 17:00-03:00', '2026-09-10 17:30-03:00', 'agendado', null),
  ('3b96a8ad-6d62-5e0a-b8fd-f0c8e9f36960', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-09-11 14:00-03:00', '2026-09-11 14:30-03:00', 'agendado', 'kids'),
  ('039eb9ec-e53e-5b6b-b480-94af04442171', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'ed3be889-d3ae-53be-8c82-ea286df65a45', '2026-09-11 14:30-03:00', '2026-09-11 15:00-03:00', 'agendado', null),
  ('4b5ee5a1-9aa4-50e1-b0b6-ed1764e5d1b7', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '3f9e0b2b-d1ee-58b6-b7d6-375bc04d5c4d', '2026-09-12 17:00-03:00', '2026-09-12 17:30-03:00', 'agendado', null),
  ('b19e9b8b-e9bb-5609-91ea-928bc0fc17c1', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'ed3be889-d3ae-53be-8c82-ea286df65a45', '2026-09-07 15:00-03:00', '2026-09-07 15:30-03:00', 'agendado', null),
  ('ca2c66fd-3374-5511-aa2d-804cd7e1d879', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '7856ab49-3b4a-5e43-9edd-642066a10433', '2026-09-09 18:00-03:00', '2026-09-09 18:30-03:00', 'atendido', null),
  ('54389320-e1fb-5d49-ab81-c2bc15c2f87a', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '334b7fe5-bb8a-57c9-8f4a-d08577d60787', '2026-09-11 12:00-03:00', '2026-09-11 12:30-03:00', 'agendado', null);

insert into public.bloqueios_agenda (id, profissional_id, inicio, fim, motivo) values
  ('13c0cbff-b29d-5848-b0b4-22a4623b933f', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '2026-09-08 15:00-03:00', '2026-09-08 18:00-03:00', 'marcado com x na agenda'),
  ('751269aa-a1a9-53f2-9f26-118fd6a80580', '37c9afa8-39f2-584b-b2f2-e068ab268da4', '2026-09-07 13:00-03:00', '2026-09-07 18:00-03:00', 'marcado com x na agenda');

insert into public.atendimentos (id, agendamento_id, profissional_id, cliente_id, data, hora, valor, forma_pagamento, caixinha, observacao) values
  ('8860374a-d2dd-591b-8685-b8218bb20fae', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '18addf1a-695c-56e8-98b5-59731d56e2ff', '2026-09-07', null, 30, 'pix', 0, null),
  ('414a46c0-dbb3-5a14-95b9-0726bac9cf0e', 'f4809f6d-cadf-5f1d-9346-43d7ac32da4e', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '8f39e1af-829e-5c2b-8a55-40f35007da01', '2026-09-07', '10:00', 30, 'pix', 0, null),
  ('2d487ce1-8e1f-501c-be35-5cad45e51329', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '71de87c7-0133-51c0-ad4b-6bc62330364c', '2026-09-07', null, 30, 'pix', 0, null),
  ('257e89ec-cb55-5a77-b506-120a2fedf3e5', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'a37fd42e-e590-57ed-aa56-968c34f62320', '2026-09-07', null, 30, 'pix', 0, null),
  ('a1e79cdf-a414-5c5e-bd5d-75a9089cc8bb', '749e8713-7563-5bf9-999f-1fc49d6ed546', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '5360e892-26d0-52b8-bf85-2e2702ac3fe5', '2026-09-07', '12:00', 30, 'pix', 0, null),
  ('ea7b7176-9052-5dc5-8d93-03094c72d92b', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-09-07', null, 30, 'pix', 0, 'sem nome do cliente na planilha'),
  ('11c66796-71de-5c22-969b-7be663958196', 'f85af0e5-94fd-55a8-bd08-4b0b1a2324fd', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '04461b58-3ca6-54e7-bef7-27dea9b1aa42', '2026-09-08', '13:00', 30, 'dinheiro', 0, null),
  ('377b9815-e900-519e-a044-ea5a46f38e4b', 'bb5a0993-e920-55c2-b864-48d103a88f0a', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '5939f479-16f2-52e8-a67c-80cd0ce2a773', '2026-09-08', '13:30', 130, 'pix', 0, null),
  ('d8a9b161-5f4a-54d9-ae15-090cba7d0613', 'b6e1d967-5eea-5248-8001-823640d2d671', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '768f92a2-e318-5ad0-b94c-ed9e51aec595', '2026-09-08', '14:00', 30, 'dinheiro', 0, null),
  ('78c0fda4-df1a-5b1a-8661-71edb6fce7d6', '48749ecd-2284-5b3f-9fe0-c11ae2481244', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'bb92a50b-ee7b-5283-a4c9-aa38b751b273', '2026-09-08', '17:00', 60, 'pix', 0, null),
  ('20bcbd7e-701f-5c23-bc63-8c4e8a2e2876', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '36458fb0-6c80-5632-a51c-5fc374e55efa', '2026-09-08', null, 60, 'pix', 0, null),
  ('eb89e823-f876-5ae9-92e9-81fef84aa3bf', 'b3d1334f-1894-562e-b34d-6783f65c6555', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'abc084cc-fa97-5972-931c-e527634a1fce', '2026-09-08', '18:00', 60, 'cartao', 0, null),
  ('268fb1c0-4a28-5f92-bb6e-12993333d017', '76d0421c-ff9d-547b-be31-3cce535fb962', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '3e96950a-7b61-5b6f-b72f-6453000d6806', '2026-09-08', '19:00', 60, 'pix', 0, null),
  ('4bcd82b3-114f-5632-bc46-eb67437d9566', 'd82c6756-4dd7-5248-b579-6629c461988d', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '27ef51c1-97c8-5239-a451-bc3efc82384e', '2026-09-09', '09:00', 100, 'dinheiro', 0, null),
  ('8c003acb-1d24-5c41-9b61-bd5f7b6e69c8', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '4a1c9e1d-35b9-59bf-b0cc-28125fd0fdb7', '2026-09-09', null, 30, 'dinheiro', 0, null),
  ('5e87bdfe-0401-5638-bc0f-79de4a4cf063', 'fe482dac-26de-5181-a087-05466fe66f04', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', 'b7e7f5f7-d11d-5e27-b441-5b5ec9aa0ca1', '2026-09-09', '10:00', 30, 'pix', 0, null),
  ('816771c6-1a71-53b2-9cc3-001a9524f9ad', null, '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '5939f479-16f2-52e8-a67c-80cd0ce2a773', '2026-09-09', null, 30, 'dinheiro', 0, null),
  ('c7d3575c-1086-5413-9b8e-73eb9a8047a2', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '4a40cf07-5660-5172-93ed-00619fa0b75e', '2026-09-09', null, 30, 'pix', 0, null),
  ('e4a6290b-2693-5d93-89a4-f218c946c07f', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', null, '2026-09-09', null, 30, 'pix', 0, 'cliente anotado como ''senhor'''),
  ('82a1db23-cb71-58d1-ac7a-902240083863', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'cfeab759-d842-53df-a730-fbf16237b83d', '2026-09-09', null, 30, 'cartao', 0, null),
  ('4017ad1c-5426-5041-ad30-aed82d120628', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '61e889e9-b31c-5a37-92b6-233f73c71d8b', '2026-09-09', null, 30, 'cartao', 0, null),
  ('c63123c5-8078-5d2e-ba55-7db49e865006', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '0bdfefcd-6b5c-5cd4-a68a-962abb683e48', '2026-09-09', null, 30, 'pix', 0, null),
  ('24966e6d-a2f4-5758-a6d0-f526a60c4d44', 'ca2c66fd-3374-5511-aa2d-804cd7e1d879', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '7856ab49-3b4a-5e43-9edd-642066a10433', '2026-09-09', '18:00', 30, 'dinheiro', 0, null),
  ('e8815b5b-f2e4-5ec6-b0f9-6e44608a0814', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', 'cfeab759-d842-53df-a730-fbf16237b83d', '2026-09-09', null, 25, 'pix', 0, null),
  ('d08f14c2-5428-5ebf-8bf2-ef606f55130e', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '4e240246-1d3a-5f1f-9cbc-138e064b2db5', '2026-09-10', null, 20, 'dinheiro', 0, null),
  ('eca8c9ad-6406-5311-8d02-92c172bf4bfd', null, '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '1bd32208-6aec-582c-9c9c-85ca9ff5298a', '2026-09-10', null, 25, 'pix', 0, null),
  ('e0d31307-20f1-5508-bb32-916405b8a917', null, '37c9afa8-39f2-584b-b2f2-e068ab268da4', '90772889-4bc9-53cd-807a-0b1150142c83', '2026-09-07', null, 30, 'pix', 0, null),
  ('08e40293-da97-5c2f-b0b7-4fce6e0e6904', null, '37c9afa8-39f2-584b-b2f2-e068ab268da4', '8dcd63e1-3733-5778-a9a5-b79fe24f204c', '2026-09-08', null, 30, 'pix', 0, null),
  ('57b9c8c3-a8b2-548c-9225-a2f94f6dd211', null, '37c9afa8-39f2-584b-b2f2-e068ab268da4', 'b0f7955c-e985-5fa1-9894-55575a6829de', '2026-09-08', null, 30, 'pix', 0, null);

insert into public.vendas (id, produto_id, vendedor_id, cliente_id, data, quantidade, valor_total, comissao_valor, forma_pagamento, observacao) values
  ('6083d1d0-8c09-52ea-af8d-100ed60d493f', '81e5d2ce-7ce1-51dc-878c-28b01352b425', null, null, '2026-08-24', 2, 10, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('652a7bdd-f216-5365-95ca-6261010c01f8', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-24', 1, 3, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('07dca7f5-1da6-5ef9-9e3b-52923cfb5475', '81e5d2ce-7ce1-51dc-878c-28b01352b425', null, null, '2026-08-24', 1, 5, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('d7cca874-299f-5c98-87d4-0441852d5abe', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-24', 1, 3, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('06aad9be-db12-5d28-bb43-066b2d5be38f', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-24', 1, 3, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('2a8b33c0-a153-5b7f-8fb8-be02ea99dfc4', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-24', 1, 3, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('b6af9e30-93a2-5a13-bd58-21177b680f6a', '81e5d2ce-7ce1-51dc-878c-28b01352b425', null, null, '2026-08-31', 1, 5, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('60848b05-2822-51f2-9039-4a8458410624', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-31', 1, 3, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('bbf17ef5-0a73-5dfb-816d-9f4e4adc7470', '81e5d2ce-7ce1-51dc-878c-28b01352b425', null, null, '2026-08-31', 1, 5, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('b473552b-914e-5729-a2ed-c83796497e82', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-31', 1, 3, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('8001a95e-a319-53c6-ac86-415fc6a69305', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-08-31', 1, 3, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('e787d517-6d1e-57d2-8a74-15d2288434c3', 'a8dda730-d1af-526e-8877-6b998eeb3a84', null, null, '2026-09-07', 1, 3, 0, null, 'semana 3 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('29c592ff-4f6a-5ff9-88d5-a9b545b763d9', 'a308d95f-2701-55fb-a846-e04780e2427d', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-24', 1, 110, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('9aac7fb6-03fc-585f-8903-a5f111f277a5', 'fe06f7ab-a839-5273-9f6a-a02727523d97', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-24', 1, 25, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('2c6a2324-bad7-5283-bf6f-6d34cbad40b7', 'fe06f7ab-a839-5273-9f6a-a02727523d97', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-24', 1, 25, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('e3121a1c-427b-59c2-bf46-959a8d0e8e3c', 'a308d95f-2701-55fb-a846-e04780e2427d', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-24', 1, 110, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('6d43b2ce-bd85-5834-a4c9-f1789da5ef9c', 'fe06f7ab-a839-5273-9f6a-a02727523d97', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-24', 1, 25, 0, null, 'semana 1 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('5e09baa0-f3aa-53f5-81f3-80e3499d48b1', 'cbf78dbe-4f65-5a53-a8cc-238a672d251e', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-31', 1, 35, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('fdcee3ff-f45f-5a44-89e1-83b3cf107321', 'ee33ddf8-a3ab-592d-91ac-c8d97da8061c', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', null, '2026-08-31', 1, 35, 0, null, 'semana 2 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha'),
  ('3cb23602-3bdf-5c16-b90d-58f13784f2e6', 'fe06f7ab-a839-5273-9f6a-a02727523d97', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', null, '2026-09-07', 1, 25, 0, null, 'semana 3 da aba VENDAS; importado da planilha; data aproximada; comissão não registrada na planilha');

insert into public.assinaturas (id, plano_id, cliente_id, vendedor_id, inicio, fim, valor_pago, forma_pagamento, observacao) values
  ('d425906d-6d85-5db6-8af4-4febfb9ca03b', 'ab35f4ed-fa6a-580e-8e6b-7a02c5b49c77', 'b8a67a0b-49f1-505c-80bc-dfca0bc901f7', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '2026-08-08', '2026-10-07', 200, null, 'início = data do 1º corte; data da compra não registrada'),
  ('81e3f0a7-71c6-5743-b93e-7c8550d5a2a6', 'ab35f4ed-fa6a-580e-8e6b-7a02c5b49c77', '334b7fe5-bb8a-57c9-8f4a-d08577d60787', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '2026-08-07', '2026-10-06', 200, null, 'início = data do 1º corte; data da compra não registrada'),
  ('ae9fd50c-eabe-5ec6-9c80-a0d705d070ee', 'ab35f4ed-fa6a-580e-8e6b-7a02c5b49c77', 'cc06409a-01d3-5677-92b8-331001b59d96', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '2026-05-02', '2026-07-01', 200, null, 'início = data do 1º corte; data da compra não registrada');

insert into public.assinatura_usos (id, assinatura_id, data, atendimento_id) values
  ('2a0af0f7-921f-59da-b79c-8d24196d0dc9', 'd425906d-6d85-5db6-8af4-4febfb9ca03b', '2026-08-08', null),
  ('ebd28288-6235-5551-bd83-942afa56b06a', '81e3f0a7-71c6-5743-b93e-7c8550d5a2a6', '2026-08-07', null),
  ('8a131009-301e-57b8-8dc7-f1ef8565dbf9', 'ae9fd50c-eabe-5ec6-9c80-a0d705d070ee', '2026-05-23', null),
  ('3e898dd8-a64e-50b4-8eba-2868655cc304', 'ae9fd50c-eabe-5ec6-9c80-a0d705d070ee', '2026-05-02', null),
  ('c4518275-1492-51a0-a501-a7eacc3d2b50', 'ae9fd50c-eabe-5ec6-9c80-a0d705d070ee', '2026-07-11', null);

insert into public.fiados (id, cliente_id, valor, data, descricao, quitado_em, forma_pagamento_quitacao) values
  ('dc01fef3-38ba-5eba-bd44-b20746db2fda', 'e24c8595-404a-5899-b609-36218ea09996', 60.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('cc05d7c2-74ef-5522-8daa-4a75828370eb', '6f1aaf9f-a5ff-5ea1-ae29-92ac6c9ab341', 40.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('0091831e-e299-5cfa-8473-4e4fc0084826', '91341575-bcb4-586b-9ead-f75bb51f35fc', 60.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('08c35979-7590-5912-b87b-3b938bae8623', 'c25d7384-9fa4-587b-979f-af2e9288baf7', 25.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('375d4dfe-2a04-5994-8231-12a4e20d2dbe', '60fa87cc-1740-5867-8a79-155a9576d662', 100.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('ab9b2ab7-bbc8-520b-9d6d-43b2f1f8a55d', '59d96038-46e5-5146-9aec-447846695c9a', 30.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('aa93ab0a-b41c-5e18-831d-064a0d922459', '4a40cf07-5660-5172-93ed-00619fa0b75e', 110.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('1c2dd5bd-0610-5773-8010-cc2bbd20e950', 'ac4f9890-d389-551a-856e-c28e40527708', 30.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null),
  ('a9f4cf83-2a76-5f09-b6b3-e94d0613022d', '6063a442-0e8c-5e99-8e58-c4de47eaa03f', 30.0, '2026-09-10', 'débito da aba VALORES (importado da planilha; data aproximada)', null, null);

insert into public.despesas (id, profissional_id, data, valor, descricao, descontar_da_comissao) values
  ('e97410be-3367-525a-ac69-9e41d8dc9053', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '2026-09-07', 3, 'agua (importado da planilha; data aproximada)', false),
  ('8c923404-1123-5de3-a97c-ec046067137a', '6e9589f8-3d64-5f13-9d6c-a86e6221b475', '2026-09-07', 5, 'cocada (importado da planilha; data aproximada)', false),
  ('21d6ad77-07c6-5ffc-a4db-a6859a32a630', '4eff4f73-ba2c-59ab-bc34-a41b1966e780', '2026-09-07', 125, 'corte max (importado da planilha; data aproximada)', false),
  ('228cb97f-15dd-50df-b2db-792c3976fdf5', '37c9afa8-39f2-584b-b2f2-e068ab268da4', '2026-09-07', 10, 'sem descrição (importado da planilha; data aproximada)', false);

insert into public.avaliacoes (id, atendente_id, cliente_id, data) values
  ('f771acab-c70e-54fe-8df4-9187dbbdc341', '6ea0197c-2e6f-5fa8-ab94-ba482a0dac99', '36458fb0-6c80-5632-a51c-5fc374e55efa', '2026-09-08'),
  ('5e03284d-59b5-52a2-8341-0d9450cc74a3', '6ea0197c-2e6f-5fa8-ab94-ba482a0dac99', 'a014f33e-5582-5086-8c1f-5553722f8183', '2026-09-09');
