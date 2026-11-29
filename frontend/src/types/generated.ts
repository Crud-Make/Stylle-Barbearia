export type AcertoDoBarbeiroData = {
    id: string;
    nome: string;
    atendimentos: number;
    servicosCentavos: number;
    comissaoServicosCentavos: number;
    comissaoProdutosCentavos: number;
    caixinhaCentavos: number;
    valesCentavos: number;
    aReceberCentavos: number;
    salarioCentavos: number;
};
export type AgendaDoDiaData = {
    data: string;
    barbeiros: BarbeiroNaAgendaData[];
    horarios: HorarioMarcadoData[];
    servicos: ServicoParaMarcarData[];
    cortes: OpcaoDeCorteData[];
};
export type AgendamentoConfirmadoData = {
    cliente: string;
    barbeiro: string;
    data: string;
    hora: string;
    servicos: string;
};
export type AssinaturaAtivaData = {
    id: string;
    clienteId: string;
    cliente: string;
    plano: string;
    mensal: boolean;
    saldos: SaldoDoServicoData[];
    validoAte: string | null;
    vendedorId: string | null;
    vendedor: string | null;
    observacao: string | null;
};
export type AtendimentoDoCaixaData = {
    id: string;
    hora: string | null;
    barbeiro: string;
    servicos: string;
    corte: string | null;
    cliente: string;
    formaPagamento: string | null;
    valorCentavos: number;
    caixinhaCentavos: number;
    profissionalId: string;
    servicoIds: string[];
    clienteId: string | null;
    observacao: string | null;
    alteradoPor: string | null;
    alteradoEm: string | null;
    doCombo: boolean;
    infantil: boolean;
    planoCentavos: number;
};
export type AtendimentoDoDiaData = {
    hora: string | null;
    cliente: string;
    barbeiro: string;
    valorCentavos: number;
    formaPagamento: string | null;
};
export type AtendimentosNoDiaData = {
    data: string;
    atendimentos: number;
};
export type AuthData = {
    user: UserData | null;
};
export type BarbeiroDoMesData = {
    id: string;
    nome: string;
    fotoUrl: string | null;
    cortes: number;
    comCadastro: number;
    faturadoCentavos: number | null;
    agenda: NumerosDaAgendaData;
};
export type BarbeiroDoMeuPainelData = {
    id: string;
    nome: string;
    fotoUrl: string | null;
};
export type BarbeiroNaAgendaData = {
    id: string;
    nome: string;
    inicio: string | null;
    fim: string | null;
    fotoUrl: string | null;
};
export type BarbeiroNoCaixaData = {
    nome: string;
    atendimentos: number;
    valorCentavos: number;
};
export type BarbeiroParaAgendarData = {
    id: string;
    nome: string;
    diasDaSemana: number[];
};
export type BarbeiroParaEntrarData = {
    id: string;
    nome: string;
    fotoUrl: string | null;
};
export type BebidaDoExpositorData = {
    id: string;
    nome: string;
    precoCentavos: number;
    estoque: number;
    estoqueMinimo: number;
};
export type CaixaDoDiaData = {
    data: string;
    caixa: SituacaoDoCaixaData | null;
    atendimentos: number;
    atendimentosDePlano: number;
    entradas: EntradaPorFormaData[];
    totalCentavos: number;
    saidas: SaidaDoCaixaData[];
    totalSaidasCentavos: number;
    saidasEmDinheiroCentavos: number;
    saldoDoDiaCentavos: number;
    dinheiroEsperadoCentavos: number;
    diferencaCentavos: number | null;
    atendimentosDeHoje: AtendimentoDoCaixaData[];
    faturamentoCentavos: number;
    ticketMedioCentavos: number | null;
    comissoesCentavos: number | null;
    lucroCentavos: number | null;
    fiadoCentavos: number;
    planoCentavos: number;
    bebidasVendidas: number;
};
export type CardapioData = {
    estilos: EstiloDeCorteData[];
    servicos: OpcaoDeServicoDoCardapioData[];
};
export type CartaoDoBarbeiroData = {
    id: string;
    nome: string;
    atendimentosHoje: number;
    faturamentoHojeCentavos: number;
    produtosVendidosHoje: number;
    progresso: ProgressoDaMetaData | null;
    fotoUrl: string | null;
};
export type CategoriaDeCorte =
    | 'degrade'
    | 'social'
    | 'moderno'
    | 'infantil'
    | 'barba';
