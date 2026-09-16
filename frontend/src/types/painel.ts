import type {
    AtendimentoDoDiaData,
    CartaoDoBarbeiroData,
    IndicadoresDaBarbeariaData,
    ResumoDoDiaData,
} from './generated';

/** O servidor omite os campos em R$ de quem não pode vê-los (atendente, barbeiro). */
type SemValores<T, K extends keyof T> = Omit<T, K> & Partial<Pick<T, K>>;

export type BarbeariaNaTela = SemValores<
    IndicadoresDaBarbeariaData,
    'faturamentoCentavos' | 'vendasCentavos' | 'caixinhaCentavos'
>;
export type CartaoNaTela = SemValores<
    CartaoDoBarbeiroData,
    'faturamentoHojeCentavos'
>;
export type AtendimentoNaTela = SemValores<
    AtendimentoDoDiaData,
    'valorCentavos'
>;

export type ResumoNaTela = Omit<
    ResumoDoDiaData,
    'barbearia' | 'barbeiros' | 'atendimentos'
> & {
    barbearia: BarbeariaNaTela;
    barbeiros: CartaoNaTela[];
    atendimentos: AtendimentoNaTela[];
};
