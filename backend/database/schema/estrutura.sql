--
-- PostgreSQL database dump
--

\restrict estrutura


SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: btree_gist; Type: EXTENSION; Schema: -; Owner: -
--

CREATE EXTENSION IF NOT EXISTS btree_gist WITH SCHEMA public;


--
-- Name: EXTENSION btree_gist; Type: COMMENT; Schema: -; Owner: -
--

COMMENT ON EXTENSION btree_gist IS 'support for indexing common datatypes in GiST';


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: agendamento_servicos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.agendamento_servicos (
    agendamento_id uuid NOT NULL,
    servico_id uuid NOT NULL
);


--
-- Name: TABLE agendamento_servicos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.agendamento_servicos IS 'Serviços pedidos em cada horário marcado; a soma das durações dá o fim.';


--
-- Name: agendamentos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.agendamentos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid NOT NULL,
    cliente_id uuid,
    inicio timestamp(6) with time zone NOT NULL,
    fim timestamp(6) with time zone NOT NULL,
    status character varying(255) DEFAULT 'agendado'::character varying NOT NULL,
    observacao text,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    chave_idempotencia uuid,
    estilo_de_corte_id uuid,
    origem character varying(255) DEFAULT 'balcao'::character varying NOT NULL,
    reservado_ate timestamp(6) with time zone,
    CONSTRAINT agendamentos_fim_depois_do_inicio CHECK ((fim > inicio)),
    CONSTRAINT agendamentos_origem_check CHECK (((origem)::text = ANY ((ARRAY['balcao'::character varying, 'link'::character varying])::text[]))),
    CONSTRAINT agendamentos_reserva_check CHECK ((((status)::text = 'aguardando_pagamento'::text) = (reservado_ate IS NOT NULL))),
    CONSTRAINT agendamentos_status_check CHECK (((status)::text = ANY ((ARRAY['agendado'::character varying, 'atendido'::character varying, 'faltou'::character varying, 'cancelado'::character varying, 'aguardando_pagamento'::character varying])::text[])))
);


--
-- Name: TABLE agendamentos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.agendamentos IS 'Horários marcados na agenda de cada profissional.';


--
-- Name: COLUMN agendamentos.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.agendamentos.chave_idempotencia IS 'Gerada pela tela ao abrir o formulário: o segundo envio devolve o mesmo horário.';


--
-- Name: COLUMN agendamentos.estilo_de_corte_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.agendamentos.estilo_de_corte_id IS 'Corte do cardápio escolhido pelo cliente para este horário.';


--
-- Name: COLUMN agendamentos.origem; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.agendamentos.origem IS 'Quem marcou: a equipe na agenda (balcao) ou o próprio cliente pelo link de agendamento.';


--
-- Name: COLUMN agendamentos.reservado_ate; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.agendamentos.reservado_ate IS 'Até quando o horário fica guardado esperando o Pix; null fora do aguardando_pagamento.';


--
-- Name: assinatura_usos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.assinatura_usos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    assinatura_id uuid NOT NULL,
    data date DEFAULT CURRENT_DATE NOT NULL,
    atendimento_id uuid,
    servico_id uuid
);


--
-- Name: TABLE assinatura_usos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.assinatura_usos IS 'Cada corte usado de uma assinatura.';


--
-- Name: COLUMN assinatura_usos.servico_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.assinatura_usos.servico_id IS 'Serviço que o uso gastou (plano mensal).';


--
-- Name: assinaturas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.assinaturas (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    plano_id uuid NOT NULL,
    cliente_id uuid NOT NULL,
    vendedor_id uuid,
    inicio date NOT NULL,
    fim date,
    valor_pago numeric(10,2) NOT NULL,
    forma_pagamento character varying(255),
    observacao text,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    chave_idempotencia uuid,
    sobrancelha_atendimento_id uuid,
    CONSTRAINT assinaturas_fim_depois_do_inicio CHECK ((fim >= inicio)),
    CONSTRAINT assinaturas_forma_pagamento_check CHECK (((forma_pagamento)::text = ANY ((ARRAY['pix'::character varying, 'dinheiro'::character varying, 'cartao'::character varying, 'fiado'::character varying])::text[]))),
    CONSTRAINT assinaturas_valor_pago_check CHECK ((valor_pago >= (0)::numeric))
);


--
-- Name: TABLE assinaturas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.assinaturas IS 'Plano vendido a um cliente, com validade.';


--
-- Name: COLUMN assinaturas.fim; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.assinaturas.fim IS 'Último dia de uso; null = sem validade.';


--
-- Name: COLUMN assinaturas.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.assinaturas.chave_idempotencia IS 'Gerada pela tela: o duplo clique não vende o combo duas vezes.';


--
-- Name: COLUMN assinaturas.sobrancelha_atendimento_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.assinaturas.sobrancelha_atendimento_id IS 'Atendimento em que a sobrancelha grátis do combo foi usada.';


--
-- Name: atendimento_servicos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.atendimento_servicos (
    atendimento_id uuid NOT NULL,
    servico_id uuid NOT NULL,
    preco numeric(10,2) NOT NULL,
    CONSTRAINT atendimento_servicos_preco_check CHECK ((preco >= (0)::numeric))
);


--
-- Name: TABLE atendimento_servicos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.atendimento_servicos IS 'Serviços feitos em cada atendimento.';


--
-- Name: COLUMN atendimento_servicos.preco; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimento_servicos.preco IS 'Preço cobrado; pode diferir da tabela.';


--
-- Name: atendimentos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.atendimentos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    agendamento_id uuid,
    profissional_id uuid NOT NULL,
    cliente_id uuid,
    data date DEFAULT CURRENT_DATE NOT NULL,
    hora time(6) without time zone,
    valor numeric(10,2) NOT NULL,
    forma_pagamento character varying(255),
    caixinha numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    observacao text,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    chave_idempotencia uuid,
    estilo_de_corte_id uuid,
    alterado_por bigint,
    alterado_em timestamp(0) without time zone,
    infantil boolean DEFAULT false NOT NULL,
    valor_plano numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    CONSTRAINT atendimentos_caixinha_check CHECK ((caixinha >= (0)::numeric)),
    CONSTRAINT atendimentos_fiado_sem_caixinha_check CHECK ((((forma_pagamento)::text IS DISTINCT FROM 'fiado'::text) OR (caixinha = (0)::numeric))),
    CONSTRAINT atendimentos_forma_pagamento_check CHECK (((forma_pagamento)::text = ANY ((ARRAY['pix'::character varying, 'dinheiro'::character varying, 'cartao'::character varying, 'fiado'::character varying])::text[]))),
    CONSTRAINT atendimentos_valor_check CHECK ((valor >= (0)::numeric)),
    CONSTRAINT atendimentos_valor_plano_check CHECK ((valor_plano >= (0)::numeric))
);


--
-- Name: TABLE atendimentos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.atendimentos IS 'Atendimentos fechados no caixa.';


--
-- Name: COLUMN atendimentos.valor; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.valor IS 'Total cobrado pelos serviços.';


--
-- Name: COLUMN atendimentos.forma_pagamento; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.forma_pagamento IS 'Null quando o corte sai de um plano.';


--
-- Name: COLUMN atendimentos.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.chave_idempotencia IS 'Gerada pela tela ao abrir o formulário: o duplo clique não lança duas vezes.';


--
-- Name: COLUMN atendimentos.estilo_de_corte_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.estilo_de_corte_id IS 'Corte do cardápio feito, escolhido no lançamento do caixa (cliente com ou sem horário).';


--
-- Name: COLUMN atendimentos.alterado_por; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.alterado_por IS 'Quem alterou o lançamento por último (canetinha do caixa, só com o caixa do dia aberto).';


--
-- Name: COLUMN atendimentos.alterado_em; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.alterado_em IS 'Quando foi a última alteração do lançamento.';


--
-- Name: COLUMN atendimentos.infantil; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.infantil IS 'Corte de criança, marcado no caixa (botão Infantil), para contar no dia e no mês.';


--
-- Name: COLUMN atendimentos.valor_plano; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.atendimentos.valor_plano IS 'Parte do plano nos serviços do plano usados (preço do plano ÷ usos). Não entra no caixa.';


