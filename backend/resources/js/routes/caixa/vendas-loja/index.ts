import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Loja\VendaDaLojaController::store
* @see app/Http/Controllers/Loja/VendaDaLojaController.php:20
* @route '/caixa/{caixa}/vendas-loja'
*/
export const store = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/caixa/{caixa}/vendas-loja',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Loja\VendaDaLojaController::store
* @see app/Http/Controllers/Loja/VendaDaLojaController.php:20
* @route '/caixa/{caixa}/vendas-loja'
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
* @see \App\Http\Controllers\Loja\VendaDaLojaController::store
* @see app/Http/Controllers/Loja/VendaDaLojaController.php:20
* @route '/caixa/{caixa}/vendas-loja'
*/
store.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Loja\VendaDaLojaController::store
* @see app/Http/Controllers/Loja/VendaDaLojaController.php:20
* @route '/caixa/{caixa}/vendas-loja'
*/
const storeForm = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Loja\VendaDaLojaController::store
* @see app/Http/Controllers/Loja/VendaDaLojaController.php:20
* @route '/caixa/{caixa}/vendas-loja'
*/
storeForm.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

const vendasLoja = {
    store: Object.assign(store, store),
}

export default vendasLoja