import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
const PainelController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PainelController.url(options),
    method: 'get',
})

PainelController.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
PainelController.url = (options?: RouteQueryOptions) => {
    return PainelController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
PainelController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: PainelController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
PainelController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: PainelController.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
const PainelControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: PainelController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
PainelControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: PainelController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Painel\PainelController::__invoke
* @see app/Http/Controllers/Painel/PainelController.php:24
* @route '/dashboard'
*/
PainelControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: PainelController.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

PainelController.form = PainelControllerForm

export default PainelController