--
-- Name: avaliacoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.avaliacoes (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    atendente_id uuid NOT NULL,
    cliente_id uuid,
    data date DEFAULT CURRENT_DATE NOT NULL,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: TABLE avaliacoes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.avaliacoes IS 'Avaliações coletadas pelas atendentes.';


--
-- Name: bloqueios_agenda; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bloqueios_agenda (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid NOT NULL,
    inicio timestamp(6) with time zone NOT NULL,
    fim timestamp(6) with time zone NOT NULL,
    motivo text,
    CONSTRAINT bloqueios_agenda_fim_depois_do_inicio CHECK ((fim > inicio))
);


--
-- Name: TABLE bloqueios_agenda; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.bloqueios_agenda IS 'Intervalos em que o profissional não aceita agendamento.';


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: caixas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.caixas (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    data date NOT NULL,
    valor_abertura numeric(10,2) NOT NULL,
    aberto_por bigint NOT NULL,
    aberto_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    valor_contado numeric(10,2),
    observacao_fechamento text,
    fechado_por bigint,
    fechado_em timestamp(6) with time zone,
    CONSTRAINT caixas_fechamento_completo_check CHECK ((((fechado_em IS NULL) = (fechado_por IS NULL)) AND ((fechado_em IS NULL) = (valor_contado IS NULL)))),
    CONSTRAINT caixas_valor_abertura_check CHECK ((valor_abertura >= (0)::numeric)),
    CONSTRAINT caixas_valor_contado_check CHECK (((valor_contado IS NULL) OR (valor_contado >= (0)::numeric)))
);


--
-- Name: TABLE caixas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.caixas IS 'Abertura e fechamento do caixa de cada dia.';


--
-- Name: COLUMN caixas.data; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.caixas.data IS 'Um caixa por dia: abrir de novo devolve o mesmo.';


--
-- Name: COLUMN caixas.valor_abertura; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.caixas.valor_abertura IS 'Fundo de troco em dinheiro na abertura.';


--
-- Name: COLUMN caixas.valor_contado; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.caixas.valor_contado IS 'Dinheiro contado na gaveta no fechamento.';


--
-- Name: clientes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.clientes (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome text NOT NULL,
    telefone text,
    observacao text,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    aniversario character(5),
    ano_nascimento smallint,
    cidade character varying(100),
    CONSTRAINT clientes_aniversario_check CHECK ((aniversario ~ '^(0[1-9]|1[0-2])-(0[1-9]|[12][0-9]|3[01])$'::text)),
    CONSTRAINT clientes_ano_nascimento_check CHECK (((ano_nascimento IS NULL) OR ((aniversario IS NOT NULL) AND ((ano_nascimento >= 1900) AND (ano_nascimento <= 2100)))))
);


--
-- Name: TABLE clientes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.clientes IS 'Clientes da barbearia. Não usam o sistema.';


--
-- Name: COLUMN clientes.nome; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.clientes.nome IS 'Não é único: pode haver dois "Daniel".';


--
-- Name: COLUMN clientes.telefone; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.clientes.telefone IS 'E.164 (+5561999998888); opcional, mas não repete entre clientes.';


--
-- Name: COLUMN clientes.aniversario; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.clientes.aniversario IS 'Dia do aniversário como MM-DD (09-22): ordena e compara sem precisar do ano.';


--
-- Name: COLUMN clientes.ano_nascimento; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.clientes.ano_nascimento IS 'Ano de nascimento, opcional; só existe junto com o aniversário.';


--
-- Name: COLUMN clientes.cidade; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.clientes.cidade IS 'Cidade onde o cliente mora, opcional (ex.: Planaltina).';


--
-- Name: configuracoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.configuracoes (
    chave text NOT NULL,
    valor jsonb NOT NULL
);


--
-- Name: TABLE configuracoes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.configuracoes IS 'Configurações gerais da barbearia, em chave e valor.';


--
-- Name: despesas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.despesas (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid,
    data date DEFAULT CURRENT_DATE NOT NULL,
    valor numeric(10,2) NOT NULL,
    descricao text,
    descontar_da_comissao boolean DEFAULT false NOT NULL,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    categoria character varying(255) DEFAULT 'outros'::character varying NOT NULL,
    forma_pagamento character varying(255) DEFAULT 'dinheiro'::character varying NOT NULL,
    caixa_id uuid,
    registrado_por bigint,
    chave_idempotencia uuid,
    CONSTRAINT despesas_categoria_check CHECK (((categoria)::text = ANY ((ARRAY['contas'::character varying, 'produtos'::character varying, 'vale'::character varying, 'outros'::character varying])::text[]))),
    CONSTRAINT despesas_forma_pagamento_check CHECK (((forma_pagamento)::text = ANY ((ARRAY['pix'::character varying, 'dinheiro'::character varying, 'cartao'::character varying, 'fiado'::character varying])::text[]))),
    CONSTRAINT despesas_valor_check CHECK ((valor > (0)::numeric))
);


--
-- Name: TABLE despesas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.despesas IS 'Gastos da barbearia ou de um profissional.';


--
-- Name: COLUMN despesas.profissional_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.despesas.profissional_id IS 'Null = despesa da barbearia.';


--
-- Name: COLUMN despesas.caixa_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.despesas.caixa_id IS 'Caixa do dia em que a saída foi registrada.';


--
-- Name: COLUMN despesas.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.despesas.chave_idempotencia IS 'Gerada pelo formulário: o duplo envio não duplica a saída.';


--
-- Name: estilos_de_corte; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.estilos_de_corte (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome character varying(80) NOT NULL,
    descricao character varying(300),
    categoria character varying(255) NOT NULL,
    servico_id uuid NOT NULL,
    foto_path character varying(255),
    ativo boolean DEFAULT true NOT NULL,
    created_at timestamp(0) with time zone,
    updated_at timestamp(0) with time zone,
    CONSTRAINT estilos_de_corte_categoria_check CHECK (((categoria)::text = ANY ((ARRAY['degrade'::character varying, 'social'::character varying, 'moderno'::character varying, 'infantil'::character varying, 'barba'::character varying])::text[])))
);


--
-- Name: TABLE estilos_de_corte; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.estilos_de_corte IS 'Cardápio de cortes: estilos com foto que o cliente escolhe, cada um ligado a um serviço.';


--
-- Name: COLUMN estilos_de_corte.foto_path; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.estilos_de_corte.foto_path IS 'Caminho da foto no disco de fotos (filesystems.fotos).';


--
-- Name: eventos_de_pagamento; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.eventos_de_pagamento (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    gateway character varying(30) NOT NULL,
    cobranca_id character varying(120) NOT NULL,
    evento character varying(60) NOT NULL,
    payload jsonb NOT NULL,
    recebido_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: TABLE eventos_de_pagamento; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.eventos_de_pagamento IS 'Avisos recebidos do gateway, um por cobrança e evento (reenvio não duplica).';


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: fechamentos_mensais; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fechamentos_mensais (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    mes date NOT NULL,
    atendimentos integer NOT NULL,
    servicos numeric(10,2) NOT NULL,
    caixinha numeric(10,2) NOT NULL,
    vendas numeric(10,2) NOT NULL,
    entradas_pix numeric(10,2) NOT NULL,
    entradas_dinheiro numeric(10,2) NOT NULL,
    entradas_cartao numeric(10,2) NOT NULL,
    comissoes numeric(10,2) NOT NULL,
    saidas numeric(10,2) NOT NULL,
    lucro numeric(10,2) NOT NULL,
    observacao text,
    fechado_por bigint NOT NULL,
    fechado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT fechamentos_mensais_mes_dia_1_check CHECK ((EXTRACT(day FROM mes) = (1)::numeric)),
    CONSTRAINT fechamentos_mensais_valores_check CHECK (((atendimentos >= 0) AND (servicos >= (0)::numeric) AND (caixinha >= (0)::numeric) AND (vendas >= (0)::numeric) AND (entradas_pix >= (0)::numeric) AND (entradas_dinheiro >= (0)::numeric) AND (entradas_cartao >= (0)::numeric) AND (comissoes >= (0)::numeric) AND (saidas >= (0)::numeric)))
);


--
-- Name: TABLE fechamentos_mensais; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.fechamentos_mensais IS 'Fechamento do mês do financeiro: os totais gravados quando o dono fecha.';


--
-- Name: COLUMN fechamentos_mensais.mes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fechamentos_mensais.mes IS 'Dia 1 do mês fechado: um fechamento por mês, fechar de novo devolve o mesmo.';


--
-- Name: COLUMN fechamentos_mensais.atendimentos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fechamentos_mensais.atendimentos IS 'Atendimentos lançados no mês, com os cortes de plano e combo.';


--
-- Name: COLUMN fechamentos_mensais.servicos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fechamentos_mensais.servicos IS 'Serviços pagos no mês, sem a caixinha.';


--
-- Name: COLUMN fechamentos_mensais.vendas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fechamentos_mensais.vendas IS 'Loja, expositor e combos vendidos.';


--
-- Name: COLUMN fechamentos_mensais.lucro; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fechamentos_mensais.lucro IS 'Serviços + vendas − comissões − saídas; pode ser negativo.';


--
-- Name: fiados; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.fiados (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    cliente_id uuid NOT NULL,
    valor numeric(10,2) NOT NULL,
    data date DEFAULT CURRENT_DATE NOT NULL,
    descricao text,
    quitado_em date,
    forma_pagamento_quitacao character varying(255),
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    atendimento_id uuid,
    quitado_por bigint,
    chave_idempotencia uuid,
    CONSTRAINT fiados_forma_pagamento_quitacao_check CHECK (((forma_pagamento_quitacao)::text = ANY ((ARRAY['pix'::character varying, 'dinheiro'::character varying, 'cartao'::character varying, 'fiado'::character varying])::text[]))),
    CONSTRAINT fiados_valor_check CHECK ((valor > (0)::numeric))
);


--
-- Name: TABLE fiados; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.fiados IS 'Débitos de clientes e a baixa quando pagos.';


--
-- Name: COLUMN fiados.atendimento_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fiados.atendimento_id IS 'Atendimento lançado no fiado que gerou a dívida; null nos fiados da planilha.';


--
-- Name: COLUMN fiados.quitado_por; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fiados.quitado_por IS 'Quem registrou o "Recebi".';


--
-- Name: COLUMN fiados.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.fiados.chave_idempotencia IS 'Gerada pelo formulário de lançar: o duplo envio não duplica o débito.';


--
-- Name: horarios_trabalho; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.horarios_trabalho (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid NOT NULL,
    dia_semana smallint NOT NULL,
    inicio time(6) without time zone NOT NULL,
    fim time(6) without time zone NOT NULL,
    CONSTRAINT horarios_trabalho_dia_semana_check CHECK (((dia_semana >= 0) AND (dia_semana <= 6))),
    CONSTRAINT horarios_trabalho_fim_depois_do_inicio CHECK ((fim > inicio))
);


--
-- Name: TABLE horarios_trabalho; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.horarios_trabalho IS 'Jornada semanal de cada profissional.';


--
-- Name: COLUMN horarios_trabalho.dia_semana; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.horarios_trabalho.dia_semana IS '0 = domingo, como extract(dow).';


--
-- Name: indicacoes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.indicacoes (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    cliente_id uuid NOT NULL,
    indicado_nome character varying(255) NOT NULL,
    data date DEFAULT CURRENT_DATE NOT NULL,
    registrado_por bigint,
    chave_idempotencia uuid NOT NULL,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT indicacoes_indicado_nome_check CHECK ((btrim((indicado_nome)::text) <> ''::text))
);


--
-- Name: TABLE indicacoes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.indicacoes IS 'Indicações de clientes: cada uma vale 10 pontos no ranking.';


--
-- Name: COLUMN indicacoes.cliente_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.indicacoes.cliente_id IS 'Quem indicou.';


--
-- Name: COLUMN indicacoes.indicado_nome; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.indicacoes.indicado_nome IS 'Quem foi indicado, como foi digitado.';


--
-- Name: COLUMN indicacoes.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.indicacoes.chave_idempotencia IS 'Gerada pelo formulário: o duplo envio não duplica a indicação.';


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: metas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.metas (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid,
    periodo character varying(255) NOT NULL,
    atendimentos integer NOT NULL,
    CONSTRAINT metas_atendimentos_check CHECK ((atendimentos > 0)),
    CONSTRAINT metas_periodo_check CHECK (((periodo)::text = ANY ((ARRAY['semanal'::character varying, 'mensal'::character varying])::text[])))
);


--
-- Name: TABLE metas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.metas IS 'Meta de atendimentos por profissional ou da barbearia inteira.';


--
-- Name: COLUMN metas.profissional_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.metas.profissional_id IS 'Null = meta da barbearia.';


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: movimentos_expositor; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.movimentos_expositor (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    produto_id uuid NOT NULL,
    tipo character varying(255) NOT NULL,
    quantidade integer NOT NULL,
    venda_id uuid,
    motivo text,
    registrado_por bigint,
    chave_idempotencia uuid,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT movimentos_expositor_quantidade_check CHECK ((quantidade <> 0)),
    CONSTRAINT movimentos_expositor_sinal_check CHECK ((((tipo)::text = 'ajuste'::text) OR (quantidade > 0))),
    CONSTRAINT movimentos_expositor_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['entrada'::character varying, 'saida'::character varying, 'ajuste'::character varying])::text[])))
);


