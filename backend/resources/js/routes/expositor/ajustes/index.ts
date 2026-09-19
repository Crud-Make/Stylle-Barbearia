import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Expositor\AjusteController::store
* @see app/Http/Controllers/Expositor/AjusteController.php:19
* @route '/expositor/{produto}/ajustes'
*/
export const store = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/expositor/{produto}/ajustes',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Expositor\AjusteController::store
* @see app/Http/Controllers/Expositor/AjusteController.php:19
* @route '/expositor/{produto}/ajustes'
*/
store.url = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { produto: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { produto: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            produto: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        produto: typeof args.produto === 'object'
        ? args.produto.id
        : args.produto,
    }

    return store.definition.url
            .replace('{produto}', parsedArgs.produto.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Expositor\AjusteController::store
* @see app/Http/Controllers/Expositor/AjusteController.php:19
* @route '/expositor/{produto}/ajustes'
*/
store.post = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\AjusteController::store
* @see app/Http/Controllers/Expositor/AjusteController.php:19
* @route '/expositor/{produto}/ajustes'
*/
const storeForm = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Expositor\AjusteController::store
* @see app/Http/Controllers/Expositor/AjusteController.php:19
* @route '/expositor/{produto}/ajustes'
*/
storeForm.post = (args: { produto: string | { id: string } } | [produto: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

const ajustes = {
    store: Object.assign(store, store),
}

export default ajustes