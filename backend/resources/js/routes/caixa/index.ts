import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import saidas from './saidas'
import atendimentos from './atendimentos'
import combos from './combos'
import vendasExpositor from './vendas-expositor'
import vendasLoja from './vendas-loja'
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
* @see \App\Http\Controllers\Caixa\CaixaController::abrir
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
export const abrir = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: abrir.url(options),
    method: 'post',
})

abrir.definition = {
    methods: ["post"],
    url: '/caixa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Caixa\CaixaController::abrir
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
abrir.url = (options?: RouteQueryOptions) => {
    return abrir.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\CaixaController::abrir
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
abrir.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: abrir.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::abrir
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
const abrirForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: abrir.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::abrir
* @see app/Http/Controllers/Caixa/CaixaController.php:57
* @route '/caixa'
*/
abrirForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: abrir.url(options),
    method: 'post',
})

abrir.form = abrirForm

/**
* @see \App\Http\Controllers\Caixa\CaixaController::fechar
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
export const fechar = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fechar.url(args, options),
    method: 'put',
})

fechar.definition = {
    methods: ["put"],
    url: '/caixa/{caixa}/fechar',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Caixa\CaixaController::fechar
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
fechar.url = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions) => {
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

    return fechar.definition.url
            .replace('{caixa}', parsedArgs.caixa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\CaixaController::fechar
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
fechar.put = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fechar.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::fechar
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
const fecharForm = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fechar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\CaixaController::fechar
* @see app/Http/Controllers/Caixa/CaixaController.php:67
* @route '/caixa/{caixa}/fechar'
*/
fecharForm.put = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: fechar.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

fechar.form = fecharForm

const caixa = {
    index: Object.assign(index, index),
    abrir: Object.assign(abrir, abrir),
    saidas: Object.assign(saidas, saidas),
    fechar: Object.assign(fechar, fechar),
    atendimentos: Object.assign(atendimentos, atendimentos),
    combos: Object.assign(combos, combos),
    vendasExpositor: Object.assign(vendasExpositor, vendasExpositor),
    vendasLoja: Object.assign(vendasLoja, vendasLoja),
}

export default caixa