--
-- Name: TABLE movimentos_expositor; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.movimentos_expositor IS 'Entradas, saídas (vendas) e ajustes de contagem do estoque do expositor.';


--
-- Name: COLUMN movimentos_expositor.quantidade; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.movimentos_expositor.quantidade IS 'Positiva em entrada e saída; com sinal no ajuste.';


--
-- Name: COLUMN movimentos_expositor.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.movimentos_expositor.chave_idempotencia IS 'Gerada pela tela: o duplo clique não movimenta duas vezes.';


--
-- Name: movimentos_loja; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.movimentos_loja (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    produto_id uuid NOT NULL,
    tipo character varying(255) NOT NULL,
    quantidade integer NOT NULL,
    venda_id uuid,
    motivo text,
    registrado_por bigint,
    chave_idempotencia uuid,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT movimentos_loja_quantidade_check CHECK ((quantidade > 0)),
    CONSTRAINT movimentos_loja_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['entrada'::character varying, 'saida'::character varying, 'venda'::character varying])::text[])))
);


--
-- Name: TABLE movimentos_loja; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.movimentos_loja IS 'Entradas, saídas e vendas do estoque da loja (Stally''s Shop).';


--
-- Name: COLUMN movimentos_loja.quantidade; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.movimentos_loja.quantidade IS 'Sempre positiva: o tipo diz se soma (entrada) ou tira (saída, venda).';


--
-- Name: COLUMN movimentos_loja.chave_idempotencia; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.movimentos_loja.chave_idempotencia IS 'Gerada pela tela: o duplo clique não movimenta duas vezes.';


--
-- Name: pagamentos_do_link; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.pagamentos_do_link (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    agendamento_id uuid NOT NULL,
    gateway character varying(30) NOT NULL,
    cobranca_id character varying(120),
    valor numeric(10,2) NOT NULL,
    status character varying(255) DEFAULT 'pendente'::character varying NOT NULL,
    pix_copia_e_cola text,
    pix_qr_code text,
    expira_em timestamp(6) with time zone NOT NULL,
    pago_em timestamp(6) with time zone,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    CONSTRAINT pagamentos_do_link_pago_check CHECK ((((status)::text = ANY ((ARRAY['pago'::character varying, 'pago_sem_horario'::character varying])::text[])) = (pago_em IS NOT NULL))),
    CONSTRAINT pagamentos_do_link_status_check CHECK (((status)::text = ANY ((ARRAY['pendente'::character varying, 'pago'::character varying, 'expirado'::character varying, 'pago_sem_horario'::character varying, 'falhou'::character varying])::text[]))),
    CONSTRAINT pagamentos_do_link_valor_check CHECK ((valor > (0)::numeric))
);


--
-- Name: TABLE pagamentos_do_link; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.pagamentos_do_link IS 'Pix cobrado pelo link de agendamento: um por horário.';


--
-- Name: COLUMN pagamentos_do_link.gateway; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.pagamentos_do_link.gateway IS 'Quem gera e recebe o Pix (config pagamentos.gateway).';


--
-- Name: COLUMN pagamentos_do_link.cobranca_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.pagamentos_do_link.cobranca_id IS 'Id da cobrança no gateway; null até o Pix ser gerado.';


--
-- Name: COLUMN pagamentos_do_link.pix_qr_code; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.pagamentos_do_link.pix_qr_code IS 'Imagem do QR em base64, como o gateway devolve.';


