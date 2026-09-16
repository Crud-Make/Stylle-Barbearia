export type AuthData = {
    user: UserData | null;
};
export type CategoriaServico = 'comum' | 'extra' | 'combo';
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
export type FormaPagamento = 'pix' | 'dinheiro' | 'cartao';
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
export type PaginatedDataCollection<TKey, TValue> = LengthAwarePaginator<
    TKey,
    TValue
>;
export type Papel = 'dono' | 'atendente' | 'barbeiro';
export type Periodo = 'semanal' | 'mensal';
export type SharedPropsData = {
    name: string;
    auth: AuthData;
    sidebarOpen: boolean;
};
export type StatusAgendamento =
    | 'agendado'
    | 'atendido'
    | 'faltou'
    | 'cancelado';
export type TipoProduto = 'revenda' | 'expositor';
export type UserData = {
    id: number;
    name: string;
    email: string;
    email_verified_at: string | null;
};
