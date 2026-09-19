import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/agendar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::index
* @see app/Http/Controllers/Agendar/AgendarController.php:24
* @route '/agendar'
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
* @see \App\Http\Controllers\Agendar\AgendarController::store
* @see app/Http/Controllers/Agendar/AgendarController.php:32
* @route '/agendar'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/agendar',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Agendar\AgendarController::store
* @see app/Http/Controllers/Agendar/AgendarController.php:32
* @route '/agendar'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Agendar\AgendarController::store
* @see app/Http/Controllers/Agendar/AgendarController.php:32
* @route '/agendar'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::store
* @see app/Http/Controllers/Agendar/AgendarController.php:32
* @route '/agendar'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Agendar\AgendarController::store
* @see app/Http/Controllers/Agendar/AgendarController.php:32
* @route '/agendar'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

const AgendarController = { index, store }

export default AgendarController