--
-- Name: passkeys; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.passkeys (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    credential_id character varying(255) NOT NULL,
    credential json NOT NULL,
    last_used_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: passkeys_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.passkeys_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: passkeys_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.passkeys_id_seq OWNED BY public.passkeys.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: plano_servicos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.plano_servicos (
    plano_id uuid NOT NULL,
    servico_id uuid NOT NULL,
    quantidade integer,
    CONSTRAINT plano_servicos_quantidade_check CHECK ((quantidade > 0))
);


--
-- Name: TABLE plano_servicos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.plano_servicos IS 'Serviços que cada plano cobre.';


--
-- Name: COLUMN plano_servicos.quantidade; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.plano_servicos.quantidade IS 'Usos deste serviço no plano mensal; null = conta no saldo único do combo.';


--
-- Name: planos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.planos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome text NOT NULL,
    preco numeric(10,2) NOT NULL,
    quantidade_usos integer NOT NULL,
    validade_dias integer,
    ativo boolean DEFAULT true NOT NULL,
    tipo character varying(255) DEFAULT 'combo'::character varying NOT NULL,
    CONSTRAINT planos_preco_check CHECK ((preco >= (0)::numeric)),
    CONSTRAINT planos_quantidade_usos_check CHECK ((quantidade_usos > 0)),
    CONSTRAINT planos_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['combo'::character varying, 'mensal'::character varying])::text[]))),
    CONSTRAINT planos_validade_dias_check CHECK ((validade_dias > 0))
);


--
-- Name: TABLE planos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.planos IS 'Planos de assinatura: quantidade de usos dentro da validade.';


--
-- Name: COLUMN planos.validade_dias; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.planos.validade_dias IS 'Dias de validade depois da compra; null = vale até usar tudo.';


--
-- Name: COLUMN planos.tipo; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.planos.tipo IS 'combo: um saldo só, com as vantagens do Clube; mensal: saldo por serviço.';


--
-- Name: produtos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.produtos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome text NOT NULL,
    tipo character varying(255) NOT NULL,
    preco numeric(10,2) NOT NULL,
    comissao_percentual numeric(5,2),
    ativo boolean DEFAULT true NOT NULL,
    estoque integer,
    estoque_minimo integer DEFAULT 3 NOT NULL,
    CONSTRAINT produtos_comissao_percentual_check CHECK (((comissao_percentual >= (0)::numeric) AND (comissao_percentual <= (100)::numeric))),
    CONSTRAINT produtos_estoque_check CHECK ((estoque >= 0)),
    CONSTRAINT produtos_estoque_do_expositor_check CHECK ((((tipo)::text <> 'expositor'::text) OR (estoque IS NOT NULL))),
    CONSTRAINT produtos_estoque_minimo_check CHECK ((estoque_minimo >= 0)),
    CONSTRAINT produtos_preco_check CHECK ((preco >= (0)::numeric)),
    CONSTRAINT produtos_tipo_check CHECK (((tipo)::text = ANY ((ARRAY['revenda'::character varying, 'expositor'::character varying])::text[])))
);


--
-- Name: TABLE produtos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.produtos IS 'Produtos de revenda (com vendedor) e do expositor (sem vendedor).';


--
-- Name: COLUMN produtos.comissao_percentual; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.produtos.comissao_percentual IS 'Sugestão de comissão na venda.';


--
-- Name: COLUMN produtos.estoque; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.produtos.estoque IS 'Unidades no expositor. Null nos produtos de revenda.';


--
-- Name: COLUMN produtos.estoque_minimo; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.produtos.estoque_minimo IS 'No mínimo ou abaixo, a bebida aparece para repor.';


--
-- Name: profissionais; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.profissionais (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome text NOT NULL,
    papel character varying(255) NOT NULL,
    faz_atendimento boolean DEFAULT false NOT NULL,
    nivel smallint,
    ativo boolean DEFAULT true NOT NULL,
    user_id bigint,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    foto_path text,
    salario_fixo numeric(10,2),
    CONSTRAINT profissionais_nivel_check CHECK (((nivel >= 1) AND (nivel <= 3))),
    CONSTRAINT profissionais_papel_check CHECK (((papel)::text = ANY ((ARRAY['dono'::character varying, 'atendente'::character varying, 'barbeiro'::character varying])::text[]))),
    CONSTRAINT profissionais_salario_fixo_check CHECK ((salario_fixo > (0)::numeric))
);


--
-- Name: TABLE profissionais; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.profissionais IS 'Equipe: dono, atendentes e barbeiros.';


--
-- Name: COLUMN profissionais.faz_atendimento; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.profissionais.faz_atendimento IS 'Dono e barbeiros atendem; atendentes não.';


--
-- Name: COLUMN profissionais.nivel; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.profissionais.nivel IS 'Nível do barbeiro, de 1 a 3.';


--
-- Name: COLUMN profissionais.foto_path; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.profissionais.foto_path IS 'Foto de perfil no disco de fotos (config filesystems.fotos), em profissionais/<uuid>.<ext>.';


--
-- Name: COLUMN profissionais.salario_fixo; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.profissionais.salario_fixo IS 'Salário fixo por mês; null = sem salário fixo.';


--
-- Name: regras_bonus; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.regras_bonus (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    profissional_id uuid NOT NULL,
    periodo character varying(255) DEFAULT 'semanal'::character varying NOT NULL,
    valor numeric(10,2) NOT NULL,
    min_atendimentos integer DEFAULT 0 NOT NULL,
    min_produtos integer DEFAULT 0 NOT NULL,
    min_combos integer DEFAULT 0 NOT NULL,
    min_extras integer DEFAULT 0 NOT NULL,
    ativo boolean DEFAULT false NOT NULL,
    CONSTRAINT regras_bonus_periodo_check CHECK (((periodo)::text = ANY ((ARRAY['semanal'::character varying, 'mensal'::character varying])::text[]))),
    CONSTRAINT regras_bonus_valor_check CHECK ((valor > (0)::numeric))
);


--
-- Name: TABLE regras_bonus; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.regras_bonus IS 'Bônus em dinheiro ao bater um pacote de metas no período.';


--
-- Name: COLUMN regras_bonus.ativo; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.regras_bonus.ativo IS 'Regra ainda não confirmada pelo dono.';


--
-- Name: regras_comissao; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.regras_comissao (
    profissional_id uuid NOT NULL,
    periodo character varying(255) DEFAULT 'semanal'::character varying NOT NULL,
    CONSTRAINT regras_comissao_periodo_check CHECK (((periodo)::text = ANY ((ARRAY['semanal'::character varying, 'mensal'::character varying])::text[])))
);


--
-- Name: TABLE regras_comissao; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.regras_comissao IS 'Percentual sobre o faturamento em serviços. A faixa aplicada é a de maior "a_partir_de" que o total de atendimentos do período alcança.';


--
-- Name: regras_comissao_faixas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.regras_comissao_faixas (
    profissional_id uuid NOT NULL,
    a_partir_de integer DEFAULT 0 NOT NULL,
    percentual numeric(5,2) NOT NULL,
    CONSTRAINT regras_comissao_faixas_a_partir_de_check CHECK ((a_partir_de >= 0)),
    CONSTRAINT regras_comissao_faixas_percentual_check CHECK (((percentual >= (0)::numeric) AND (percentual <= (100)::numeric)))
);


--
-- Name: TABLE regras_comissao_faixas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.regras_comissao_faixas IS 'Faixas escalonadas da regra de comissão de serviço.';


--
-- Name: COLUMN regras_comissao_faixas.a_partir_de; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.regras_comissao_faixas.a_partir_de IS 'Total de atendimentos do período a partir do qual a faixa vale.';


--
-- Name: servicos; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.servicos (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    nome text NOT NULL,
    categoria character varying(255) NOT NULL,
    preco numeric(10,2) NOT NULL,
    duracao_min integer NOT NULL,
    ativo boolean DEFAULT true NOT NULL,
    CONSTRAINT servicos_categoria_check CHECK (((categoria)::text = ANY ((ARRAY['comum'::character varying, 'extra'::character varying, 'combo'::character varying])::text[]))),
    CONSTRAINT servicos_duracao_min_check CHECK ((duracao_min > 0)),
    CONSTRAINT servicos_preco_check CHECK ((preco >= (0)::numeric))
);


--
-- Name: TABLE servicos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.servicos IS 'Catálogo de serviços com preço de tabela e duração.';


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    two_factor_secret text,
    two_factor_recovery_codes text,
    two_factor_confirmed_at timestamp(0) without time zone
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: v_assinaturas; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_assinaturas AS
SELECT
    NULL::uuid AS id,
    NULL::uuid AS cliente_id,
    NULL::text AS cliente,
    NULL::text AS plano,
    NULL::date AS inicio,
    NULL::date AS fim,
    NULL::integer AS quantidade_usos,
    NULL::bigint AS usos,
    NULL::bigint AS usos_restantes,
    NULL::bigint AS usos_fora_da_validade,
    NULL::text AS situacao;