export type CategoriaDespesa = 'contas' | 'produtos' | 'vale' | 'outros';
export type CategoriaServico = 'comum' | 'extra' | 'combo';
export type ClienteData = {
    id: string;
    nome: string;
    telefone: string | null;
    observacao: string | null;
    aniversario: string | null;
    cidade: string | null;
    ultimaVisita: string | null;
    diasSemVisita: number | null;
    atendimentos: number;
    fidelidade: FidelidadeData;
};
export type ClienteDoBarbeiroData = {
    id: string;
    nome: string;
    vezes: number;
    ultimaVisita: string;
};
export type ClienteDoPlanoData = {
    id: string;
    clienteId: string;
    cliente: string;
    plano: string;
    mensal: boolean;
    inicio: string;
    validoAte: string | null;
    diasRestantes: number | null;
    vendedor: string | null;
    linhas: LinhaDoPlanoData[];
    servicos: ServicoDoPlanoData[];
};
export type ClienteNoRankingData = {
    posicao: number;
    id: string;
    nome: string;
    indicacoes: number;
    pontos: number;
    pontosTotais: number;
};
export type ClienteParaMarcarData = {
    id: string;
    nome: string;
    telefone: string | null;
    aniversario: string | null;
    cidade: string | null;
};
export type ComboData = {
    id: string;
    nome: string;
    precoCentavos: number;
    usos: number;
    servico: string;
    mensal: boolean;
};
export type ComboDoClienteData = {
    assinaturaId: string;
    plano: string;
    restam: number;
    total: number;
    servicoIds: string[];
    sobrancelhaDisponivel: boolean;
    mensal: boolean;
    saldos: SaldoDoServicoData[];
    valorPorUsoCentavos: number;
};
export type ComoFoiODiaData = {
    data: string;
    atendimentos: number;
    faturamentoCentavos: number;
    diferencaParaSemanaPassada: number | null;
    recorde: RecordeDoDia | null;
    meta: number | null;
    realizadosNaMeta: number;
    sequencia: number;
};
export type ComparacaoDoMesData = {
    mes: string;
    ateODia: string;
    atendimentos: number;
    entradasCentavos: number;
    lucroCentavos: number;
};
export type CorteFeitoData = {
    id: string;
    data: string;
    hora: string | null;
    cliente: string | null;
    servicos: string;
    corte: string | null;
};
export type CortesDoBarbeiroData = {
    mes: string;
    cortes: number;
    semCadastro: number;
    clientes: ClienteDoBarbeiroData[];
    faturadoCentavos: number | null;
};
export type CursorPaginatedDataCollection<TKey, TValue> = CursorPaginator<
    TKey,
    TValue
