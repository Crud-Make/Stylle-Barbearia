import type { FormEvent } from 'react';
import { useState } from 'react';
import { categoriasDeServico } from '@/schemas/cadastros/servico';
import type { CategoriaServico, ServicoData } from '@/types';

export type PreviaDoServico = {
    nome: string;
    categoria: CategoriaServico;
    preco: string;
    duracaoMin: number;
    ativo: boolean;
};

const ehCategoria = (valor: string): valor is CategoriaServico =>
    (categoriasDeServico as readonly string[]).includes(valor);

/** Número digitado ou zero, para a prévia nunca mostrar "NaN". */
const texto = (valor: FormDataEntryValue | null): string =>
    typeof valor === 'string' ? valor : '';

const numeroOuZero = (valor: FormDataEntryValue | null): number => {
    const numero = Number(texto(valor));

    return Number.isFinite(numero) && numero > 0 ? numero : 0;
};

/**
 * Prévia do cartão do serviço enquanto o formulário é preenchido. Os campos continuam não
 * controlados: a prévia relê o formulário a cada mudança que sobe até o contêiner.
 */
export function usePreviaDoServico(servico: ServicoData | null) {
    const [previa, setPrevia] = useState<PreviaDoServico>({
        nome: servico?.nome ?? '',
        categoria: servico?.categoria ?? 'comum',
        preco: servico?.preco ?? '0',
        duracaoMin: servico?.duracao_min ?? 30,
        ativo: servico?.ativo ?? true,
    });

    const aoMudar = (evento: FormEvent<HTMLElement>): void => {
        const formulario = (evento.target as HTMLElement).closest('form');

        if (formulario === null) {
            return;
        }

        const dados = new FormData(formulario);
        const categoria = texto(dados.get('categoria'));

        setPrevia({
            nome: texto(dados.get('nome')).trim(),
            categoria: ehCategoria(categoria) ? categoria : 'comum',
            preco: String(numeroOuZero(dados.get('preco'))),
            duracaoMin: Math.round(numeroOuZero(dados.get('duracao_min'))),
            ativo: dados.has('ativo'),
        });
    };

    return { previa, aoMudar };
}