--
-- Name: VIEW v_assinaturas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON VIEW public.v_assinaturas IS 'Saldo de usos e situação (ativa, vencida, esgotada) de cada assinatura.';


--
-- Name: vendas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.vendas (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    produto_id uuid NOT NULL,
    vendedor_id uuid,
    cliente_id uuid,
    data date DEFAULT CURRENT_DATE NOT NULL,
    quantidade integer DEFAULT 1 NOT NULL,
    valor_total numeric(10,2) NOT NULL,
    comissao_valor numeric(10,2) DEFAULT '0'::numeric NOT NULL,
    forma_pagamento character varying(255),
    observacao text,
    criado_em timestamp(6) with time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    carrinho_id uuid,
    CONSTRAINT vendas_comissao_valor_check CHECK ((comissao_valor >= (0)::numeric)),
    CONSTRAINT vendas_forma_pagamento_check CHECK (((forma_pagamento)::text = ANY ((ARRAY['pix'::character varying, 'dinheiro'::character varying, 'cartao'::character varying, 'fiado'::character varying])::text[]))),
    CONSTRAINT vendas_quantidade_check CHECK ((quantidade > 0)),
    CONSTRAINT vendas_valor_total_check CHECK ((valor_total >= (0)::numeric))
);


--
-- Name: TABLE vendas; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON TABLE public.vendas IS 'Vendas de produto (com vendedor) e do expositor.';


--
-- Name: COLUMN vendas.vendedor_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.vendas.vendedor_id IS 'Null no expositor.';


--
-- Name: COLUMN vendas.carrinho_id; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON COLUMN public.vendas.carrinho_id IS 'Carrinho da loja que gerou a venda (chave gerada na tela): agrupa os itens vendidos juntos e impede lançar o mesmo carrinho duas vezes.';


--
-- Name: v_comissoes; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_comissoes AS
 WITH producao AS (
         SELECT a.profissional_id,
            COALESCE(r.periodo, 'semanal'::character varying) AS periodo,
            (date_trunc(
                CASE
                    WHEN ((r.periodo)::text = 'mensal'::text) THEN 'month'::text
                    ELSE 'week'::text
                END, (a.data)::timestamp without time zone))::date AS periodo_inicio,
            count(*) AS atendimentos,
            sum(a.valor) AS faturamento_servicos,
            sum(a.caixinha) AS caixinha
           FROM (public.atendimentos a
             LEFT JOIN public.regras_comissao r USING (profissional_id))
          GROUP BY a.profissional_id, COALESCE(r.periodo, 'semanal'::character varying), ((date_trunc(
                CASE
                    WHEN ((r.periodo)::text = 'mensal'::text) THEN 'month'::text
                    ELSE 'week'::text
                END, (a.data)::timestamp without time zone))::date)
        )
 SELECT p.id AS profissional_id,
    p.nome,
    x.periodo,
    x.periodo_inicio,
    x.atendimentos,
    x.faturamento_servicos,
    f.percentual AS comissao_percentual,
    round(((x.faturamento_servicos * COALESCE(f.percentual, (0)::numeric)) / (100)::numeric), 2) AS comissao_servicos,
    COALESCE(v.vendas_produtos, (0)::numeric) AS vendas_produtos,
    COALESCE(v.comissao_produtos, (0)::numeric) AS comissao_produtos,
    x.caixinha,
    COALESCE(d.descontos, (0)::numeric) AS descontos,
    (((round(((x.faturamento_servicos * COALESCE(f.percentual, (0)::numeric)) / (100)::numeric), 2) + COALESCE(v.comissao_produtos, (0)::numeric)) + x.caixinha) - COALESCE(d.descontos, (0)::numeric)) AS total_a_receber
   FROM ((((producao x
     JOIN public.profissionais p ON ((p.id = x.profissional_id)))
     LEFT JOIN LATERAL ( SELECT fx.percentual
           FROM public.regras_comissao_faixas fx
          WHERE ((fx.profissional_id = x.profissional_id) AND (fx.a_partir_de <= x.atendimentos))
          ORDER BY fx.a_partir_de DESC
         LIMIT 1) f ON (true))
     LEFT JOIN LATERAL ( SELECT sum(vd.valor_total) AS vendas_produtos,
            sum(vd.comissao_valor) AS comissao_produtos
           FROM public.vendas vd
          WHERE ((vd.vendedor_id = x.profissional_id) AND ((date_trunc(
                CASE
                    WHEN ((x.periodo)::text = 'mensal'::text) THEN 'month'::text
                    ELSE 'week'::text
                END, (vd.data)::timestamp without time zone))::date = x.periodo_inicio))) v ON (true))
     LEFT JOIN LATERAL ( SELECT sum(de.valor) AS descontos
           FROM public.despesas de
          WHERE ((de.profissional_id = x.profissional_id) AND de.descontar_da_comissao AND ((date_trunc(
                CASE
                    WHEN ((x.periodo)::text = 'mensal'::text) THEN 'month'::text
                    ELSE 'week'::text
                END, (de.data)::timestamp without time zone))::date = x.periodo_inicio))) d ON (true));


--
-- Name: VIEW v_comissoes; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON VIEW public.v_comissoes IS 'Produção e comissão por profissional em cada período da sua regra (semana ou mês).';


--
-- Name: v_fiados_abertos; Type: VIEW; Schema: public; Owner: -
--

CREATE VIEW public.v_fiados_abertos AS
SELECT
    NULL::uuid AS cliente_id,
    NULL::text AS cliente,
    NULL::bigint AS lancamentos,
    NULL::numeric AS total,
    NULL::date AS desde;


