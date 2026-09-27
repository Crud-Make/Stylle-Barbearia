import { Link } from '@inertiajs/react';
import { Menu } from 'lucide-react';
import AppLogoIcon from '@/components/app-logo-icon';
import { Button } from '@/components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import type { NavItem } from '@/types';
import { aoClicarNoMenu } from '@/lib/senha-do-financeiro';

/** Menu de navegação em gaveta lateral, para telas pequenas. */
export default function MobileMenu({ items }: { items: NavItem[] }) {
    return (
        <div className="lg:hidden">
            <Sheet>
                <SheetTrigger asChild>
                    <Button
                        variant="ghost"
                        size="icon"
                        className="mr-2 h-[34px] w-[34px]"
                    >
                        <Menu className="h-5 w-5" />
                        <span className="sr-only">Abrir menu</span>
                    </Button>
                </SheetTrigger>
                <SheetContent
                    side="left"
                    className="bg-sidebar flex h-full w-64 flex-col items-stretch justify-between"
                >
                    <SheetTitle className="sr-only">
                        Menu de navegação
                    </SheetTitle>
                    <SheetHeader className="flex justify-start text-left">
                        <AppLogoIcon className="h-6 w-6" />
                    </SheetHeader>
                    <div className="flex h-full flex-1 flex-col space-y-4 p-4">
                        <div className="flex h-full flex-col justify-between text-sm">
                            <div className="flex flex-col space-y-4">
                                {items.map((item) => (
                                    <Link
                                        key={item.title}
                                        href={item.href}
                                        onClick={(evento) =>
                                            aoClicarNoMenu(
                                                item.pedeSenha,
                                                evento,
                                            )
                                        }
                                        className="flex items-center space-x-2 font-medium"
                                    >
                                        {item.icon && (
                                            <item.icon className="h-5 w-5" />
                                        )}
                                        <span>{item.title}</span>
                                    </Link>
                                ))}
                            </div>
                        </div>
                    </div>
                </SheetContent>
            </Sheet>
        </div>
    );
}
