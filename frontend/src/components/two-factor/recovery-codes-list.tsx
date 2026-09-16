import type { RefObject } from 'react';
import AlertError from '@/components/alert-error';

type Props = {
    codesAreVisible: boolean;
    recoveryCodesList: string[];
    errors: string[];
    codesSectionRef: RefObject<HTMLDivElement | null>;
};

/** Área recolhível com os códigos de recuperação (ou o esqueleto enquanto carregam). */
export default function RecoveryCodesList({
    codesAreVisible,
    recoveryCodesList,
    errors,
    codesSectionRef,
}: Props) {
    return (
        <div
            id="recovery-codes-section"
            className={`relative overflow-hidden transition-all duration-300 ${codesAreVisible ? 'h-auto opacity-100' : 'h-0 opacity-0'}`}
            aria-hidden={!codesAreVisible}
        >
            <div className="mt-3 space-y-3">
                {errors?.length ? (
                    <AlertError errors={errors} />
                ) : (
                    <>
                        <div
                            ref={codesSectionRef}
                            className="bg-muted grid gap-1 rounded-lg p-4 font-mono text-sm"
                            role="list"
                            aria-label="Códigos de recuperação"
                        >
                            {recoveryCodesList.length ? (
                                recoveryCodesList.map((code, index) => (
                                    <div
                                        key={index}
                                        role="listitem"
                                        className="select-text"
                                    >
                                        {code}
                                    </div>
                                ))
                            ) : (
                                <div
                                    className="space-y-2"
                                    aria-label="Carregando códigos de recuperação"
                                >
                                    {Array.from({ length: 8 }, (_, index) => (
                                        <div
                                            key={index}
                                            className="bg-muted-foreground/20 h-4 animate-pulse rounded"
                                            aria-hidden="true"
                                        />
                                    ))}
                                </div>
                            )}
                        </div>

                        <div className="text-muted-foreground text-xs select-none">
                            <p id="regenerate-warning">
                                Cada código de recuperação vale para um único
                                acesso e deixa de funcionar depois de usado. Se
                                precisar de mais, clique em{' '}
                                <span className="font-bold">
                                    Gerar novos códigos
                                </span>{' '}
                                acima.
                            </p>
                        </div>
                    </>
                )}
            </div>
        </div>
    );
}