--
-- Name: VIEW v_fiados_abertos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON VIEW public.v_fiados_abertos IS 'Total em aberto por cliente.';


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: passkeys id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.passkeys ALTER COLUMN id SET DEFAULT nextval('public.passkeys_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: agendamento_servicos agendamento_servicos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_servicos
    ADD CONSTRAINT agendamento_servicos_pkey PRIMARY KEY (agendamento_id, servico_id);


--
-- Name: agendamentos agendamentos_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: agendamentos agendamentos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_pkey PRIMARY KEY (id);


--
-- Name: agendamentos agendamentos_sem_conflito; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_sem_conflito EXCLUDE USING gist (profissional_id WITH =, tstzrange(inicio, fim) WITH &&) WHERE (((status)::text = ANY ((ARRAY['agendado'::character varying, 'atendido'::character varying, 'aguardando_pagamento'::character varying])::text[])));


--
-- Name: CONSTRAINT agendamentos_sem_conflito ON agendamentos; Type: COMMENT; Schema: public; Owner: -
--

COMMENT ON CONSTRAINT agendamentos_sem_conflito ON public.agendamentos IS 'Impede dois horários sobrepostos para o mesmo profissional.';


--
-- Name: assinatura_usos assinatura_usos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinatura_usos
    ADD CONSTRAINT assinatura_usos_pkey PRIMARY KEY (id);


--
-- Name: assinaturas assinaturas_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: assinaturas assinaturas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_pkey PRIMARY KEY (id);


--
-- Name: atendimento_servicos atendimento_servicos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimento_servicos
    ADD CONSTRAINT atendimento_servicos_pkey PRIMARY KEY (atendimento_id, servico_id);


--
-- Name: atendimentos atendimentos_agendamento_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_agendamento_id_unique UNIQUE (agendamento_id);


--
-- Name: atendimentos atendimentos_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: atendimentos atendimentos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_pkey PRIMARY KEY (id);


--
-- Name: avaliacoes avaliacoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_pkey PRIMARY KEY (id);


--
-- Name: bloqueios_agenda bloqueios_agenda_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bloqueios_agenda
    ADD CONSTRAINT bloqueios_agenda_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: caixas caixas_data_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caixas
    ADD CONSTRAINT caixas_data_unique UNIQUE (data);


--
-- Name: caixas caixas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caixas
    ADD CONSTRAINT caixas_pkey PRIMARY KEY (id);


--
-- Name: clientes clientes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_pkey PRIMARY KEY (id);


--
-- Name: clientes clientes_telefone_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.clientes
    ADD CONSTRAINT clientes_telefone_unique UNIQUE (telefone);


--
-- Name: configuracoes configuracoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.configuracoes
    ADD CONSTRAINT configuracoes_pkey PRIMARY KEY (chave);


--
-- Name: despesas despesas_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.despesas
    ADD CONSTRAINT despesas_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: despesas despesas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.despesas
    ADD CONSTRAINT despesas_pkey PRIMARY KEY (id);


--
-- Name: estilos_de_corte estilos_de_corte_nome_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estilos_de_corte
    ADD CONSTRAINT estilos_de_corte_nome_unique UNIQUE (nome);


--
-- Name: estilos_de_corte estilos_de_corte_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estilos_de_corte
    ADD CONSTRAINT estilos_de_corte_pkey PRIMARY KEY (id);


--
-- Name: eventos_de_pagamento eventos_de_pagamento_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.eventos_de_pagamento
    ADD CONSTRAINT eventos_de_pagamento_pkey PRIMARY KEY (id);


--
-- Name: eventos_de_pagamento eventos_de_pagamento_unico; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.eventos_de_pagamento
    ADD CONSTRAINT eventos_de_pagamento_unico UNIQUE (gateway, cobranca_id, evento);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: fechamentos_mensais fechamentos_mensais_mes_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fechamentos_mensais
    ADD CONSTRAINT fechamentos_mensais_mes_unique UNIQUE (mes);


--
-- Name: fechamentos_mensais fechamentos_mensais_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fechamentos_mensais
    ADD CONSTRAINT fechamentos_mensais_pkey PRIMARY KEY (id);


--
-- Name: fiados fiados_atendimento_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_atendimento_unique UNIQUE (atendimento_id);


--
-- Name: fiados fiados_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: fiados fiados_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_pkey PRIMARY KEY (id);


--
-- Name: horarios_trabalho horarios_trabalho_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.horarios_trabalho
    ADD CONSTRAINT horarios_trabalho_pkey PRIMARY KEY (id);


--
-- Name: horarios_trabalho horarios_trabalho_profissional_id_dia_semana_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.horarios_trabalho
    ADD CONSTRAINT horarios_trabalho_profissional_id_dia_semana_unique UNIQUE (profissional_id, dia_semana);


--
-- Name: indicacoes indicacoes_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.indicacoes
    ADD CONSTRAINT indicacoes_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: indicacoes indicacoes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.indicacoes
    ADD CONSTRAINT indicacoes_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: metas metas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.metas
    ADD CONSTRAINT metas_pkey PRIMARY KEY (id);


--
-- Name: metas metas_profissional_id_periodo_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.metas
    ADD CONSTRAINT metas_profissional_id_periodo_unique UNIQUE NULLS NOT DISTINCT (profissional_id, periodo);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: movimentos_expositor movimentos_expositor_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_expositor
    ADD CONSTRAINT movimentos_expositor_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: movimentos_expositor movimentos_expositor_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_expositor
    ADD CONSTRAINT movimentos_expositor_pkey PRIMARY KEY (id);


--
-- Name: movimentos_loja movimentos_loja_chave_idempotencia_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_loja
    ADD CONSTRAINT movimentos_loja_chave_idempotencia_unique UNIQUE (chave_idempotencia);


--
-- Name: movimentos_loja movimentos_loja_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_loja
    ADD CONSTRAINT movimentos_loja_pkey PRIMARY KEY (id);


--
-- Name: pagamentos_do_link pagamentos_do_link_agendamento_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pagamentos_do_link
    ADD CONSTRAINT pagamentos_do_link_agendamento_unique UNIQUE (agendamento_id);


--
-- Name: pagamentos_do_link pagamentos_do_link_cobranca_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pagamentos_do_link
    ADD CONSTRAINT pagamentos_do_link_cobranca_unique UNIQUE (cobranca_id);


--
-- Name: pagamentos_do_link pagamentos_do_link_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pagamentos_do_link
    ADD CONSTRAINT pagamentos_do_link_pkey PRIMARY KEY (id);


--
-- Name: passkeys passkeys_credential_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.passkeys
    ADD CONSTRAINT passkeys_credential_id_unique UNIQUE (credential_id);


--
-- Name: passkeys passkeys_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.passkeys
    ADD CONSTRAINT passkeys_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: plano_servicos plano_servicos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.plano_servicos
    ADD CONSTRAINT plano_servicos_pkey PRIMARY KEY (plano_id, servico_id);


--
-- Name: planos planos_nome_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.planos
    ADD CONSTRAINT planos_nome_unique UNIQUE (nome);


--
-- Name: planos planos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.planos
    ADD CONSTRAINT planos_pkey PRIMARY KEY (id);


--
-- Name: produtos produtos_nome_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produtos
    ADD CONSTRAINT produtos_nome_unique UNIQUE (nome);


--
-- Name: produtos produtos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.produtos
    ADD CONSTRAINT produtos_pkey PRIMARY KEY (id);


--
-- Name: profissionais profissionais_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.profissionais
    ADD CONSTRAINT profissionais_pkey PRIMARY KEY (id);


--
-- Name: profissionais profissionais_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.profissionais
    ADD CONSTRAINT profissionais_user_id_unique UNIQUE (user_id);


--
-- Name: regras_bonus regras_bonus_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_bonus
    ADD CONSTRAINT regras_bonus_pkey PRIMARY KEY (id);


--
-- Name: regras_comissao_faixas regras_comissao_faixas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_comissao_faixas
    ADD CONSTRAINT regras_comissao_faixas_pkey PRIMARY KEY (profissional_id, a_partir_de);


--
-- Name: regras_comissao regras_comissao_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_comissao
    ADD CONSTRAINT regras_comissao_pkey PRIMARY KEY (profissional_id);


--
-- Name: servicos servicos_nome_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.servicos
    ADD CONSTRAINT servicos_nome_unique UNIQUE (nome);


--
-- Name: servicos servicos_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.servicos
    ADD CONSTRAINT servicos_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: vendas vendas_carrinho_produto_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendas
    ADD CONSTRAINT vendas_carrinho_produto_unique UNIQUE (carrinho_id, produto_id);


--
-- Name: vendas vendas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendas
    ADD CONSTRAINT vendas_pkey PRIMARY KEY (id);


--
-- Name: agendamento_servicos_servico_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX agendamento_servicos_servico_idx ON public.agendamento_servicos USING btree (servico_id);


--
-- Name: agendamentos_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX agendamentos_cliente_idx ON public.agendamentos USING btree (cliente_id);


--
-- Name: agendamentos_estilo_de_corte_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX agendamentos_estilo_de_corte_idx ON public.agendamentos USING btree (estilo_de_corte_id);


--
-- Name: agendamentos_inicio_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX agendamentos_inicio_idx ON public.agendamentos USING btree (inicio);


--
-- Name: agendamentos_profissional_inicio_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX agendamentos_profissional_inicio_idx ON public.agendamentos USING btree (profissional_id, inicio);


--
-- Name: assinatura_usos_assinatura_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinatura_usos_assinatura_idx ON public.assinatura_usos USING btree (assinatura_id);


--
-- Name: assinatura_usos_atendimento_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinatura_usos_atendimento_idx ON public.assinatura_usos USING btree (atendimento_id);


--
-- Name: assinatura_usos_atendimento_servico_unique; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX assinatura_usos_atendimento_servico_unique ON public.assinatura_usos USING btree (atendimento_id, servico_id) NULLS NOT DISTINCT WHERE (atendimento_id IS NOT NULL);


--
-- Name: assinatura_usos_servico_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinatura_usos_servico_idx ON public.assinatura_usos USING btree (servico_id);


--
-- Name: assinaturas_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinaturas_cliente_idx ON public.assinaturas USING btree (cliente_id);


--
-- Name: assinaturas_plano_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinaturas_plano_idx ON public.assinaturas USING btree (plano_id);


--
-- Name: assinaturas_sobrancelha_atendimento_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinaturas_sobrancelha_atendimento_idx ON public.assinaturas USING btree (sobrancelha_atendimento_id);


--
-- Name: assinaturas_vendedor_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX assinaturas_vendedor_idx ON public.assinaturas USING btree (vendedor_id);


--
-- Name: atendimento_servicos_servico_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimento_servicos_servico_idx ON public.atendimento_servicos USING btree (servico_id);


--
-- Name: atendimentos_alterado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimentos_alterado_por_idx ON public.atendimentos USING btree (alterado_por);


--
-- Name: atendimentos_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimentos_cliente_idx ON public.atendimentos USING btree (cliente_id);


--
-- Name: atendimentos_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimentos_data_idx ON public.atendimentos USING btree (data);


--
-- Name: atendimentos_estilo_de_corte_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimentos_estilo_de_corte_idx ON public.atendimentos USING btree (estilo_de_corte_id);


--
-- Name: atendimentos_profissional_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX atendimentos_profissional_data_idx ON public.atendimentos USING btree (profissional_id, data);


--
-- Name: avaliacoes_atendente_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX avaliacoes_atendente_data_idx ON public.avaliacoes USING btree (atendente_id, data);


--
-- Name: avaliacoes_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX avaliacoes_cliente_idx ON public.avaliacoes USING btree (cliente_id);


--
-- Name: bloqueios_agenda_profissional_inicio_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX bloqueios_agenda_profissional_inicio_idx ON public.bloqueios_agenda USING btree (profissional_id, inicio);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: caixas_aberto_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX caixas_aberto_por_idx ON public.caixas USING btree (aberto_por);


--
-- Name: caixas_fechado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX caixas_fechado_por_idx ON public.caixas USING btree (fechado_por);


--
-- Name: clientes_nome_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX clientes_nome_idx ON public.clientes USING btree (lower(nome));


--
-- Name: despesas_caixa_id_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX despesas_caixa_id_idx ON public.despesas USING btree (caixa_id);


--
-- Name: despesas_profissional_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX despesas_profissional_data_idx ON public.despesas USING btree (profissional_id, data);


--
-- Name: despesas_registrado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX despesas_registrado_por_idx ON public.despesas USING btree (registrado_por);


--
-- Name: estilos_de_corte_servico_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX estilos_de_corte_servico_idx ON public.estilos_de_corte USING btree (servico_id);


--
-- Name: estilos_de_corte_vitrine_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX estilos_de_corte_vitrine_idx ON public.estilos_de_corte USING btree (ativo, categoria, nome);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: fechamentos_mensais_fechado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX fechamentos_mensais_fechado_por_idx ON public.fechamentos_mensais USING btree (fechado_por);


--
-- Name: fiados_abertos_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX fiados_abertos_idx ON public.fiados USING btree (cliente_id) WHERE (quitado_em IS NULL);


--
-- Name: fiados_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX fiados_cliente_idx ON public.fiados USING btree (cliente_id);


--
-- Name: fiados_quitado_em_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX fiados_quitado_em_idx ON public.fiados USING btree (quitado_em);


--
-- Name: fiados_quitado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX fiados_quitado_por_idx ON public.fiados USING btree (quitado_por);


--
-- Name: indicacoes_cliente_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX indicacoes_cliente_data_idx ON public.indicacoes USING btree (cliente_id, data);


--
-- Name: indicacoes_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX indicacoes_data_idx ON public.indicacoes USING btree (data);


--
-- Name: indicacoes_registrado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX indicacoes_registrado_por_idx ON public.indicacoes USING btree (registrado_por);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: movimentos_expositor_criado_em_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_expositor_criado_em_idx ON public.movimentos_expositor USING btree (criado_em);


--
-- Name: movimentos_expositor_produto_criado_em_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_expositor_produto_criado_em_idx ON public.movimentos_expositor USING btree (produto_id, criado_em);


--
-- Name: movimentos_expositor_registrado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_expositor_registrado_por_idx ON public.movimentos_expositor USING btree (registrado_por);


--
-- Name: movimentos_expositor_venda_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_expositor_venda_idx ON public.movimentos_expositor USING btree (venda_id);


--
-- Name: movimentos_loja_criado_em_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_loja_criado_em_idx ON public.movimentos_loja USING btree (criado_em);


--
-- Name: movimentos_loja_produto_criado_em_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_loja_produto_criado_em_idx ON public.movimentos_loja USING btree (produto_id, criado_em);


--
-- Name: movimentos_loja_registrado_por_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_loja_registrado_por_idx ON public.movimentos_loja USING btree (registrado_por);


--
-- Name: movimentos_loja_venda_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX movimentos_loja_venda_idx ON public.movimentos_loja USING btree (venda_id);


--
-- Name: pagamentos_do_link_status_expira_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX pagamentos_do_link_status_expira_idx ON public.pagamentos_do_link USING btree (status, expira_em);


--
-- Name: passkeys_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX passkeys_user_id_index ON public.passkeys USING btree (user_id);


--
-- Name: plano_servicos_servico_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX plano_servicos_servico_idx ON public.plano_servicos USING btree (servico_id);


--
-- Name: regras_bonus_profissional_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX regras_bonus_profissional_idx ON public.regras_bonus USING btree (profissional_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: vendas_cliente_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX vendas_cliente_idx ON public.vendas USING btree (cliente_id);


--
-- Name: vendas_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX vendas_data_idx ON public.vendas USING btree (data);


--
-- Name: vendas_produto_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX vendas_produto_idx ON public.vendas USING btree (produto_id);


--
-- Name: vendas_vendedor_data_idx; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX vendas_vendedor_data_idx ON public.vendas USING btree (vendedor_id, data);


--
-- Name: v_assinaturas _RETURN; Type: RULE; Schema: public; Owner: -
--

CREATE OR REPLACE VIEW public.v_assinaturas AS
 SELECT s.id,
    s.cliente_id,
    c.nome AS cliente,
    pl.nome AS plano,
    s.inicio,
    s.fim,
    pl.quantidade_usos,
    count(u.id) AS usos,
    (pl.quantidade_usos - count(u.id)) AS usos_restantes,
    count(u.id) FILTER (WHERE (u.data > s.fim)) AS usos_fora_da_validade,
        CASE
            WHEN (count(u.id) >= pl.quantidade_usos) THEN 'esgotada'::text
            WHEN (CURRENT_DATE > s.fim) THEN 'vencida'::text
            ELSE 'ativa'::text
        END AS situacao
   FROM (((public.assinaturas s
     JOIN public.planos pl ON ((pl.id = s.plano_id)))
     JOIN public.clientes c ON ((c.id = s.cliente_id)))
     LEFT JOIN public.assinatura_usos u ON ((u.assinatura_id = s.id)))
  GROUP BY s.id, c.id, pl.id;


--
-- Name: v_fiados_abertos _RETURN; Type: RULE; Schema: public; Owner: -
--

CREATE OR REPLACE VIEW public.v_fiados_abertos AS
 SELECT c.id AS cliente_id,
    c.nome AS cliente,
    count(*) AS lancamentos,
    sum(f.valor) AS total,
    min(f.data) AS desde
   FROM (public.fiados f
     JOIN public.clientes c ON ((c.id = f.cliente_id)))
  WHERE (f.quitado_em IS NULL)
  GROUP BY c.id;


--
-- Name: agendamento_servicos agendamento_servicos_agendamento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_servicos
    ADD CONSTRAINT agendamento_servicos_agendamento_id_foreign FOREIGN KEY (agendamento_id) REFERENCES public.agendamentos(id) ON DELETE CASCADE;


--
-- Name: agendamento_servicos agendamento_servicos_servico_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamento_servicos
    ADD CONSTRAINT agendamento_servicos_servico_id_foreign FOREIGN KEY (servico_id) REFERENCES public.servicos(id);


--
-- Name: agendamentos agendamentos_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE SET NULL;


--
-- Name: agendamentos agendamentos_estilo_de_corte_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_estilo_de_corte_id_foreign FOREIGN KEY (estilo_de_corte_id) REFERENCES public.estilos_de_corte(id) ON DELETE SET NULL;


--
-- Name: agendamentos agendamentos_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.agendamentos
    ADD CONSTRAINT agendamentos_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id);


--
-- Name: assinatura_usos assinatura_usos_assinatura_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinatura_usos
    ADD CONSTRAINT assinatura_usos_assinatura_id_foreign FOREIGN KEY (assinatura_id) REFERENCES public.assinaturas(id) ON DELETE CASCADE;


--
-- Name: assinatura_usos assinatura_usos_atendimento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinatura_usos
    ADD CONSTRAINT assinatura_usos_atendimento_id_foreign FOREIGN KEY (atendimento_id) REFERENCES public.atendimentos(id) ON DELETE SET NULL;


--
-- Name: assinatura_usos assinatura_usos_servico_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinatura_usos
    ADD CONSTRAINT assinatura_usos_servico_id_foreign FOREIGN KEY (servico_id) REFERENCES public.servicos(id) ON DELETE SET NULL;


--
-- Name: assinaturas assinaturas_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id);


