import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Expositor\VendaDoExpositorController::store
* @see app/Http/Controllers/Expositor/VendaDoExpositorController.php:19
* @route '/caixa/{caixa}/vendas-expositor'
*/
export const store = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/caixa/{caixa}/vendas-expositor',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Expositor\VendaDoExpositorController::store
* @see app/Http/Controllers/Expositor/VendaDoExpositorController.php:19
* @route '/caixa/{caixa}/vendas-expositor'
*/
store.url = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { caixa: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { caixa: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            caixa: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        caixa: typeof args.caixa === 'object'
        ? args.caixa.id
        : args.caixa,
    }

    return store.definition.url
            .replace('{caixa}', parsedArgs.caixa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Expositor\VendaDoExpositorController::store
* @see app/Http/Controllers/Expositor/VendaDoExpositorController.php:19
* @route '/caixa/{caixa}/vendas-expositor'
*/
store.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\VendaDoExpositorController::store
* @see app/Http/Controllers/Expositor/VendaDoExpositorController.php:19
* @route '/caixa/{caixa}/vendas-expositor'
*/
const storeForm = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\VendaDoExpositorController::store
* @see app/Http/Controllers/Expositor/VendaDoExpositorController.php:19
* @route '/caixa/{caixa}/vendas-expositor'
*/
storeForm.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

const vendasExpositor = {
    store: Object.assign(store, store),
}

export default vendasExpositor