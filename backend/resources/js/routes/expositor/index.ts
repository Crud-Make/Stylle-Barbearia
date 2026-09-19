import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import reposicoes from './reposicoes'
import ajustes from './ajustes'
import precos from './precos'
/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/expositor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Expositor\ExpositorController::index
* @see app/Http/Controllers/Expositor/ExpositorController.php:20
* @route '/expositor'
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

const expositor = {
    index: Object.assign(index, index),
    reposicoes: Object.assign(reposicoes, reposicoes),
    ajustes: Object.assign(ajustes, ajustes),
    precos: Object.assign(precos, precos),
}

export default expositor