--
-- Name: assinaturas assinaturas_plano_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_plano_id_foreign FOREIGN KEY (plano_id) REFERENCES public.planos(id);


--
-- Name: assinaturas assinaturas_sobrancelha_atendimento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_sobrancelha_atendimento_id_foreign FOREIGN KEY (sobrancelha_atendimento_id) REFERENCES public.atendimentos(id) ON DELETE SET NULL;


--
-- Name: assinaturas assinaturas_vendedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.assinaturas
    ADD CONSTRAINT assinaturas_vendedor_id_foreign FOREIGN KEY (vendedor_id) REFERENCES public.profissionais(id);


--
-- Name: atendimento_servicos atendimento_servicos_atendimento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimento_servicos
    ADD CONSTRAINT atendimento_servicos_atendimento_id_foreign FOREIGN KEY (atendimento_id) REFERENCES public.atendimentos(id) ON DELETE CASCADE;


--
-- Name: atendimento_servicos atendimento_servicos_servico_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimento_servicos
    ADD CONSTRAINT atendimento_servicos_servico_id_foreign FOREIGN KEY (servico_id) REFERENCES public.servicos(id);


--
-- Name: atendimentos atendimentos_agendamento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_agendamento_id_foreign FOREIGN KEY (agendamento_id) REFERENCES public.agendamentos(id) ON DELETE SET NULL;