>;
export type CursorPaginator<TKey, TValue> = {
    data: TKey extends string ? Record<TKey, TValue> : TValue[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    meta: {
        path: string;
        per_page: number;
        next_cursor: string | null;
        next_page_url: string | null;
        prev_cursor: string | null;
        prev_page_url: string | null;
    };
};
export type CursorPaginatorInterface<TKey, TValue> = CursorPaginator<
    TKey,
    TValue
>;
export type DiaDaSemanaData = {
    data: string;
    marcados: number;
    atende: boolean;
};
export type DiaDeJornadaData = {
    diaSemana: number;
    trabalha: boolean;
    inicio: string | null;
    fim: string | null;
};
export type DiaDoBarbeiroData = {
    profissionalId: string;
    data: string;
    atendimentos: number;
};
export type DiaDoFinanceiroData = {
    data: string;
    atendimentos: number;
    infantis: number;
    servicosCentavos: number;
    caixinhaCentavos: number;
    vendasCentavos: number;
    entradasCentavos: number;
    comissoesCentavos: number;
    saidasCentavos: number;
    lucroCentavos: number;
    caixa: string | null;
    planoCentavos: number;
    vendaDePlanosCentavos: number;
};
export type DiaDoGraficoData = {
    data: string;
    atendimentos: number;
    faturamentoCentavos: number;
};
export type EntradaPorFormaData = {
    forma: string;
    servicosCentavos: number;
    caixinhaCentavos: number;
    vendasCentavos: number;
    totalCentavos: number;
    fiadosRecebidosCentavos: number;
    bebidasCentavos: number;
};
export type EstiloDeCorteData = {
    id: string;
    nome: string;
    descricao: string | null;
    categoria: CategoriaDeCorte;
    servicoId: string;
    servico: string;
    precoCentavos: number;
    duracaoMin: number;
    fotoUrl: string | null;
    ativo: boolean;
};
export type EstoqueBaixoData = {
    nome: string;
    estoque: number;
    estoqueMinimo: number;
};
export type FaixaComissaoData = {
    a_partir_de: number;
    percentual: string;
};
export type FaixaDeComissaoData = {
    periodo: Periodo;
    atendimentos: number;
    percentual: string;
    proximoPercentual: string | null;
    faltam: number | null;
};
export type FaixaDeHorarioData = {
    diaSemana: number;
    hora: number;
    atendimentos: number;
};
export type FatiaDePagamentoData = {
    forma: string;
    atendimentos: number;
    valorCentavos: number;
};
export type FechamentoDoMesData = {
    fechadoPor: string;
    fechadoEm: string;
    observacao: string | null;
    entradasCentavos: number;
    lucroCentavos: number;
};
export type FecharMesData = {
    mes: string;
    observacao: string | null;
};
export type FiadoEmAbertoData = {
    id: string;
    cliente: string;
    telefone: string | null;
    valorCentavos: number;
    data: string;
    diasEmAberto: number;
    descricao: string | null;
};
export type FiadoRecebidoData = {
    id: string;
    cliente: string;
    valorCentavos: number;
    recebidoEm: string;
    forma: FormaPagamento | null;
};
export type FiadosData = {
    emAberto: FiadoEmAbertoData[];
    totalEmAbertoCentavos: number;
    clientesDevendo: number;
    recebidosNoMes: FiadoRecebidoData[];
    totalRecebidoNoMesCentavos: number;
};
export type FidelidadeData = {
    atendimentosNoMes: number;
    atendimentosPorCorte: number;
    ganhouCorte: boolean;
};
export type FinanceiroDoMesData = {
    mes: string;
    atendimentos: number;
    servicosCentavos: number;
    caixinhaCentavos: number;
    vendasCentavos: number;
    entradasCentavos: number;
    comissoesCentavos: number;
    saidasCentavos: number;
    lucroCentavos: number;
    entradasPorForma: EntradaPorFormaData[];
    dias: DiaDoFinanceiroData[];
    diasComCaixaAberto: string[];
    fechamento: FechamentoDoMesData | null;
    podeFechar: boolean;
    saidasPorCategoria: SaidaPorCategoriaData[];
    mesAnterior: ComparacaoDoMesData | null;
    atendimentosInfantis: number;
    salariosCentavos: number;
    planoCentavos: number;
    vendaDePlanosCentavos: number;
};
export type FormaPagamento = 'pix' | 'dinheiro' | 'cartao' | 'fiado';
export type GanhoDoDiaData = {
    dia: number;
    acumuladoCentavos: number;
    mesPassadoCentavos: number;
};
export type GanhoDoMesData = {
    mes: string;
    comissaoServicosCentavos: number;
    comissaoProdutosCentavos: number;
    caixinhaCentavos: number;
    valesCentavos: number;
    salarioCentavos: number;
    totalCentavos: number;
    dias: GanhoDoDiaData[];
};
export type GraficosDoCaixaData = {
    porBarbeiro: BarbeiroNoCaixaData[];
    porHora: HoraDoCaixaData[];
    infantis: number;
};
export type GraficosDoPainelData = {
    porDia: DiaDoGraficoData[];
    formasDePagamento: FatiaDePagamentoData[];
    horarios: FaixaDeHorarioData[];
    porBarbeiroPorDia: DiaDoBarbeiroData[];
};
export type HoraDoCaixaData = {
    hora: number;
    atendimentos: number;
};
export type HorarioDeHojeData = {
    id: string;
    inicio: string;
    fim: string;
    cliente: string | null;
    servicos: string[];
    corte: string | null;
    status: StatusAgendamento;
};
export type HorarioDoBarbeiroData = {
    id: string;
    data: string;
    inicio: string;
    cliente: string | null;
    servicos: string;
};
export type HorarioEscolhendoCorteData = {
    id: string;
    data: string;
    hora: string;
    cliente: string | null;
    barbeiro: string;
    estiloDeCorteId: string | null;
};
export type HorarioMarcadoData = {
    id: string;
    profissionalId: string;
    inicio: string;
    fim: string;
    status: StatusAgendamento;
    origem: OrigemAgendamento;
    clienteId: string | null;
    cliente: string | null;
    telefone: string | null;
    aniversarioNaSemana: boolean;
    servicos: string;
    observacao: string | null;
    corte: string | null;
    corteFotoUrl: string | null;
    pagoNoLink: boolean;
    reservadoAte: string | null;
};
export type IndicacaoDoMesData = {
    id: string;
    clienteNome: string;
    indicadoNome: string;
    data: string;
};
export type IndicacoesDoMesData = {
    mes: string;
    ranking: ClienteNoRankingData[];
    indicacoes: IndicacaoDoMesData[];
};
export type IndicadoresDaBarbeariaData = {
    atendimentos: number;
    faturamentoCentavos: number;
    vendasQuantidade: number;
    vendasCentavos: number;
    caixinhaCentavos: number;
    progresso: ProgressoDaMetaData | null;
    bebidasQuantidade: number;
    bebidasCentavos: number;
};
export type JanelaDoPainel = 'dia' | 'semana' | 'mes';
export type LengthAwarePaginator<TKey, TValue> = {
    data: TKey extends string ? Record<TKey, TValue> : TValue[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    meta: {
        total: number;
        current_page: number;
        first_page_url: string;
        from: number | null;
        last_page: number;
        last_page_url: string;
        next_page_url: string | null;
        path: string;
        per_page: number;
        prev_page_url: string | null;
        to: number | null;
    };
};
export type LengthAwarePaginatorInterface<TKey, TValue> = LengthAwarePaginator<
    TKey,
    TValue
>;
export type LinhaDoPlanoData = {
    servico: string;
    total: number;
    usos: UsoDoPlanoData[];
};
export type MarcaData = {
    slug: string;
    nome: string;
    nomeCompleto: string;
    logoEscura: boolean;
    destaque: string;
    whatsapp: string | null;
};
export type MesDoBarbeiroData = {
    profissional: ProfissionalData;
    cortes: CortesDoBarbeiroData;
    produtosVendidos: ProdutoVendidoData[];
    proximos: HorarioDoBarbeiroData[];
    cortesFeitos: CorteFeitoData[];
};
export type MeuAtendimentoData = {
    id: string;
    data: string;
    hora: string | null;
    cliente: string | null;
    servicos: string[];
    valorCentavos: number;
    formaPagamento: FormaPagamento | null;
    caixinhaCentavos: number;
    infantil: boolean;
};
export type MeuPainelData = {
    barbeiro: BarbeiroDoMeuPainelData;
    producao: ProducaoDoPeriodoData;
    anterior: ProducaoDoPeriodoData;
    ganho: GanhoDoMesData;
    faixa: FaixaDeComissaoData | null;
    meta: ProgressoDaMetaData | null;
    atendimentos: MeuAtendimentoData[];
    agendaDeHoje: HorarioDeHojeData[];
};
export type MovimentoDaLojaData = {
    id: string;
    quando: string;
    produto: string;
    tipo: TipoMovimentoLoja;
    quantidade: number;
    motivo: string | null;
    registradoPor: string | null;
};
export type MovimentoDoExpositorData = {
    id: string;
    quando: string;
    bebida: string;
    tipo: TipoMovimentoExpositor;
    quantidade: number;
    quem: string | null;
};
export type NumerosDaAgendaData = {
    marcados: number;
    atendidos: number;
    faltas: number;
    desmarcados: number;
};
export type OpcaoDeBarbeiroData = {
    id: string;
    nome: string;
};
export type OpcaoDeClienteData = {
    id: string;
    nome: string;
    telefone: string | null;
    combo: ComboDoClienteData | null;
};
export type OpcaoDeCorteData = {
    id: string;
    nome: string;
    servicoId: string;
    fotoUrl: string | null;
};
export type OpcaoDeServicoData = {
    id: string;
    nome: string;
    categoria: string;
    precoCentavos: number;
};
export type OpcaoDeServicoDoCardapioData = {
    id: string;
    nome: string;
};
export type OpcoesDaLojaData = {
    produtos: ProdutoDaLojaData[];
    vendedores: VendedorDaLojaData[];
};
export type OpcoesDeAtendimentoData = {
    barbeiros: OpcaoDeBarbeiroData[];
    servicos: OpcaoDeServicoData[];
    clientes: OpcaoDeClienteData[];
    cortes: OpcaoDeCorteData[];
};
export type OpcoesDoPlanoData = {
    clientes: OpcaoDeClienteData[];
    vendedores: VendedorDaLojaData[];
    barbeiros: OpcaoDeBarbeiroData[];
};
export type OrigemAgendamento = 'balcao' | 'link';
export type PaginaDeAgendarData = {
    barbeiros: BarbeiroParaAgendarData[];
    servicos: ServicoParaMarcarData[];
    dias: string[];
    pagarNoLink: boolean;
};
export type PaginatedDataCollection<TKey, TValue> = LengthAwarePaginator<
    TKey,
    TValue
>;
export type Papel = 'dono' | 'atendente' | 'barbeiro';
export type PedidoDeAcessoData = {
    id: number;
    nome: string;
    email: string;
    criado_em: string;
    sugestao_id: string | null;
};
export type PedidosDeAcessoData = {
    pedidos: PedidoDeAcessoData[];
    sem_conta: ProfissionalSemContaData[];
};
export type Periodo = 'semanal' | 'mensal';
export type PixDoLinkData = {
    id: string;
    status: StatusPagamento;
    valor: string;
    copiaECola: string | null;
    qrCode: string | null;
    expiraEm: string;
    horario: AgendamentoConfirmadoData;
};
export type PlanoAVendaData = {
    id: string;
    nome: string;
    precoCentavos: number;
    atendimentos: number;
    validadeDias: number;
};
export type PosicaoNoRankingData = {
    posicao: number;
    id: string;
    nome: string;
    fotoUrl: string | null;
    valor: number | null;
};
export type ProducaoDoPeriodoData = {
    inicio: string;
    fim: string;
    atendimentos: number;
    servicos: number;
    faturadoCentavos: number;
    caixinhaCentavos: number;
    porDia: AtendimentosNoDiaData[];
};
export type ProdutoDaLojaData = {
    id: string;
    nome: string;
    precoCentavos: number;
    comissaoPercentual: string | null;
    ativo: boolean;
    vendidosNoMes: number;
    vendidoNoMesCentavos: number;
    estoque: number | null;
    estoqueMinimo: number;
};
export type ProdutoVendidoData = {
    produto: string;
    quantidade: number;
    totalCentavos: number | null;
    vendas: VendaDoBarbeiroData[];
};
export type ProfissionalData = {
    id: string;
    nome: string;
    papel: Papel;
    nivel: number | null;
    faz_atendimento: boolean;
    ativo: boolean;
    comissao: RegraComissaoData | null;
    foto_url: string | null;
    acesso: string | null;
    salario_fixo: string | null;
};
export type ProfissionalDoValeData = {
    id: string;
    nome: string;
};
export type ProfissionalSemContaData = {
    id: string;
    nome: string;
    papel: Papel;
};
export type ProgressoDaMetaData = {
    periodo: string;
    inicio: string;
    fim: string;
    meta: number;
    realizados: number;
    faltam: number;
    metaDeHoje: number;
    diasUteisRestantes: number;
    metaPorDia: number;
};
export type RankingDosBarbeirosData = {
    mes: string;
    atendimentos: PosicaoNoRankingData[];
    servicos: PosicaoNoRankingData[];
    produtos: PosicaoNoRankingData[];
    faturamento: PosicaoNoRankingData[];
};
export type ReceberFiadoData = {
    forma: FormaPagamento;
};
export type RecordeDoDia = 'mes' | 'dia_da_semana';
export type RegraComissaoData = {
    periodo: Periodo;
    faixas: FaixaComissaoData[];
};
export type ResumoDoDiaData = {
    data: string;
    barbearia: IndicadoresDaBarbeariaData;
    barbeiros: CartaoDoBarbeiroData[];
    atendimentos: AtendimentoDoDiaData[];
};
export type SaidaDoCaixaData = {
    id: string;
    hora: string;
    descricao: string;
    categoria: CategoriaDespesa;
    forma: FormaPagamento;
    valorCentavos: number;
    profissional: string | null;
};
export type SaidaPorCategoriaData = {
    categoria: string;
    totalCentavos: number;
};
export type SaldoDoServicoData = {
    servicoId: string | null;
    servico: string;
    restam: number;
    total: number;
};
export type SalvarMetaData = {
    profissionalId: string | null;
    periodo: Periodo;
    atendimentos: number;
};
export type SenhaDoFinanceiroData = {
    senha: string;
};
export type ServicoData = {
    id: string;
    nome: string;
    categoria: CategoriaServico;
    preco: string;
    duracao_min: number;
    ativo: boolean;
};
export type ServicoDoPlanoData = {
    id: string;
    nome: string;
    restam: number;
};
export type ServicoParaMarcarData = {
    id: string;
    nome: string;
    categoria: CategoriaServico;
    duracaoMin: number;
    precoCentavos: number;
};
export type SharedPropsData = {
    name: string;
    marca: MarcaData;
    auth: AuthData;
    sidebarOpen: boolean;
    pedidosDeAcesso: number;
    verFinanceiro: boolean;
    financeiroTemSenha: boolean;
    verFiado: boolean;
    verMeuPainel: boolean;
    areaDoBarbeiro: boolean;
};
export type SituacaoDoCaixaData = {
    id: string;
    fechado: boolean;
    abertoPor: string;
    abertoAs: string;
    valorAberturaCentavos: number;
    fechadoPor: string | null;
    fechadoAs: string | null;
    valorContadoCentavos: number | null;
    observacaoFechamento: string | null;
};
export type SituacaoDoExpositorData = {
    bebidas: BebidaDoExpositorData[];
    totalDeItens: number;
    precisamDeReposicao: number;
    movimentos: MovimentoDoExpositorData[];
};
export type StatusAgendamento =
    | 'agendado'
    | 'atendido'
    | 'faltou'
    | 'cancelado'
    | 'aguardando_pagamento';
export type StatusPagamento =
    | 'pendente'
    | 'pago'
    | 'expirado'
    | 'pago_sem_horario'
    | 'falhou';
export type TipoMovimentoExpositor = 'entrada' | 'saida' | 'ajuste';
export type TipoMovimentoLoja = 'entrada' | 'saida' | 'venda';
export type TipoPlano = 'combo' | 'mensal';
export type TipoProduto = 'revenda' | 'expositor';
export type UserData = {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
};
export type UsoDoPlanoData = {
    data: string;
    barbeiro: string | null;
};
export type VendaDoBarbeiroData = {
    data: string;
    cliente: string | null;
    quantidade: number;
    totalCentavos: number | null;
};
export type VendaDoProdutoData = {
    id: string;
    dia: string;
    hora: string | null;
    quantidade: number;
    valorCentavos: number;
    formaPagamento: FormaPagamento | null;
    vendedor: string | null;
    comissaoCentavos: number;
    cliente: string | null;
};
export type VendasDoProdutoData = {
    produtoId: string;
    nome: string;
    mes: string;
    estoque: number | null;
    vendidos: number;
    totalCentavos: number;
    comissaoCentavos: number;
    vendas: VendaDoProdutoData[];
    movimentos: MovimentoDaLojaData[];
};
export type VendedorDaLojaData = {
    id: string;
    nome: string;
};
