import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/caixa',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::index
* @see app/Http/Controllers/Caixa/CaixaController.php:33
* @route '/caixa'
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
* @see \App\Http\Controllers\Caixa\CaixaController::store
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/caixa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Caixa\CaixaController::store
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\CaixaController::store
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::store
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::store
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Caixa\CaixaController::update
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
export const update = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/caixa/{caixa}/fechar',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Caixa\CaixaController::update
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
update.url = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{caixa}', parsedArgs.caixa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\CaixaController::update
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
update.put = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::update
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
const updateForm = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::update
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
updateForm.put = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const CaixaController = { index, store, update }

export default CaixaController