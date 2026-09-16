/** Página de um LengthAwarePaginator do Laravel, como o Inertia a recebe (toArray). */
export type Paginacao<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
    prev_page_url: string | null;
    next_page_url: string | null;
};
