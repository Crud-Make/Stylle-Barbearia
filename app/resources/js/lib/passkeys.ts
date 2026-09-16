/**
 * Mensagem em PT-BR para um erro de chave de acesso. O pacote @laravel/passkeys só tem textos
 * em inglês; o tipo do erro vem no `name` do `errorInstance` dos hooks.
 */
const mensagens: Record<string, string> = {
    NotSupportedError: 'Este navegador não aceita chaves de acesso.',
    UserCancelledError: 'A operação com a chave de acesso foi cancelada.',
    PasskeyExistsError:
        'Este dispositivo já tem uma chave de acesso cadastrada.',
    InvalidDomainError:
        'Chaves de acesso não funcionam neste endereço. Em desenvolvimento, use localhost.',
};

const generica = 'Não foi possível concluir a operação com a chave de acesso.';

export function mensagemDeErroDaChave(erro: Error | null): string | null {
    if (erro === null) {
        return null;
    }

    if (erro.name in mensagens) {
        return mensagens[erro.name];
    }

    // Erro do servidor: o Laravel já responde em PT-BR; sem corpo, o pacote gera um texto em inglês.
    return erro.message.startsWith('Request failed') || erro.message === ''
        ? generica
        : erro.message;
}
