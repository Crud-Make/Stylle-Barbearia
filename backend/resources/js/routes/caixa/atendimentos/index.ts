import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::store
* @see app/Http/Controllers/Caixa/AtendimentoController.php:23
* @route '/caixa/{caixa}/atendimentos'
*/
export const store = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/caixa/{caixa}/atendimentos',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::store
* @see app/Http/Controllers/Caixa/AtendimentoController.php:23
* @route '/caixa/{caixa}/atendimentos'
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
* @see \App\Http\Controllers\Caixa\AtendimentoController::store
* @see app/Http/Controllers/Caixa/AtendimentoController.php:23
* @route '/caixa/{caixa}/atendimentos'
*/
store.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::store
* @see app/Http/Controllers/Caixa/AtendimentoController.php:23
* @route '/caixa/{caixa}/atendimentos'
*/
const storeForm = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::store
* @see app/Http/Controllers/Caixa/AtendimentoController.php:23
* @route '/caixa/{caixa}/atendimentos'
*/
storeForm.post = (args: { caixa: string | { id: string } } | [caixa: string | { id: string } ] | string | { id: string }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::update
* @see app/Http/Controllers/Caixa/AtendimentoController.php:32
* @route '/caixa/{caixa}/atendimentos/{atendimento}'
*/
export const update = (args: { caixa: string | { id: string }, atendimento: string | { id: string } } | [caixa: string | { id: string }, atendimento: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/caixa/{caixa}/atendimentos/{atendimento}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::update
* @see app/Http/Controllers/Caixa/AtendimentoController.php:32
* @route '/caixa/{caixa}/atendimentos/{atendimento}'
*/
update.url = (args: { caixa: string | { id: string }, atendimento: string | { id: string } } | [caixa: string | { id: string }, atendimento: string | { id: string } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
            caixa: args[0],
            atendimento: args[1],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        caixa: typeof args.caixa === 'object'
        ? args.caixa.id
        : args.caixa,
        atendimento: typeof args.atendimento === 'object'
        ? args.atendimento.id
        : args.atendimento,
    }

    return update.definition.url
            .replace('{caixa}', parsedArgs.caixa.toString())
            .replace('{atendimento}', parsedArgs.atendimento.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::update
* @see app/Http/Controllers/Caixa/AtendimentoController.php:32
* @route '/caixa/{caixa}/atendimentos/{atendimento}'
*/
update.put = (args: { caixa: string | { id: string }, atendimento: string | { id: string } } | [caixa: string | { id: string }, atendimento: string | { id: string } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::update
* @see app/Http/Controllers/Caixa/AtendimentoController.php:32
* @route '/caixa/{caixa}/atendimentos/{atendimento}'
*/
const updateForm = (args: { caixa: string | { id: string }, atendimento: string | { id: string } } | [caixa: string | { id: string }, atendimento: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\Caixa\AtendimentoController::update
* @see app/Http/Controllers/Caixa/AtendimentoController.php:32
* @route '/caixa/{caixa}/atendimentos/{atendimento}'
*/
updateForm.put = (args: { caixa: string | { id: string }, atendimento: string | { id: string } } | [caixa: string | { id: string }, atendimento: string | { id: string } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

update.form = updateForm

const atendimentos = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
}

export default atendimentos