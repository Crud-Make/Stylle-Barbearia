import type {
    AtendimentoDoDiaData,
    CartaoDoBarbeiroData,
    DiaDoGraficoData,
    FatiaDePagamentoData,
    GraficosDoPainelData,
    IndicadoresDaBarbeariaData,
    ResumoDoDiaData,
} from './generated';

/** O servidor omite os campos em R$ de quem não pode vê-los (atendente, barbeiro). */
type SemValores<T, K extends keyof T> = Omit<T, K> & Partial<Pick<T, K>>;

export type BarbeariaNaTela = SemValores<
    IndicadoresDaBarbeariaData,
    | 'faturamentoCentavos'
    | 'vendasCentavos'
    | 'bebidasCentavos'
    | 'caixinhaCentavos'
>;
export type CartaoNaTela = SemValores<
    CartaoDoBarbeiroData,
    'faturamentoHojeCentavos'
>;
export type AtendimentoNaTela = SemValores<
    AtendimentoDoDiaData,
    'valorCentavos'
>;

export type DiaNaTela = SemValores<DiaDoGraficoData, 'faturamentoCentavos'>;
export type FatiaNaTela = SemValores<FatiaDePagamentoData, 'valorCentavos'>;

export type GraficosNaTela = Omit<
    GraficosDoPainelData,
    'porDia' | 'formasDePagamento'
> & {
    porDia: DiaNaTela[];
    formasDePagamento: FatiaNaTela[];
};

export type ResumoNaTela = Omit<
    ResumoDoDiaData,
    'barbearia' | 'barbeiros' | 'atendimentos'
> & {
    barbearia: BarbeariaNaTela;
    barbeiros: CartaoNaTela[];
    atendimentos: AtendimentoNaTela[];
};