--
-- Name: atendimentos atendimentos_alterado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_alterado_por_foreign FOREIGN KEY (alterado_por) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: atendimentos atendimentos_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE SET NULL;


--
-- Name: atendimentos atendimentos_estilo_de_corte_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_estilo_de_corte_id_foreign FOREIGN KEY (estilo_de_corte_id) REFERENCES public.estilos_de_corte(id) ON DELETE SET NULL;


--
-- Name: atendimentos atendimentos_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.atendimentos
    ADD CONSTRAINT atendimentos_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id);


--
-- Name: avaliacoes avaliacoes_atendente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_atendente_id_foreign FOREIGN KEY (atendente_id) REFERENCES public.profissionais(id);


--
-- Name: avaliacoes avaliacoes_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.avaliacoes
    ADD CONSTRAINT avaliacoes_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE SET NULL;


--
-- Name: bloqueios_agenda bloqueios_agenda_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bloqueios_agenda
    ADD CONSTRAINT bloqueios_agenda_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id) ON DELETE CASCADE;


--
-- Name: caixas caixas_aberto_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caixas
    ADD CONSTRAINT caixas_aberto_por_foreign FOREIGN KEY (aberto_por) REFERENCES public.users(id);


--
-- Name: caixas caixas_fechado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.caixas
    ADD CONSTRAINT caixas_fechado_por_foreign FOREIGN KEY (fechado_por) REFERENCES public.users(id);


--
-- Name: despesas despesas_caixa_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.despesas
    ADD CONSTRAINT despesas_caixa_id_foreign FOREIGN KEY (caixa_id) REFERENCES public.caixas(id) ON DELETE SET NULL;


--
-- Name: despesas despesas_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.despesas
    ADD CONSTRAINT despesas_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id);


--
-- Name: despesas despesas_registrado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.despesas
    ADD CONSTRAINT despesas_registrado_por_foreign FOREIGN KEY (registrado_por) REFERENCES public.users(id);


--
-- Name: estilos_de_corte estilos_de_corte_servico_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.estilos_de_corte
    ADD CONSTRAINT estilos_de_corte_servico_id_foreign FOREIGN KEY (servico_id) REFERENCES public.servicos(id) ON DELETE RESTRICT;


--
-- Name: fechamentos_mensais fechamentos_mensais_fechado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fechamentos_mensais
    ADD CONSTRAINT fechamentos_mensais_fechado_por_foreign FOREIGN KEY (fechado_por) REFERENCES public.users(id) ON DELETE RESTRICT;


--
-- Name: fiados fiados_atendimento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_atendimento_id_foreign FOREIGN KEY (atendimento_id) REFERENCES public.atendimentos(id) ON DELETE RESTRICT;


--
-- Name: fiados fiados_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id);


--
-- Name: fiados fiados_quitado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.fiados
    ADD CONSTRAINT fiados_quitado_por_foreign FOREIGN KEY (quitado_por) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: horarios_trabalho horarios_trabalho_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.horarios_trabalho
    ADD CONSTRAINT horarios_trabalho_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id) ON DELETE CASCADE;


--
-- Name: indicacoes indicacoes_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.indicacoes
    ADD CONSTRAINT indicacoes_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE CASCADE;


--
-- Name: indicacoes indicacoes_registrado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.indicacoes
    ADD CONSTRAINT indicacoes_registrado_por_foreign FOREIGN KEY (registrado_por) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: metas metas_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.metas
    ADD CONSTRAINT metas_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id) ON DELETE CASCADE;


--
-- Name: movimentos_expositor movimentos_expositor_produto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_expositor
    ADD CONSTRAINT movimentos_expositor_produto_id_foreign FOREIGN KEY (produto_id) REFERENCES public.produtos(id) ON DELETE RESTRICT;


--
-- Name: movimentos_expositor movimentos_expositor_registrado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_expositor
    ADD CONSTRAINT movimentos_expositor_registrado_por_foreign FOREIGN KEY (registrado_por) REFERENCES public.users(id);


--
-- Name: movimentos_expositor movimentos_expositor_venda_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_expositor
    ADD CONSTRAINT movimentos_expositor_venda_id_foreign FOREIGN KEY (venda_id) REFERENCES public.vendas(id) ON DELETE SET NULL;


--
-- Name: movimentos_loja movimentos_loja_produto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_loja
    ADD CONSTRAINT movimentos_loja_produto_id_foreign FOREIGN KEY (produto_id) REFERENCES public.produtos(id) ON DELETE RESTRICT;


--
-- Name: movimentos_loja movimentos_loja_registrado_por_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_loja
    ADD CONSTRAINT movimentos_loja_registrado_por_foreign FOREIGN KEY (registrado_por) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: movimentos_loja movimentos_loja_venda_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.movimentos_loja
    ADD CONSTRAINT movimentos_loja_venda_id_foreign FOREIGN KEY (venda_id) REFERENCES public.vendas(id) ON DELETE SET NULL;


--
-- Name: pagamentos_do_link pagamentos_do_link_agendamento_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.pagamentos_do_link
    ADD CONSTRAINT pagamentos_do_link_agendamento_id_foreign FOREIGN KEY (agendamento_id) REFERENCES public.agendamentos(id) ON DELETE RESTRICT;


--
-- Name: passkeys passkeys_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.passkeys
    ADD CONSTRAINT passkeys_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: plano_servicos plano_servicos_plano_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.plano_servicos
    ADD CONSTRAINT plano_servicos_plano_id_foreign FOREIGN KEY (plano_id) REFERENCES public.planos(id) ON DELETE CASCADE;


--
-- Name: plano_servicos plano_servicos_servico_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.plano_servicos
    ADD CONSTRAINT plano_servicos_servico_id_foreign FOREIGN KEY (servico_id) REFERENCES public.servicos(id) ON DELETE CASCADE;


--
-- Name: profissionais profissionais_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.profissionais
    ADD CONSTRAINT profissionais_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: regras_bonus regras_bonus_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_bonus
    ADD CONSTRAINT regras_bonus_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id) ON DELETE CASCADE;


--
-- Name: regras_comissao_faixas regras_comissao_faixas_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_comissao_faixas
    ADD CONSTRAINT regras_comissao_faixas_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.regras_comissao(profissional_id) ON DELETE CASCADE;


--
-- Name: regras_comissao regras_comissao_profissional_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.regras_comissao
    ADD CONSTRAINT regras_comissao_profissional_id_foreign FOREIGN KEY (profissional_id) REFERENCES public.profissionais(id) ON DELETE CASCADE;


--
-- Name: vendas vendas_cliente_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendas
    ADD CONSTRAINT vendas_cliente_id_foreign FOREIGN KEY (cliente_id) REFERENCES public.clientes(id) ON DELETE SET NULL;


--
-- Name: vendas vendas_produto_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendas
    ADD CONSTRAINT vendas_produto_id_foreign FOREIGN KEY (produto_id) REFERENCES public.produtos(id);


--
-- Name: vendas vendas_vendedor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.vendas
    ADD CONSTRAINT vendas_vendedor_id_foreign FOREIGN KEY (vendedor_id) REFERENCES public.profissionais(id);


--
-- PostgreSQL database dump complete
--

\unrestrict estrutura

