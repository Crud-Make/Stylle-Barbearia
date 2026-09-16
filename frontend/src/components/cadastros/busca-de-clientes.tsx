import { Form } from '@inertiajs/react';
import { Search } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

/** Busca de clientes por nome ou telefone; o termo vai na query string (?busca=). */
export default function BuscaDeClientes({ busca }: { busca: string }) {
    return (
        <Form
            {...ClienteController.index.form()}
            options={{ preserveState: true, replace: true }}
            className="flex max-w-md gap-2"
            role="search"
        >
            <Input
                name="busca"
                defaultValue={busca}
                placeholder="Buscar por nome ou telefone"
                aria-label="Buscar por nome ou telefone"
            />
            <Button type="submit" variant="secondary">
                <Search />
                Buscar
            </Button>
        </Form>
    );
}
