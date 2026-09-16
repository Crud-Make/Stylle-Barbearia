import { usePage } from '@inertiajs/react';
import { Search } from 'lucide-react';
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { UserMenuContent } from '@/components/user-menu-content';
import { useInitials } from '@/hooks/use-initials';

/** Busca e menu do usuário no canto direito do cabeçalho. */
export default function UserActions() {
    const { auth } = usePage().props;
    const getInitials = useInitials();

    return (
        <div className="ml-auto flex items-center space-x-2">
            <div className="relative flex items-center space-x-1">
                <Button
                    variant="ghost"
                    size="icon"
                    className="group h-9 w-9 cursor-pointer"
                >
                    <Search className="!size-5 opacity-80 group-hover:opacity-100" />
                    <span className="sr-only">Buscar</span>
                </Button>
            </div>
            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    <Button
                        variant="ghost"
                        className="size-10 rounded-full p-1"
                        aria-label="Menu do usuário"
                    >
                        <Avatar className="size-8 overflow-hidden rounded-full">
                            <AvatarFallback className="rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                {getInitials(auth.user?.name ?? '')}
                            </AvatarFallback>
                        </Avatar>
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent className="w-56" align="end">
                    {auth.user && <UserMenuContent user={auth.user} />}
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    );
}
