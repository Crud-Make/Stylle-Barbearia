import { Form, Link } from '@inertiajs/react';
import { Search, X } from 'lucide-react';
import ClienteController from '@/actions/App/Http/Controllers/Cadastros/ClienteController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';

/** Busca de clientes por nome ou telefone; o termo vai na query string (?busca=). */
export default function BuscaDeClientes({ busca }: { busca: string }) {
    return (
        <Form
            {...ClienteController.index.form()}
            options={{ preserveState: true, replace: true }}
            className="flex w-full gap-2 md:max-w-xl"
            role="search"
        >
            <div className="relative flex-1">
                <Search className="text-muted-foreground pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2" />
                <Input
                    key={busca}
                    name="busca"
                    type="search"
                    defaultValue={busca}
                    placeholder="Buscar por nome ou telefone"
                    aria-label="Buscar por nome ou telefone"
                    className="h-11 pr-11 pl-10 text-base md:text-sm [&::-webkit-search-cancel-button]:hidden"
                />
                {busca !== '' && (
                    <Link
                        href={ClienteController.index()}
                        aria-label="Limpar busca"
                        className="text-muted-foreground hover:text-foreground absolute top-0 right-0 flex size-11 items-center justify-center"
                    >
                        <X className="size-4" />
                    </Link>
                )}
            </div>
            <Button type="submit" variant="secondary" className="h-11 px-4">
                Buscar
            </Button>
        </Form>
    );
}
