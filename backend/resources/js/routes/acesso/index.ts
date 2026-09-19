import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::liberar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
export const liberar = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: liberar.url(args, options),
    method: 'post',
})

liberar.definition = {
    methods: ["post"],
    url: '/equipe/acessos/{conta}/liberar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::liberar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
liberar.url = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { conta: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { conta: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            conta: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        conta: typeof args.conta === 'object'
        ? args.conta.id
        : args.conta,
    }

    return liberar.definition.url
            .replace('{conta}', parsedArgs.conta.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::liberar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
liberar.post = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: liberar.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::liberar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
const liberarForm = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: liberar.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::liberar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
liberarForm.post = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: liberar.url(args, options),
    method: 'post',
})

liberar.form = liberarForm

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::recusar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
export const recusar = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: recusar.url(args, options),
    method: 'delete',
})

recusar.definition = {
    methods: ["delete"],
    url: '/equipe/acessos/{conta}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::recusar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
recusar.url = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { conta: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { conta: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            conta: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        conta: typeof args.conta === 'object'
        ? args.conta.id
        : args.conta,
    }

    return recusar.definition.url
            .replace('{conta}', parsedArgs.conta.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::recusar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
recusar.delete = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: recusar.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::recusar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
const recusarForm = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: recusar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::recusar
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
recusarForm.delete = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: recusar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

recusar.form = recusarForm

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
export const aguardando = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: aguardando.url(options),
    method: 'get',
})

aguardando.definition = {
    methods: ["get","head"],
    url: '/aguardando-liberacao',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
aguardando.url = (options?: RouteQueryOptions) => {
    return aguardando.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
aguardando.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: aguardando.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
aguardando.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: aguardando.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
const aguardandoForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: aguardando.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
aguardandoForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: aguardando.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
aguardandoForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: aguardando.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

aguardando.form = aguardandoForm

const acesso = {
    liberar: Object.assign(liberar, liberar),
    recusar: Object.assign(recusar, recusar),
    aguardando: Object.assign(aguardando, aguardando),
}

export default acesso