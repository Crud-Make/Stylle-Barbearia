import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/cardapio',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::index
* @see app/Http/Controllers/Cardapio/CardapioController.php:23
* @route '/cardapio'
*/
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

index.form = indexForm

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::store
* @see app/Http/Controllers/Cardapio/CardapioController.php:34
* @route '/cardapio'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/cardapio',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::store
* @see app/Http/Controllers/Cardapio/CardapioController.php:34
* @route '/cardapio'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::store
* @see app/Http/Controllers/Cardapio/CardapioController.php:34
* @route '/cardapio'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::store
* @see app/Http/Controllers/Cardapio/CardapioController.php:34
* @route '/cardapio'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::store
* @see app/Http/Controllers/Cardapio/CardapioController.php:34
* @route '/cardapio'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::update
* @see app/Http/Controllers/Cardapio/CardapioController.php:43
* @route '/cardapio/{estilo}'
*/
export const update = (args: { estilo: string | { id: string } } | [estilo: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/cardapio/{estilo}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::update
* @see app/Http/Controllers/Cardapio/CardapioController.php:43
* @route '/cardapio/{estilo}'
*/
update.url = (args: { estilo: string | { id: string } } | [estilo: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { estilo: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { estilo: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            estilo: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        estilo: typeof args.estilo === 'object'
        ? args.estilo.id
        : args.estilo,
    }

    return update.definition.url
            .replace('{estilo}', parsedArgs.estilo.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::update
* @see app/Http/Controllers/Cardapio/CardapioController.php:43
* @route '/cardapio/{estilo}'
*/
update.put = (args: { estilo: string | { id: string } } | [estilo: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::update
* @see app/Http/Controllers/Cardapio/CardapioController.php:43
* @route '/cardapio/{estilo}'
*/
const updateForm = (args: { estilo: string | { id: string } } | [estilo: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Cardapio\CardapioController::update
* @see app/Http/Controllers/Cardapio/CardapioController.php:43
* @route '/cardapio/{estilo}'
*/
updateForm.put = (args: { estilo: string | { id: string } } | [estilo: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const cardapio = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    update: Object.assign(update, update),
}

export default cardapio