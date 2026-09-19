import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
const AguardandoLiberacaoController = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AguardandoLiberacaoController.url(options),
    method: 'get',
})

AguardandoLiberacaoController.definition = {
    methods: ["get","head"],
    url: '/aguardando-liberacao',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
AguardandoLiberacaoController.url = (options?: RouteQueryOptions) => {
    return AguardandoLiberacaoController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
AguardandoLiberacaoController.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: AguardandoLiberacaoController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
AguardandoLiberacaoController.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: AguardandoLiberacaoController.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
const AguardandoLiberacaoControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: AguardandoLiberacaoController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
AguardandoLiberacaoControllerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: AguardandoLiberacaoController.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\Cadastros\AguardandoLiberacaoController::__invoke
* @see app/Http/Controllers/Cadastros/AguardandoLiberacaoController.php:19
* @route '/aguardando-liberacao'
*/
AguardandoLiberacaoControllerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: AguardandoLiberacaoController.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

AguardandoLiberacaoController.form = AguardandoLiberacaoControllerForm

export default AguardandoLiberacaoController