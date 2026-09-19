import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::store
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
export const store = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/equipe/acessos/{conta}/liberar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::store
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
store.url = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return store.definition.url
            .replace('{conta}', parsedArgs.conta.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::store
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
store.post = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::store
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
const storeForm = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::store
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:22
* @route '/equipe/acessos/{conta}/liberar'
*/
storeForm.post = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::destroy
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
export const destroy = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/equipe/acessos/{conta}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::destroy
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
destroy.url = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{conta}', parsedArgs.conta.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::destroy
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
destroy.delete = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::destroy
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
const destroyForm = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cadastros\PedidoDeAcessoController::destroy
* @see app/Http/Controllers/Cadastros/PedidoDeAcessoController.php:31
* @route '/equipe/acessos/{conta}'
*/
destroyForm.delete = (args: { conta: number | { id: number } } | [conta: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

const PedidoDeAcessoController = { store, destroy }

export default PedidoDeAcessoController