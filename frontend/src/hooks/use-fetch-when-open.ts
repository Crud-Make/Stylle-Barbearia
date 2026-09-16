import { useEffect, useRef } from 'react';

/**
 * Chama `fetch` quando o modal abre e ainda não há dados carregados. Guarda a função num ref
 * para não refazer a busca só porque a referência mudou.
 */
export function useFetchWhenOpen(
    isOpen: boolean,
    hasData: boolean,
    fetch: () => Promise<void>,
): void {
    const fetchRef = useRef(fetch);

    useEffect(() => {
        fetchRef.current = fetch;
    }, [fetch]);

    useEffect(() => {
        if (isOpen && !hasData) {
            void fetchRef.current();
        }
    }, [isOpen, hasData]);
}
