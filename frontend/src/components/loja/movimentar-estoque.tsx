import { PackageMinus, PackagePlus } from 'lucide-react';
import { useState } from 'react';
import FormularioDoMovimento from '@/components/loja/formulario-do-movimento';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { novaChave } from '@/lib/reais-digitados';
import type { ProdutoDaLojaData } from '@/types';

type Tipo = 'entrada' | 'saida';

const textos = {
    entrada: {
        botao: 'Entrada',
        titulo: 'Entrada de',
        descricao: 'Quantas unidades chegaram?',
        salvar: 'Registrar entrada',
        Icone: PackagePlus,
    },
    saida: {
        botao: 'Saída',
        titulo: 'Saída de',
        descricao:
            'Unidades que saíram sem venda: perda, uso no salão, devolução.',
        salvar: 'Registrar saída',
        Icone: PackageMinus,
    },
} as const;

/** Entrada (chegou mercadoria) ou saída sem venda de um produto da loja, feita pelo dono. */
export default function MovimentarEstoque({
    produto,
    tipo,
}: {
    produto: ProdutoDaLojaData;
    tipo: Tipo;
}) {
    const [aberto, setAberto] = useState(false);
    const [chave, setChave] = useState('');
    const texto = textos[tipo];

    function mudar(abrir: boolean) {
        if (abrir) {
            setChave(novaChave());
        }

        setAberto(abrir);
    }

    return (
        <Dialog open={aberto} onOpenChange={mudar}>
            <DialogTrigger asChild>
                <Button
                    variant="outline"
                    size="sm"
                    disabled={tipo === 'saida' && !produto.estoque}
                >
                    <texto.Icone />
                    {texto.botao}
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>
                        {texto.titulo} {produto.nome}
                    </DialogTitle>
                    <DialogDescription>
                        {texto.descricao}{' '}
                        {produto.estoque === null
                            ? 'Ainda sem contagem.'
                            : `Estoque agora: ${produto.estoque}.`}
                    </DialogDescription>
                </DialogHeader>
                <FormularioDoMovimento
                    produto={produto}
                    tipo={tipo}
                    chave={chave}
                    rotulo={texto.salvar}
                    aoSalvar={() => setAberto(false)}
                />
            </DialogContent>
        </Dialog>
    );
}
