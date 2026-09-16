import { Badge } from '@/components/ui/badge';

/** Selo de ativo/inativo de um registro que é desativado em vez de apagado. */
export default function Situacao({ ativo }: { ativo: boolean }) {
    return ativo ? (
        <Badge variant="secondary">Ativo</Badge>
    ) : (
        <Badge variant="outline">Inativo</Badge>
    );
}
